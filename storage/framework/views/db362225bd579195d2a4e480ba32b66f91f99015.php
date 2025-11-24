<?php $__env->startSection('content'); ?>
    <!-- page-wrapper start -->
    <div class="page-wrapper default-version">
        <?php echo $__env->make('compagnie.partials.sidenav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('compagnie.partials.topnav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="body-wrapper">
            <div class="bodywrapper__inner">

                <?php echo $__env->make('compagnie.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php echo $__env->yieldContent('panel'); ?>


            </div><!-- bodywrapper__inner end -->
        </div><!-- body-wrapper end -->
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('compagnie.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/layouts/app.blade.php ENDPATH**/ ?>