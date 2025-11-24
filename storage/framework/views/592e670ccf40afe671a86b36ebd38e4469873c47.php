<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            .title-trip {
                max-width: 400px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                overflow-wrap: break-word;
            }

            @media  screen and (max-width: 500px) {
                .title-trip {
                    max-width: 25 0px;
                }
        </style>
        }
    <?php $__env->stopPush(); ?>
    <?php
        $counters = App\Models\City::get();
    ?>
    <div class="ticket-search-bar bg_img padding-top"
        style="background: url(<?php echo e(getImage('assets/templates/basic/images/inner.jpg')); ?>) center;">
        <div class="container-xl">
            <div class="bus-search-header">
                <form action="<?php echo e(route('search')); ?>" class="ticket-form ticket-form-two row g-3 justify-content-center">
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-location-arrow"></i>
                            <select name="pickup" class="form--control select2">
                                <option value=""><?php echo app('translator')->get('Pickup Point'); ?></option>
                                <?php $__currentLoopData = $counters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $counter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($counter->name); ?>" <?php if(request()->pickup == $counter->name): ?> selected <?php endif; ?>>
                                        <?php echo e(__($counter->name)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-map-marker"></i>
                            <select name="destination" class="form--control select2">
                                <option value=""><?php echo app('translator')->get('Dropping Point'); ?></option>
                                <?php $__currentLoopData = $counters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $counter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($counter->name); ?>" <?php if(request()->destination == $counter->name): ?> selected <?php endif; ?>>
                                        <?php echo e(__($counter->name)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-calendar-check"></i>
                            <input type="text" name="date_of_journey" class="form--control datepicker"
                                placeholder="<?php echo app('translator')->get('Date of Journey'); ?>" autocomplete="off" value="<?php echo e(request()->date_of_journey); ?>">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form--group">
                            <button><?php echo app('translator')->get('Find Tickets'); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Ticket Search Starts -->


    <!-- Ticket Section Starts Here -->
    <section class="ticket-section padding-bottom section-bg">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-3">
                    <form action="<?php echo e(route('search')); ?>" id="filterForm">
                        <div class="ticket-filter">
                            <div class="filter-header filter-item">
                                <h4 class="title mb-0"><?php echo app('translator')->get('Filter'); ?></h4>
                                <button type="reset" class="reset-button h-auto"><?php echo app('translator')->get('Reset All'); ?></button>
                            </div>

                            <?php if($compagnies): ?>
                                <div class="filter-item">
                                    <h5 class="title"><?php echo app('translator')->get('Compagnies'); ?></h5>
                                    <ul class="bus-type">
                                        <?php $__currentLoopData = $compagnies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compagnie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="custom--checkbox">
                                                <input name="compagnie[]" class="search" value="<?php echo e($compagnie->id); ?>"
                                                    id="<?php echo e($compagnie->name); ?>" type="checkbox"
                                                    <?php if(request()->compagnie): ?> <?php $__currentLoopData = request()->compagnie; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($item == $compagnie->id): ?>
                                                        checked <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?> >
                                        <label for="<?php echo e($compagnie->name); ?>"><span><i
                                                    class="las la-bus"></i><?php echo e(__($compagnie->name)); ?></span></label>
                                        </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if($routes): ?>
                            <div class="filter-item">
                                <h5 class="title"><?php echo app('translator')->get('Routes'); ?></h5>
                                <ul class="bus-type">
                                    <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="custom--checkbox">
                                            <input name="routes[]" class="search" value="<?php echo e($route->name); ?>"
                                                id="route.<?php echo e($route->name); ?>" type="checkbox"
                                                <?php if(request()->routes): ?> <?php $__currentLoopData = request()->routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($item == $route->name): ?>
                                    checked <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?> >
                                    <label for="route.<?php echo e($route->name); ?>"><span><span><i class="las la-road"></i>
                                                <?php echo e(__($route->name)); ?> </span></label>
                                    </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                </div>
                <?php endif; ?>

                <?php if($schedules): ?>
                    <div class="filter-item">
                        <h5 class="title"><?php echo app('translator')->get('Schedules'); ?></h5>
                        <ul class="bus-type">
                            <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="custom--checkbox">
                                    <input name="schedules[]" class="search" value="<?php echo e($schedule->id); ?>"
                                        id="schedule.<?php echo e($schedule->id); ?>" type="checkbox"
                                        <?php if(request()->schedules): ?> <?php $__currentLoopData = request()->schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($item == $schedule->id): ?>
                                    checked <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>>
                            <label for="schedule.<?php echo e($schedule->id); ?>"><span><span><i class="las la-clock"></i>
                                        <?php echo e(showDateTime($schedule->start_from, 'H:i') . ' - ' . showDateTime($schedule->end_at, 'H:i')); ?>

                                    </span></label>
                            </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        </form>
        </div>
        <div class="col-lg-9">
            <div class="ticket-wrapper">
                <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $start = Carbon\Carbon::parse($trip->schedule->start_from);
                        $end = Carbon\Carbon::parse($trip->schedule->end_at);
                        $diff = $start->diff($end);
                        $ticket = App\Models\TicketPrice::where('vehicle_id', $trip->vehicle->id)
                            ->where('vehicle_route_id', $trip->route->id)
                            ->first();
                    ?>


                    <div class="ticket-item mb-2">
                        <div class="ticket-item-inner">
                            <h5 class="bus-name">
                                <img src="<?php echo e(getImage('assets/compagnie/images/logo/' . $trip->compagnie->logo)); ?>"
                                    width="50" alt="">

                                <span class="ms-2 title-trip">
                                    <?php echo e(__($trip->title)); ?>

                                </span>

                            </h5>
                            <span class="bus-info"><?php echo app('translator')->get('type de disposition - '); ?> <?php echo e(__($trip->vehicle->seat_layout)); ?></span>
                            <span class="ratting"><i class="las la-bus"></i><?php echo e(__($trip->vehicle->nick_name)); ?></span>
                            <span class="text--primary" style="font-size: small">
                                <i class="las la-swatchbook pr-4"></i>
                                Nombre de place disponible :
                                <?php

                                    if (request()->date_of_journey) {
                                        $datee = Carbon\Carbon::createFromFormat(
                                            'd/m/Y',
                                            request()->date_of_journey,
                                        )->format('Y-m-d');
                                    } else {
                                        $datee = date('Y-m-d');
                                    }

                                    if (
                                        $pl = App\Models\BookedPlace::where('trip_id', $trip->id)
                                            ->where('date_of_journey', $datee)
                                            ->first()
                                    ) {
                                        echo $pl->nb_remaining;
                                    } else {
                                        echo $trip->reserved_seat;
                                    }

                                ?>
                            </span>
                        </div>
                        <div class="ticket-item-inner travel-time">
                            <div class="bus-time">
                                <p class="time"><?php echo e(showDateTime($trip->schedule->start_from, 'H:i')); ?></p>
                                <p class="place"><?php echo e(__($trip->startFrom->name)); ?></p>
                            </div>
                            <div class=" bus-time">
                                <i class="las la-arrow-right"></i>
                                <p><?php echo e($diff->format('%H:%I')); ?></p>
                            </div>
                            <div class=" bus-time">
                                <p class="time"><?php echo e(__(showDateTime($trip->schedule->end_at, 'H:i'))); ?></p>
                                <p class="place"><?php echo e(__($trip->endTo->name)); ?></p>
                            </div>
                        </div>
                        <div class="ticket-item-inner book-ticket">

                            <?php if(promotion($trip->compagnie_id)): ?>
                                <p class="mb-0" style="font-size: 14px;">
                                    <s><?php echo e(applyTransferFee($ticket->price + bonusKKs())); ?>

                                        <?php echo e(__($general->cur_sym)); ?></s>
                                </p>
                            <?php endif; ?>
                            <p class="rent mb-0">
                                <?php echo e(applyTransferFeeAndPromotion($trip->compagnie_id, $ticket->price + bonusKKs())); ?>

                                <?php echo e(__($general->cur_sym)); ?></p>
                            <?php if($trip->day_off): ?>
                                <div class="seats-left mt-2 mb-3 fs--14px">
                                    <?php echo app('translator')->get('Off Days'); ?>:
                                    <div class="d-inline-flex flex-wrap" style="gap:5px">
                                        <?php $__currentLoopData = $trip->day_off; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge badge--primary"><?php echo e(__(showDayOff($item))); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="seats-left mt-2 mb-3 fs--14px">
                                    <span style="font-size: small;"><?php echo app('translator')->get('Every day available'); ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-end">
                                <a class="btn btn--base"
                                    href="<?php echo e(route('ticket.seats', [$trip->id, slug($trip->title)])); ?>"><?php echo app('translator')->get('Select Seat'); ?></a>
                            </div>
                        </div>
                        <?php if($trip->vehicle->facilities): ?>
                            <div class="ticket-item-footer">
                                <div class="d-flex content-justify-center">
                                    <span>
                                        <strong><?php echo app('translator')->get('Facilities - '); ?></strong>
                                        <?php $__currentLoopData = $trip->fleetType->facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="facilities"><?php echo e(__($item)); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="ticket-item">
                        <h5><?php echo e(__($emptyMessage)); ?></h5>
                    </div>
                <?php endif; ?>
                <?php if($trips->hasPages()): ?>
                    <?php echo e(paginateLinks($trips)); ?>

                <?php endif; ?>
            </div>
        </div>
        </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";
            $('.search').on('change', function() {
                $('#filterForm').submit();
            });

            $('.reset-button').on('click', function() {
                $('.search').attr('checked', false);
                $('#filterForm').submit();
            })
        })(jQuery)
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make($activeTemplate . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/ticket.blade.php ENDPATH**/ ?>