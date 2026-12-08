<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Brings an existing database back in line with the schema shipped in
 * remedy.sql.
 *
 * Only additive work is performed: missing tables are created from the dump
 * and missing columns are added. Existing tables, columns, indexes and rows are
 * never dropped or rewritten. This keeps a partially migrated or hand-edited
 * install usable without pretending that data problems are fixed.
 */
class SchemaRepair
{
    /** @var array<string, array{create: string, alters: array<int, string>, columns: array<string, string>}>|null */
    protected static $schema = null;

    /**
     * Repair the current connection.
     *
     * @return array{tables: array<int, string>, columns: array<int, string>, errors: array<int, string>}
     */
    public static function repair(): array
    {
        $result = ['tables' => [], 'columns' => [], 'errors' => []];

        try {
            $driver = DB::connection()->getDriverName();
        } catch (Throwable $e) {
            $result['errors'][] = 'database connection failed: ' . $e->getMessage();

            return $result;
        }

        if ($driver !== 'mysql') {
            Log::info('Schema repair skipped: unsupported driver "' . $driver . '".');

            return $result;
        }

        try {
            $schema = static::schema();
            $existing = static::existingTables();

            foreach ($schema as $table => $definition) {
                if (!isset($existing[$table])) {
                    static::createTable($table, $definition, $result);

                    continue;
                }

                static::addMissingColumns($table, $definition['columns'], $result);
            }
        } catch (Throwable $e) {
            $result['errors'][] = $e->getMessage();
            Log::error('Schema repair failed: ' . $e->getMessage());
        }

        $done = count($result['tables']) + count($result['columns']);
        if ($done > 0) {
            Log::warning('Schema repair applied.', $result);
        }

        return $result;
    }

    /**
     * Parse the shipped schema dump once per request.
     *
     * @return array<string, array{create: string, alters: array<int, string>, columns: array<string, string>}>
     */
    protected static function schema(): array
    {
        if (static::$schema !== null) {
            return static::$schema;
        }

        $path = base_path('remedy.sql');
        if (!is_file($path)) {
            throw new \RuntimeException('Schema dump not found at ' . $path);
        }

        $sql = file_get_contents($path);
        $schema = [];

        if (preg_match_all('/CREATE TABLE\s+`([A-Za-z0-9_]+)`\s*\(([\s\S]*?)\n\)\s*([^;]*);/i', $sql, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $table = $match[1];
                $columns = [];

                foreach (preg_split('/\r?\n/', $match[2]) as $line) {
                    $line = rtrim(trim($line), ',');
                    if (preg_match('/^`([^`]+)`\s+(.+)$/', $line, $column)) {
                        $columns[$column[1]] = $column[2];
                    }
                }

                $schema[$table] = [
                    'create' => $match[0],
                    'alters' => [],
                    'columns' => $columns,
                ];
            }
        }

        // phpMyAdmin writes primary keys, indexes and AUTO_INCREMENT in separate
        // ALTER statements after the CREATE TABLE blocks. Replaying them makes a
        // recreated table match a freshly installed one.
        if (preg_match_all('/ALTER TABLE\s+`([A-Za-z0-9_]+)`\s+([\s\S]*?);/i', $sql, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                if (isset($schema[$match[1]])) {
                    $schema[$match[1]]['alters'][] = $match[0];
                }
            }
        }

        if ($schema === []) {
            throw new \RuntimeException('No CREATE TABLE statements found in remedy.sql');
        }

        return static::$schema = $schema;
    }

    /**
     * @return array<string, true>
     */
    protected static function existingTables(): array
    {
        $tables = [];

        foreach (DB::select('SHOW TABLES') as $row) {
            $values = array_values((array) $row);
            if ($values !== []) {
                $tables[(string) $values[0]] = true;
            }
        }

        return $tables;
    }

    /**
     * @param array{create: string, alters: array<int, string>, columns: array<string, string>} $definition
     * @param array{tables: array<int, string>, columns: array<int, string>, errors: array<int, string>} $result
     */
    protected static function createTable(string $table, array $definition, array &$result): void
    {
        try {
            DB::statement($definition['create']);
        } catch (Throwable $e) {
            $result['errors'][] = 'table ' . $table . ': ' . $e->getMessage();
            Log::error('Schema repair could not create table ' . $table . ': ' . $e->getMessage());

            return;
        }

        foreach ($definition['alters'] as $alter) {
            try {
                DB::statement($alter);
            } catch (Throwable $e) {
                // An index that already exists or an AUTO_INCREMENT value is not
                // worth failing the repair over; the column data is unaffected.
                Log::notice('Schema repair skipped index step for ' . $table . ': ' . $e->getMessage());
            }
        }

        $result['tables'][] = $table;
    }

    /**
     * @param array<string, string> $columns
     * @param array{tables: array<int, string>, columns: array<int, string>, errors: array<int, string>} $result
     */
    protected static function addMissingColumns(string $table, array $columns, array &$result): void
    {
        $existing = [];
        foreach (DB::select('SHOW COLUMNS FROM `' . $table . '`') as $row) {
            $values = (array) $row;
            if (isset($values['Field'])) {
                $existing[$values['Field']] = true;
            }
        }

        foreach ($columns as $column => $definition) {
            if (isset($existing[$column])) {
                continue;
            }

            // AUTO_INCREMENT requires the column to be a key. A missing id
            // column on an existing table is a data problem, not something an
            // additive repair can safely guess at.
            $definition = preg_replace('/\s+AUTO_INCREMENT/i', '', $definition);

            try {
                DB::statement('ALTER TABLE `' . $table . '` ADD COLUMN `' . $column . '` ' . $definition);
                $result['columns'][] = $table . '.' . $column;
            } catch (Throwable $e) {
                $result['errors'][] = 'column ' . $table . '.' . $column . ': ' . $e->getMessage();
                Log::error('Schema repair could not add ' . $table . '.' . $column . ': ' . $e->getMessage());
            }
        }
    }
}
