@php
    // The admin saves crypto wallet details in wallet_address (older rows
    // used wallet); both are shown when present.
    $walletAddress = $method->wallet_address ?? null;
    if (empty($walletAddress) && !empty($method->wallet)) {
        $walletAddress = $method->wallet;
    }
    $hasWallet = !empty($walletAddress);
    $barcodeFile = !empty($method->barcode) && file_exists(public_path('storage/' . $method->barcode));
    $barcodeAsText = !empty($method->barcode) && !$barcodeFile;
@endphp
<div class="p-3 rounded" style="background:#f8f9fa;">
    <h6 class="text-primary">Payment Details via {{ $method->name }}</h6>
    <p class="mb-2 text-muted">Please make payment of
        <strong>{{ $currency }}{{ number_format($amount) }}</strong>
        to the details below:
    </p>

    @if ($hasWallet)
        <div class="mb-3">
            <label>Wallet Address</label>
            <input type="text" class="form-control readonly" value="{{ $walletAddress }}" readonly>
        </div>
    @endif

    @if ($barcodeAsText)
        <div class="mb-3">
            <label>{{ $hasWallet ? 'Payment Code' : 'Wallet Address' }}</label>
            <input type="text" class="form-control readonly" value="{{ $method->barcode }}" readonly>
        </div>
    @endif

    @if (!empty($method->network))
        <div class="mb-3">
            <label>Network Type</label>
            <input type="text" class="form-control readonly" value="{{ $method->network }}" readonly>
        </div>
    @endif

    @if ($barcodeFile)
        <div class="mb-3 text-center">
            <p class="text-muted mb-1"><strong>Scan the barcode below:</strong></p>
            <img src="{{ asset('storage/' . $method->barcode) }}" style="max-width:200px;" alt="{{ $method->name }} barcode">
        </div>
    @endif

    @if (!empty($method->bankname))
        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" class="form-control readonly" value="{{ $method->bankname }}" readonly>
        </div>
    @endif

    @if (!empty($method->account_name))
        <div class="mb-3">
            <label>Account Name</label>
            <input type="text" class="form-control readonly" value="{{ $method->account_name }}" readonly>
        </div>
    @endif

    @if (!empty($method->account_number))
        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" class="form-control readonly" value="{{ $method->account_number }}" readonly>
        </div>
    @endif

    @if (!empty($method->swift_code))
        <div class="mb-3">
            <label>Swift Code</label>
            <input type="text" class="form-control readonly" value="{{ $method->swift_code }}" readonly>
        </div>
    @endif
</div>