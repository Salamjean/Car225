<?php
    $content = getContent('footer.content', true);
    $socialLinks = getContent('social_links.element', false, null, true);
    $policies = getContent('policies.element', false, null, true);
?>
<!-- Footer Section Starts Here -->
<section class="footer-seciton"
    style="background-image:url('<?php echo e(asset('assets/images/frontend/banner/bg.jpg')); ?>');background-repeat: no-repeat;background-attachment: fixed;background-position: bottom;background-size: 100% 50%; ">
    <div class="footer-top">
        <div class="container">
            <div class="row footer-wrapper gy-sm-5 gy-4">
                <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6">
                    <div class="footer-widget">
                        <div class="logo">
                            <img src="<?php echo e(getImage(imagePath()['logoIcon']['path'] . '/logo_2.png')); ?>"
                                alt="<?php echo app('translator')->get('Logo'); ?>">
                        </div>
                        <p><?php echo e(__(@$content->data_values->short_description)); ?></p>
                        <ul class="social-icons">
                            <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e($item->data_values->url); ?>"><?php echo $item->data_values->icon ?></a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="footer-widget">
                        <h4 class="widget-title"><?php echo app('translator')->get('Useful Links'); ?></h4>
                        <ul class="footer-links">
                            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('pages', [$data->slug])); ?>"><?php echo e(__($data->name)); ?></a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('blog')); ?>"><?php echo app('translator')->get('Blog'); ?></a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('contact')); ?>"><?php echo app('translator')->get('Contact'); ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="footer-widget">
                        <h4 class="widget-title"><?php echo app('translator')->get('Policies'); ?></h4>
                        <ul class="footer-links">
                            <?php $__currentLoopData = $policies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a
                                        href="<?php echo e(route('policy.details', [$policy->id, slug($policy->data_values->title)])); ?>"><?php
                                            echo $policy->data_values->title;
                                        ?></a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="footer-widget">
                        <h4 class="widget-title"><?php echo app('translator')->get('Contact Info'); ?></h4>
                        <?php
                            $contacts = getContent('contact.content', true);
                        ?>
                        <ul class="footer-contacts">
                            <li>
                                <i class="las la-map-pin"></i> <?php echo e(__($contacts->data_values->address)); ?>

                            </li>
                            <li>
                                <i class="las la-phone-volume"></i> <a
                                    href="tel:<?php echo e(__($contacts->data_values->contact_number)); ?>">
                                    <?php echo e(__($contacts->data_values->contact_number)); ?></a>
                            </li>
                            <li>
                                <i class="las la-envelope"></i> <a
                                    href="mailto:<?php echo e(__($contacts->data_values->email)); ?>">
                                    <?php echo e(__($contacts->data_values->email)); ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer Section Ends Here -->

<?php
    $cookie = App\Models\Frontend::where('data_keys', 'cookie.data')->first();
?>

<!-- cookies default start -->
<div id="cookiePolicy" class="cookies-card bg--default radius--10px text-center">
    <div class="cookies-card__icon">
        <i class="fas fa-cookie-bite"></i>
    </div>
    <p class="mt-4 cookies-card__content">
        <?php
            echo @$cookie->data_values->description;
        ?>
        <a href="<?php echo e(route('cookie.details')); ?>" target="_blank"><?php echo app('translator')->get('learn more'); ?></a>
    </p>
    <div class="cookies-card__btn mt-4">
        <a href="#" name="cookieAccept" class="cookies-btn"><?php echo app('translator')->get('Allow'); ?></a>
    </div>
</div>
<!-- cookies default end -->
<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            $('#cookiePolicy').hide();
            <?php if(@$cookie->data_values->status && !session('cookie_accepted')): ?>
                $('#cookiePolicy').show();
            <?php endif; ?>

            $('a[name="cookieAccept"]').click(function(event) {
                event.preventDefault();
                var actionUrl = "<?php echo e(route('cookie.accept')); ?>";
                $.ajax({
                    type: "GET",
                    url: actionUrl,
                    success: function(data) {
                        console.log(data);
                        $('#cookiePolicy').hide();
                        if (data.success) {
                            notify('success', data.success);
                            $('#cookiePolicy').hide();
                        }
                    }
                });
            });
            $('.search').on('change', function() {
                $('#filterForm').submit();
            });
        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/partials/footer.blade.php ENDPATH**/ ?>