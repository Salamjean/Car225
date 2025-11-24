<?php $__env->startSection('panel'); ?>

    <div class="row mb-none-30">
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--white b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-money-check text--blue-gray"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount text--blue-gray"><?php echo e($widget['balance']); ?>  <?php echo e(__($general->cur_text)); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small text--blue-gray">Solde</span>
                    </div>
                    <a href="<?php echo e(route('compagnie.payment.pay')); ?>" class="btn btn-sm text--small bg--white text--blue-gray box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--danger b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-credit-card"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"><?php echo e($widget['payment_today']); ?>  <?php echo e(__($general->cur_text)); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small text-capitalize"><?php echo app('translator')->get('payment made today'); ?></span>
                    </div>

                    <a href="<?php echo e(route('compagnie.payment.today')); ?>" class="btn btn-sm text--small bg--white text--danger box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--cyan b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-history"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"><?php echo e($widget['payment_list']); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small"><?php echo app('translator')->get('List of payments'); ?></span>
                    </div>
                    <a href="<?php echo e(route('compagnie.payment.list')); ?>" class="btn btn-sm text--small bg--white text--cyan box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-none-30 mt-30">
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--success b-radius--10 box-shadow">
                <div class="icon">
                    <i class="la la-tripadvisor text--white"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount text--white"><?php echo e($widget['trips_today_count']); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small text--white">Voyages du jour</span>
                    </div>
                    <a href="<?php echo e(route('compagnie.passenger.today')); ?>" class="btn btn-sm text--small bg--white text--success box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--indigo b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-spell-check"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"><?php echo e($widget['trips_new_count']); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">Nouveaux voyages réservé</span>
                    </div>

                    <a href="<?php echo e(route('compagnie.passenger.all')); ?>" class="btn btn-sm text--small bg--white text--indigo box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--orange b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-list-alt"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"><?php echo e($widget['trips_history_count']); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small"><?php echo app('translator')->get('Historique de voyages'); ?></span>
                    </div>
                    <a href="<?php echo e(route('compagnie.passenger.history')); ?>" class="btn btn-sm text--small bg--white text--orange box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--danger b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-bell"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"><?php echo e($widget['new_notifications']); ?></span>
                    </div>
                    <div class="desciption">
                        <span class="text--small"><?php echo app('translator')->get('new notification'); ?>s</span>
                    </div>
                    <a href="<?php echo e(route('compagnie.notifications')); ?>" class="btn btn-sm text--small bg--white text--danger box--shadow3 mt-3"><?php echo app('translator')->get('View All'); ?></a>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-none-30 mt-5">
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo app('translator')->get('Derniers voyages reservés'); ?></h5>
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th><?php echo app('translator')->get('Reference'); ?></th>
                                <th class="text-left"><?php echo app('translator')->get('First name'); ?></th>
                                <th class="text-left"><?php echo app('translator')->get('Trip'); ?></th>
                                <th class=""><?php echo app('translator')->get('Status'); ?> <?php echo app('translator')->get('payment'); ?></th>
                                <th><?php echo app('translator')->get('Jour de depart'); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $places; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td data-label="<?php echo app('translator')->get('User'); ?>">
                                        <strong><?php echo e(__($item->reference)); ?></strong>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Trip'); ?>" class="text-left">
                                        <?php echo e(__($item->fullname)); ?>

                                        <?php if($item->user_id): ?>
                                            <div class="text--blue">
                                                @utilisateur
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Trip'); ?>" class="text-left">
                                        <?php echo e(__($item->trip->title)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Status'); ?>" class="text-left">
                                        <?php if($item->status == 1): ?>
                                            <span class="badge badge--success"> <?php echo app('translator')->get('Booked'); ?></span>
                                        <?php elseif($item->status == 0): ?>
                                            <span class="badge badge--warning"> <?php echo app('translator')->get('Pending'); ?></span>
                                        <?php else: ?>
                                            <span class="badge badge--primary"> <?php echo app('translator')->get('Espece'); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Jour de depart'); ?>">
                                        <?php echo e(__(showDateTime($item->date_of_journey, 'd - m - Y'))); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td class="text-muted text-center" colspan="100%"><?php echo e($emptyMessagePlaces); ?></td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo app('translator')->get('Last 30 days Payment History'); ?></h5>
                    <div id="revenue-line"></div>
                </div>
            </div>
        </div>
    </div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('assets/admin/js/vendor/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/chart.js.2.8.0.js')); ?>"></script>

    <script>
        "use strict"

        var options = {
            chart: {
                height: 430,
                type: "area",
                toolbar: {
                    show: false
                },
                dropShadow: {
                    enabled: true,
                    enabledSeries: [0],
                    top: -2,
                    left: 0,
                    blur: 10,
                    opacity: 0.08
                },
                animations: {
                    enabled: true,
                    easing: 'linear',
                    dynamicAnimation: {
                        speed: 1000
                    }
                },
            },
            colors: ['#00E396', '#0090FF'],
            dataLabels: {
                enabled: false
            },
            series: [
                {
                    name: "Series 1",
                    data: <?php echo json_encode($revenues['somme']->flatten(), 15, 512) ?>
                }
            ],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: <?php echo json_encode($revenues['jour']->flatten(), 15, 512) ?>
            },
            grid: {
                padding: {
                    left: 5,
                    right: 5
                },
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
            },
        };
        var chart = new ApexCharts(document.getElementById("revenue-line"), options);
        chart.render();
    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('compagnie.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/dashboard.blade.php ENDPATH**/ ?>