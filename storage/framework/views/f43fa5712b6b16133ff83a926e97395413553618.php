<?php
    $content = getContent('breadcrumb.content', true);
?>
<section class="inner-banner bg_img" style="background: url(<?php echo e(getImage('assets/images/frontend/breadcrumb/'.@$content->data_values->background_image, "1920x1288")); ?>) center">
    <div class="container">
        <div class="inner-banner-content">
            <h2 class="title"><?php echo e(__(@$pageTitle)); ?></h2>
        </div>
    </div>
</section>
<?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/partials/breadcrumb.blade.php ENDPATH**/ ?>