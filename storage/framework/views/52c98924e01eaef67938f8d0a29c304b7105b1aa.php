<?php $__env->startSection('content'); ?>
 <!-- Privacy Policy Section Starts Here -->
<section class="privacy-policy padding-top padding-bottom">
    <div class="container">
        <div class="row gy-5">
                <div class="col-lg-12">
                <div class="privacy-policy-content">
                    <p>
                        <?php
                            echo @$policy->data_values->details
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Privacy Policy Section Ends Here -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate.'layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/policy_details.blade.php ENDPATH**/ ?>