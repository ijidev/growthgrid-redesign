<?php $__env->startSection('title', 'Two factor login'); ?>

<?php $__env->startSection('styles'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('styles'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class=" auth">
        <div class="container">
            <div class="pb-3 row justify-content-center">

                <div class="col-12 col-md-6 col-lg-6 col-sm-10 col-xl-6">
                   
                    <?php if(Session::has('message')): ?>
                    <div class="alert alert-danger alert-dismissible fade show " role="alert">
                        <?php echo e(Session::get('message')); ?>

                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>
                    
                    <div class="bg-white shadow card login-page roundedd border-1 ">
                        <div class="card-body">
                            <p class="text-center card-title">A 2FA authentication code has been sent to your email, kindly check your email and enter code below to continue.</p>
                            <form method="POST" action="<?php echo e(route('twofalogin')); ?>"  class="mt-4 login-form">
                                 <?php echo csrf_field(); ?>
                                
                                <div class="row">
                                     <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Two Factor Code<span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                <input type="password" class="pl-5 form-control" name="twofa" id="2fa" placeholder="Enter the code you receive here" required>
                                            </div>
                                            
                                           <?php if($errors->has('password')): ?>
                                            <span class="help-block">
                                                <strong><?php echo e($errors->first('2fa')); ?></strong>
                                            </span>
                                            <?php endif; ?>
                                            
                                        </div>
                                    </div>
                                    <!--end col-->
                                    
                                <div class="mb-0 col-lg-12">
                                    <button class="btn btn-primary btn-block pad" type="submit">Proceed</button>
                                </div>
                                <!--end col-->
                                
                                <div class="mb-1 text-center col-12">
                                    <p class="mt-4 mb-0 text-center ">Are you Stucked Here ?<a href="<?php echo e(route('adminlogout')); ?>"
                                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();" class="">
                                        Repeat login
                                        </a>
                                    </p>
                                </div>

                                </div>
                                <!--end row-->
                            </form>
                            <form id="logout-form" action="<?php echo e(route('adminlogout')); ?>" method="POST" style="display: none;">
                            <?php echo e(csrf_field()); ?>

                            </form>
                            
                        </div>
                    </div>
                    <!---->
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
    <!--end section-->



<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\auth\two_factor.blade.php ENDPATH**/ ?>