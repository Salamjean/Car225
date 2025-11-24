<?php $__env->startSection('content'); ?>
    <div class="padding-top padding-bottom">
        <div class="container">
            <div class="profile__edit__wrapper">
                <div class="profile__edit__form">
                    <form class="register prevent-double-click" action="" method="post" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="row justify-content-center">
                            <div class="col-xl-10">
                                <div class="profile__content__edit p-0">
                                    <h5 class="title"><?php echo e(__($pageTitle)); ?></h5>
                                    <div class="row gy-3 p-4 d-flex justify-content-between">
                                        <div class="col-md-3">
                                            Votre code de parrainage
                                        </div>
                                        <div class="col-md-5">

                                            <div
                                                class=" border border--info rounded p-1 pl-3 pr-1 d-flex align-items-center justify-content-between">
                                                <div><?php echo e($user->sponsorship); ?></div>
                                                <div><button type="button" id="copy" class="py-0"
                                                        style="padding: 0px 10px !important;">COPIER</button></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="civility" class="form-label"><?php echo app('translator')->get('Civility'); ?></label>
                                                <input class=" form--control radius-0" id="civility"
                                                    value="<?php echo e($user->civility); ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username" class="form-label"><?php echo app('translator')->get('Username'); ?></label>
                                                <input class=" form--control radius-0" id="username"
                                                    value="<?php echo e($user->username); ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="birth_date" class="form-label"><?php echo app('translator')->get('Birth Date'); ?></label>
                                                <input type="date" class=" form--control radius-0" id="birth_date"
                                                    value="<?php echo e($user->birth_date); ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone" class="form-label"><?php echo app('translator')->get('Mobile Number'); ?></label>
                                                <input class=" form--control radius-0" name="mobile" id="phone"
                                                    value="<?php echo e($user->mobile); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="InputFirstname" class="form-label"><?php echo app('translator')->get('First Name'); ?></label>
                                                <input type="text" class=" form--control radius-0" id="InputFirstname"
                                                    name="firstname" placeholder="<?php echo app('translator')->get('First Name'); ?>"
                                                    value="<?php echo e($user->firstname); ?>" minlength="3">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="lastname" class="form-label"><?php echo app('translator')->get('Last Name'); ?></label>
                                                <input type="text" class=" form--control radius-0" id="lastname"
                                                    name="lastname" placeholder="<?php echo app('translator')->get('Last Name'); ?>"
                                                    value="<?php echo e($user->lastname); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email" class="form-label"><?php echo app('translator')->get('E-mail Address'); ?></label>
                                                <input class=" form--control radius-0" name="email" id="email"
                                                    value="<?php echo e($user->email); ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city" class="form-label"><?php echo app('translator')->get('City'); ?></label>
                                                <input type="text" class=" form--control radius-0" id="city"
                                                    name="city" placeholder="<?php echo app('translator')->get('City'); ?>"
                                                    value="<?php echo e(@$user->address->city); ?>" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="person_sos" class="form-label"><?php echo app('translator')->get('Person_sos'); ?></label>
                                                <input class=" form--control radius-0" id="person_sos" name="person_sos"
                                                    value="<?php echo e($user->person_sos); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mobile_person_sos" class="form-label"><?php echo app('translator')->get('Mobile_person_sos'); ?></label>
                                                <input class=" form--control radius-0" id="mobile_person_sos"
                                                    name="mobile_person_sos" value="<?php echo e($user->mobile_person_sos); ?>">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit"
                                                class="btn btn--base btn--block mt-3 h-auto"><?php echo app('translator')->get('Update Profile'); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const copy = document.getElementById('copy');

        copy.addEventListener('click', function() {

            navigator.clipboard.writeText('<?php echo e(url('/') . '/register?code=' . $user->sponsorship); ?>');

            // alert("Copied the text: " + '<?php echo e($user->sponsorship); ?>');

        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/user/profile_setting.blade.php ENDPATH**/ ?>