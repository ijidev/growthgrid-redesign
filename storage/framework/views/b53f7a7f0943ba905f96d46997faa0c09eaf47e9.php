<?php $__env->startSection('title', 'TwoFactor Login'); ?>

<?php $__env->startSection('styles'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('styles'); ?>
<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.1/dist/alpine.min.js" defer></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div x-data="{ recovery: false }">
    <section class=" auth">
        <div class="container">
            <div class="pb-3 row justify-content-center">

                <div class="col-12 col-md-6 col-lg-6 col-sm-10 col-xl-6">
                    <a href="/"><img src="<?php echo e(asset('storage/app/public/photos/'.$settings->logo)); ?>" alt="" class="mb-3 img-fluid auth__logo"></a>
                    
                    <div class="bg-white shadow card login-page roundedd border-1 ">
                        <div class="card-body">
                            <div class="mb-4 text-center">
                                <?php if($errors->any()): ?>
                                    <div class="alert alert-danger">
                                        <ul>
                                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><?php echo e($error); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                <div class="mb-4 text-sm text-center text-dark" x-show="! recovery">
                                    <?php echo e(__('Please confirm access to your account by entering the authentication code provided by your authenticator application.')); ?>

                                </div>
                        
                                <div class="mb-4 text-sm text-center text-dark" x-show="recovery">
                                    <?php echo e(__('Please confirm access to your account by entering one of your emergency recovery codes.')); ?>

                                </div>
                            </div>
                            <form method="POST" action="<?php echo e(route('two-factor.login')); ?>"  class="mt-4 login-form">
                                 <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-lg-12" x-show="! recovery">
                                        <div class="form-group">
                                            <label><?php echo e(__('Code')); ?><span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                <input id="code" type="text" inputmode="numeric" class="pl-5 form-control" name="code" autofocus x-ref="code" autocomplete="one-time-code">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->

                                     <div class="col-lg-12"  x-show="recovery">
                                        <div class="form-group">
                                            <label><?php echo e(__('Recovery Code')); ?><span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                <input id="recovery_code" class="block w-full pl-5 mt-1 form-control" type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    

                                    <div class="mb-0 col-lg-12">
                                        <button class="btn btn-primary btn-block pad" type="button"
                                             x-show="! recovery"
                                                    x-on:click="
                                                        recovery = true;
                                                        $nextTick(() => { $refs.recovery_code.focus() })
                                                    ">
                                        <?php echo e(__('Use a recovery code')); ?>

                                        </button>
                                    </div>
                                    
                                    <div class="mb-0 col-lg-12">
                                        <button class="btn btn-primary btn-block pad" type="button"
                                            x-show="recovery"
                                                    x-on:click="
                                                        recovery = false;
                                                        $nextTick(() => { $refs.code.focus() })
                                                    ">
                                        <?php echo e(__('Use an authentication code')); ?>

                                        </button>
                                    </div>
                                    <div class="mb-0 col-lg-12">
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'jetstream::components.button','data' => ['class' => 'mt-4 btn btn-primary btn-block']]); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['class' => 'mt-4 btn btn-primary btn-block']); ?>
                                        <?php echo e(__('Log in')); ?>

                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    </div>
                                    <!--end col-->

                                </div>
                                <!--end row-->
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
    </div>



<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\remedy\resources\views\auth\two-factor-challenge.blade.php ENDPATH**/ ?>