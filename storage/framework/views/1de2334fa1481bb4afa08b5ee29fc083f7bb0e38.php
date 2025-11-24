
<?php $__env->startSection('content'); ?>
    <?php
        $content = getContent('reset_password.content', true);
    ?>
    <!-- Account Section Starts Here -->
    <section class="account-section bg_img" style="background: url(<?php echo e(getImage('assets/images/frontend/reset_password/'. @$content->data_values->background_image, "1920x1280")); ?>) bottom left;">
        <div class="account-wrapper">
            <div class="account-form-wrapper">
                <div class="account-header">
                    <div class="left-content">
                        <div class="logo mb-4">
                            <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(getImage(imagePath()['logoIcon']['path'].'/logo.png')); ?>" alt="Logo"></a>
                        </div>
                         <h3 class="title"><?php echo app('translator')->get('Reset Password'); ?></h3>
                    </div>
                </div>

                <form class="contact-form row gy-3" method="POST" action="<?php echo e(route('user.password.email')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="col-xl-12">
                        <div class="form--group">
                            <label for="type"><?php echo app('translator')->get('Select One'); ?></label>
                            <select class="form--control" name="type" id="type">
                                <option value="email"><?php echo app('translator')->get('E-Mail Address'); ?></option>
                                <option value="username"><?php echo app('translator')->get('Username'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="form--group">
                            <label for="value"  class="my_value"></label>
                            <input type="text" class="form--control <?php $__errorArgs = ['value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="value" value="<?php echo e(old('value')); ?>" required autofocus="off">

                            <?php $__errorArgs = ['value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form--group">
                            <button type="submit" class="contact-button"><?php echo app('translator')->get('Send Password Code'); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- Account Section Ends Here -->
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script>
        (function($){
            "use strict";

            myVal();
            $('select[name=type]').on('change',function(){
                myVal();
            });
            function myVal(){
                $('.my_value').text($('select[name=type] :selected').text());
            }
        })(jQuery)
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make($activeTemplate.'layouts.authenticate', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/user/auth/passwords/email.blade.php ENDPATH**/ ?>