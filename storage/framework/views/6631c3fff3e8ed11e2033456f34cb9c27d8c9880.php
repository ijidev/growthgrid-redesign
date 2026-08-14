<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <?php
    if (Auth('admin')->User()->dashboard_style == 'light') {
        $text = 'dark';
        $bg = 'light';
    } else {
        $text = 'light';
        $bg = 'dark';
    }
    ?>
    <?php echo $__env->make('admin.topmenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <a href="<?php echo e(route('msignals')); ?>" class="btn btn-sm btn-primary">Back to Signals</a>
                        </div>
                        <?php if(session('success')): ?>
                            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                        <?php endif; ?>
                        <?php if(session('error')): ?>
                            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                        <?php endif; ?>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Signal Payment Requests</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Signal</th>
                                                <th>Amount</th>
                                                <th>Payment Method</th>
                                                <th>Proof</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <tr>
                                                    <td><?php echo e($payment->user->name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($payment->signal->name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($settings->currency); ?><?php echo e(number_format($payment->signal->price ?? 0)); ?></td>
                                                    <td><?php echo e($payment->payment_method ?? '-'); ?></td>
                                                    <td>
                                                        <?php if($payment->proof): ?>
                                                            <a href="<?php echo e(asset('storage/' . $payment->proof)); ?>"
                                                                target="_blank" class="btn btn-sm btn-info">View</a>
                                                        <?php else: ?>
                                                            <span>-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($payment->purchased): ?>
                                                            <span class="badge badge-success">Confirmed</span>
                                                        <?php elseif($payment->purchase_status == 'pending'): ?>
                                                            <span class="badge badge-warning">Pending</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-secondary">Declined</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e($payment->created_at->toDayDateTimeString()); ?></td>
                                                    <td>
                                                        <?php if(!$payment->purchased): ?>
                                                            <a class="btn btn-sm btn-success"
                                                                href="<?php echo e(url('admin/dashboard/confirm-signal-payment')); ?>/<?php echo e($payment->id); ?>">Confirm</a>
                                                            <a class="btn btn-sm btn-danger"
                                                                href="<?php echo e(url('admin/dashboard/decline-signal-payment')); ?>/<?php echo e($payment->id); ?>">Decline</a>
                                                        <?php else: ?>
                                                            <span class="text-success">Done</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="8">No signal payment requests yet.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\admin\signals\payments.blade.php ENDPATH**/ ?>