<?php $__env->startSection('content'); ?>

<section class="privacy-policy padding-top padding-bottom">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-12">
                <div class="privacy-policy-content">
                    <p>
                        <?php
                            echo @$cookie->data_values->details
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate.'layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/cookie_policy.blade.php ENDPATH**/ ?>