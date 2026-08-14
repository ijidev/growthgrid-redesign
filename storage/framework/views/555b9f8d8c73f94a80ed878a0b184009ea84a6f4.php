<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <?php
    $signalPrice = $signal->price;
    $userBalance = Auth::user()->account_bal;
    $canUseBalance = $userBalance >= $signalPrice;
    ?>
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Purchase <?php echo e($signal->name); ?></h5>
            </div>
        </div>
    </div>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.danger-alert','data' => []]); ?>
<?php $component->withName('danger-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.success-alert','data' => []]); ?>
<?php $component->withName('success-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">Order Summary</h6>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Signal</span>
                        <span class="font-weight-bold"><?php echo e($signal->name); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Price</span>
                        <span class="font-weight-bold"><?php echo e($settings->currency); ?><?php echo e(number_format($signalPrice)); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Percentage</span>
                        <span class="font-weight-bold"><?php echo e($signal->percentage); ?>%</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-top">
                        <span class="text-muted">Available Balance</span>
                        <span class="font-weight-bold"><?php echo e($settings->currency); ?><?php echo e(number_format($userBalance)); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">Select Payment Method</h6>
                    <p class="text-muted">Choose a payment method below to view its payment details.</p>

                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <label class="d-flex align-items-center mb-0" style="cursor:pointer;">
                            <input type="radio" name="payment_method" class="mr-2 signal-method"
                                value="wallet" data-target="method-panel-wallet" <?php if(!$canUseBalance): ?> disabled <?php endif; ?>>
                            <span class="font-weight-bold">Wallet Balance</span>
                            <span class="ml-2 text-muted">(<?php echo e($settings->currency); ?><?php echo e(number_format($userBalance)); ?>)</span>
                        </label>
                        <?php if($canUseBalance): ?>
                            <span class="badge badge-success">Available</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Insufficient Balance</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3" id="method-panel-wallet" style="display:none;">
                        <div class="p-3 rounded" style="background:#f8f9fa;">
                            <h6 class="text-primary">Pay with Wallet Balance</h6>
                            <p class="mb-2">You will be charged <strong><?php echo e($settings->currency); ?><?php echo e(number_format($signalPrice)); ?></strong>
                                from your available balance of
                                <strong><?php echo e($settings->currency); ?><?php echo e(number_format($userBalance)); ?></strong>.
                                Your signal will be activated immediately.
                            </p>
                            <?php if($canUseBalance): ?>
                                <form method="post" action="<?php echo e(route('user.signal.purchase.wallet')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="signal_id" value="<?php echo e($signal->id); ?>">
                                    <button type="submit" class="btn btn-primary">Pay with Wallet Balance</button>
                                </form>
                            <?php else: ?>
                                <a class="btn btn-secondary" href="<?php echo e(route('deposits')); ?>">Fund your account</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php $__empty_1 = true; $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <label class="d-flex align-items-center mb-0" style="cursor:pointer;">
                                <input type="radio" name="payment_method" class="mr-2 signal-method"
                                    value="<?php echo e($method->id); ?>" data-target="method-panel-<?php echo e($method->id); ?>">
                                <span class="font-weight-bold"><?php echo e($method->name); ?></span>
                            </label>
                        </div>

                        <div class="mt-3" id="method-panel-<?php echo e($method->id); ?>" style="display:none;">
                            <?php echo $__env->make('user.partials.payment-method-details', ['method' => $method, 'amount' => $signalPrice, 'currency' => $settings->currency], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <form method="post" action="<?php echo e(route('user.signal.purchase.submit')); ?>"
                                enctype="multipart/form-data" class="mt-4">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="signal_id" value="<?php echo e($signal->id); ?>">
                                <input type="hidden" name="method_id" value="<?php echo e($method->id); ?>">
                                <div class="form-group">
                                    <label>Upload Payment Proof</label>
                                    <input type="file" name="proof" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Upload a receipt or screenshot after making payment.</small>
                                </div>
                                <button type="submit" class="btn btn-primary">I have paid, submit for confirmation</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="mb-0">No other payment method available.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
    <script>
        $(function() {
            $('input.signal-method').on('change', function() {
                $('.signal-method').each(function() {
                    $('#' + $(this).data('target')).hide();
                    $(this).prop('checked', false);
                });
                $(this).prop('checked', true);
                $('#' + $(this).data('target')).show();
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\user\signals\payment.blade.php ENDPATH**/ ?>