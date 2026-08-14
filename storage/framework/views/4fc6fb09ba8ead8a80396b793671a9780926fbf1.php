<?php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
    $bg = 'light';
} else {
    $text = 'light';
    $bg = 'dark';
}
?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin.topmenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Signals</h5>
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#createSignalModal"><i class="fa fa-plus"></i> Create Signal</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Percentage</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $signals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $signal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <tr>
                                                    <td><?php echo e($loop->iteration); ?></td>
                                                    <td><?php echo e($signal->name); ?></td>
                                                    <td><?php echo e($settings->currency); ?><?php echo e($signal->price); ?></td>
                                                    <td><?php echo e($signal->percentage); ?>%</td>
                                                    <td>
                                                        <?php if($signal->status == 'active'): ?>
                                                            <span class="badge badge-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-secondary">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary" data-toggle="modal"
                                                            data-target="#editSignalModal" data-id="<?php echo e($signal->id); ?>"
                                                            data-name="<?php echo e($signal->name); ?>"
                                                            data-price="<?php echo e($signal->price); ?>"
                                                            data-percentage="<?php echo e($signal->percentage); ?>"
                                                            data-status="<?php echo e($signal->status); ?>">Edit</button>
                                                        <a class="btn btn-sm btn-danger"
                                                            href="<?php echo e(url('admin/dashboard/delete-signal')); ?>/<?php echo e($signal->id); ?>">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6">No signals found.</td>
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

    
    <div id="createSignalModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Create Signal</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post" action="<?php echo e(route('create.signal')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <h5>Name</h5>
                            <input type="text" name="name" class="form-control" placeholder="e.g Gold Signal"
                                required>
                        </div>
                        <div class="form-group">
                            <h5>Price</h5>
                            <input type="text" name="price" class="form-control" placeholder="e.g 250" required>
                        </div>
                        <div class="form-group">
                            <h5>Percentage</h5>
                            <input type="text" name="percentage" class="form-control" placeholder="e.g 20" required>
                        </div>
                        <div class="form-group">
                            <h5>Status</h5>
                            <select name="status" class="form-control" required>
                                <option value="inactive">Inactive</option>
                                <option value="active">Active</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Create Signal">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <div id="editSignalModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Signal</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post" action="<?php echo e(route('update.signal')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <h5>Name</h5>
                            <input type="text" name="name" id="edit_signal_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <h5>Price</h5>
                            <input type="text" name="price" id="edit_signal_price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <h5>Percentage</h5>
                            <input type="text" name="percentage" id="edit_signal_percentage" class="form-control"
                                required>
                        </div>
                        <div class="form-group">
                            <h5>Status</h5>
                            <select name="status" id="edit_signal_status" class="form-control" required>
                                <option value="inactive">Inactive</option>
                                <option value="active">Active</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="id" id="edit_signal_id" value="">
                            <input type="submit" class="btn btn-primary" value="Update Signal">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        $('#editSignalModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            $('#edit_signal_id').val(button.data('id'));
            $('#edit_signal_name').val(button.data('name'));
            $('#edit_signal_price').val(button.data('price'));
            $('#edit_signal_percentage').val(button.data('percentage'));
            $('#edit_signal_status').val(button.data('status'));
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\admin\signals\signals.blade.php ENDPATH**/ ?>