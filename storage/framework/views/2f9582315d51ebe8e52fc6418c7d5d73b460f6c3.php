<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th><?php echo app('translator')->get('Actor'); ?></th>
                                    <th><?php echo app('translator')->get('Vehicles'); ?></th>
                                    <th><?php echo app('translator')->get('Route'); ?></th>
                                    <th><?php echo app('translator')->get('Price'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $prices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td data-label="<?php echo app('translator')->get('Actor'); ?>">
                                        <?php if($item->personal): ?>
                                            <a href="<?php echo e(route('compagnie.personal.detail', $item->personal_id)); ?>"><?php echo e(__($item->personal->name)); ?></a>
                                        <?php else: ?>
                                            <span class="">Vous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Fleet Type'); ?>">
                                        <?php echo e(__($item->vehicle->nick_name)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Route'); ?>">
                                        <?php echo e(__($item->route->name)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Price'); ?>">
                                        <span class="font-weight-bold text-muted"><?php echo e(__($item->price)); ?> <?php echo e(__($general->cur_text)); ?></span>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                        <a href="<?php echo e(route('compagnie.trip.ticket.price.edit', $item->id)); ?>" class="icon-btn ml-1" data-toggle="tooltip" data-original-title="<?php echo app('translator')->get('Edit'); ?>"><i class="la la-pen"></i></a>

                                        <button type="button" class="ml-1 icon-btn btn--danger removeBtn"
                                                data-toggle="modal" data-target="#removeModal"
                                                data-id="<?php echo e($item->id); ?>"
                                                data-original-title="<?php echo app('translator')->get('Delete'); ?>">
                                                <i class="la la-trash"></i>
                                        </button>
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

                <div class="card-footer py-4">
                    <?php echo e(paginateLinks($prices)); ?>

                </div>
            </div>
        </div>
    </div>

    
    <div id="removeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Confirmation Alert'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.trip.ticket.price.delete')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to delete'); ?> <span class="font-weight-bold"><?php echo app('translator')->get('this '); ?></span><?php echo app('translator')->get('ticket price'); ?>?</p>

                        <p class="text-danger">
                            <i class="las la-exclamation-triangle"></i>
                            <?php echo app('translator')->get('Caution: If you delete this all prices for stoppage to stoppage will also be removed'); ?>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--danger"><?php echo app('translator')->get('Delete'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('breadcrumb-plugins'); ?>
    <a href="<?php echo e(route('compagnie.trip.ticket.price.create')); ?>" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Add New'); ?></a>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function ($) {
            "use strict";

            $('.disableBtn').on('click', function () {
                var modal = $('#disableModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.route_name').text($(this).data('route_name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function () {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.route_name').text($(this).data('route_name'));
                modal.modal('show');
            });

            $('.removeBtn').on('click', function () {
                var modal = $('#removeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.modal('show');
            });
        })(jQuery);
    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('compagnie.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/trip/ticket/price_list.blade.php ENDPATH**/ ?>