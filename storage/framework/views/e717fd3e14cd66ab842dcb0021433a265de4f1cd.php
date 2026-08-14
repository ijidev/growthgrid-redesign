<?php
    $hasWallet = !empty($method->wallet);
    $barcodeFile = !empty($method->barcode) && file_exists(public_path('storage/' . $method->barcode));
    $barcodeAsText = !empty($method->barcode) && !$barcodeFile;
?>
<div class="p-3 rounded" style="background:#f8f9fa;">
    <h6 class="text-primary">Payment Details via <?php echo e($method->name); ?></h6>
    <p class="mb-2 text-muted">Please make payment of
        <strong><?php echo e($currency); ?><?php echo e(number_format($amount)); ?></strong>
        to the details below:
    </p>

    <?php if($hasWallet): ?>
        <div class="mb-3">
            <label>Wallet Address</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->wallet); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if($barcodeAsText): ?>
        <div class="mb-3">
            <label><?php echo e($hasWallet ? 'Payment Code' : 'Wallet Address'); ?></label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->barcode); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if(!empty($method->network)): ?>
        <div class="mb-3">
            <label>Network Type</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->network); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if($barcodeFile): ?>
        <div class="mb-3 text-center">
            <p class="text-muted mb-1"><strong>Scan the barcode below:</strong></p>
            <img src="<?php echo e(asset('storage/' . $method->barcode)); ?>" style="max-width:200px;" alt="<?php echo e($method->name); ?> barcode">
        </div>
    <?php endif; ?>

    <?php if(!empty($method->bankname)): ?>
        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->bankname); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if(!empty($method->account_name)): ?>
        <div class="mb-3">
            <label>Account Name</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->account_name); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if(!empty($method->account_number)): ?>
        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->account_number); ?>" readonly>
        </div>
    <?php endif; ?>

    <?php if(!empty($method->swift_code)): ?>
        <div class="mb-3">
            <label>Swift Code</label>
            <input type="text" class="form-control readonly" value="<?php echo e($method->swift_code); ?>" readonly>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\remedy\resources\views\user\partials\payment-method-details.blade.php ENDPATH**/ ?>