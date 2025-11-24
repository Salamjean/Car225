<?php $__env->startSection('content'); ?>
<!-- Blog Section Starts Here -->
<section class="blog-section padding-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="row justify-content-center g-4">
                    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-md-3 col-sm-10">
                        <div class="post-item">
                            <div class="post-thumb">
                                <img src="<?php echo e(getImage('assets/images/frontend/blog/thumb_'. $item->data_values->image)); ?>" alt="<?php echo e(__(@$item->data_values->title)); ?>">
                            </div>
                            <div class="post-content">
                            <ul class="post-meta">
                                    <li>
                                        <span class="date"><i class="las la-calendar-check"></i><?php echo e(showDateTime($item->created_at, 'd M Y')); ?></span>
                                    </li>
                                </ul>
                                <h4 class="title"><a href="<?php echo e(route('blog.details', [$item->id, slug($item->data_values->title)])); ?>"><?php echo e(__(@$item->data_values->title)); ?></a></h4>
                                <p><?php echo e(__(shortDescription(strip_tags($item->data_values->description)))); ?></p>

                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <ul class="pagination">
                    <?php if($blogs->hasPages()): ?>
                        <?php echo e(paginateLinks($blogs)); ?>

                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section Ends Here -->
<?php if($sections->secs != null): ?>
    <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make($activeTemplate.'sections.'.$sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate.'layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/blog.blade.php ENDPATH**/ ?>