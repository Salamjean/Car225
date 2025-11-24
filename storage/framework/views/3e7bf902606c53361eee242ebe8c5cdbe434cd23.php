<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Compagnies</th>
                                    <th>Total</th>
                                    <th>Montant utilisé</th>
                                    <th>Reste</th>

                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $promotion->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <?php echo e($item->compagnie->name); ?>

                                        </td>

                                        <td>
                                            <?php echo e(amount($item->total_amount)); ?> <?php echo e(__($general->cur_text)); ?>

                                        </td>

                                        <td>
                                            <?php echo e(amount($item->amount_used)); ?> <?php echo e(__($general->cur_text)); ?>

                                        </td>
                                        <td>
                                            <?php echo e(amount($item->amount_stay)); ?> <?php echo e(__($general->cur_text)); ?>

                                        </td>

                                        <td>
                                            <?php if($item->amount_stay != 0): ?>
                                                <span
                                                    class="text--small badge font-weight-normal badge--success"><?php echo app('translator')->get('Active'); ?></span>
                                            <?php else: ?>
                                                <span
                                                    class="text--small badge font-weight-normal badge--warning"><?php echo app('translator')->get('Disabled'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo e(route('admin.marketing.promotion.payment.passenger', [$item->promotion_id, $item->compagnie_id])); ?>"
                                                class="icon-btn" data-toggle="tooltip" title=""
                                                data-original-title="<?php echo app('translator')->get('Details'); ?>">
                                                <i class="las la-desktop text--shadow"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%"><?php echo e(__($emptyMessage)); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/admin/marketing/promotion_detail.blade.php ENDPATH**/ ?>