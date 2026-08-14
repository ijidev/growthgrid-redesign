<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Purchase <?php echo e($plan->name); ?></h5>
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
                        <span class="text-muted">Plan</span>
                        <span class="font-weight-bold"><?php echo e($plan->name); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Amount</span>
                        <span class="font-weight-bold"><?php echo e($settings->currency); ?><?php echo e(number_format($amount)); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Duration</span>
                        <span class="font-weight-bold"><?php echo e($plan->expiration); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Payment Method</span>
                        <span class="font-weight-bold"><?php echo e($method->name); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">Payment Details</h6>
                    <?php echo $__env->make('user.partials.payment-method-details', ['method' => $method, 'amount' => $amount, 'currency' => $settings->currency], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                    <form method="post" action="<?php echo e(route('user.plan.purchase.submit')); ?>" enctype="multipart/form-data"
                        class="mt-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="plan_id" value="<?php echo e($plan->id); ?>">
                        <input type="hidden" name="method_id" value="<?php echo e($method->id); ?>">
                        <input type="hidden" name="amount" value="<?php echo e($amount); ?>">
                        <div class="form-group">
                            <label>Upload Payment Proof</label>
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                            <small class="text-muted">Upload a receipt or screenshot after making payment.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">I have paid, submit for confirmation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\user\plans\payment.blade.php ENDPATH**/ ?>