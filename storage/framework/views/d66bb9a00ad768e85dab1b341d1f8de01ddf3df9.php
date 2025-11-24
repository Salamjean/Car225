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
                                    <th><?php echo app('translator')->get('Nick Name'); ?></th>
                                    <th><?php echo app('translator')->get('Type siège'); ?></th>
                                    <th><?php echo app('translator')->get('No of Deck'); ?></th>
                                    <th><?php echo app('translator')->get('Reg. No.'); ?></th>
                                    <th><?php echo app('translator')->get('Engine No.'); ?></th>
                                    <th><?php echo app('translator')->get('Chasis No.'); ?></th>
                                    <th><?php echo app('translator')->get('Model No.'); ?></th>
                                    <th><?php echo app('translator')->get('Status'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td data-label="<?php echo app('translator')->get('Actor'); ?>">
                                        <?php if($item->personal): ?>
                                            <a href="<?php echo e(route('compagnie.personal.detail', $item->personal_id)); ?>"><?php echo e(__($item->personal->name)); ?></a>
                                        <?php else: ?>
                                            <span class="">Vous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Nick Name'); ?>">
                                        <?php echo e(__($item->nick_name)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Seat Layout'); ?>">
                                        <?php echo e(__($item->seat_layout)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('No of Deck'); ?>">
                                        <?php echo e(__($item->deck)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Reg. No.'); ?>">
                                        <?php echo e(__($item->register_no)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Engine No.'); ?>">
                                        <?php echo e(__($item->engine_no)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Chasis No.'); ?>">
                                        <?php echo e(__($item->chasis_no)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Model No.'); ?>">
                                        <?php echo e(__($item->model_no)); ?>

                                    </td>

                                    <td data-label="<?php echo app('translator')->get('Status'); ?>">
                                        <?php if($item->status == 1): ?>
                                        <span class="text--small badge font-weight-normal badge--success"><?php echo app('translator')->get('Active'); ?></span>
                                        <?php else: ?>
                                        <span class="text--small badge font-weight-normal badge--warning"><?php echo app('translator')->get('Disabled'); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                        <button type="button" class="icon-btn ml-1 editBtn"
                                                data-toggle="modal" data-target="#editModal"
                                                data-vehicle="<?php echo e($item); ?>"
                                                data-action="<?php echo e(route('compagnie.fleet.vehicles.update', $item->id)); ?>"
                                                data-original-title="<?php echo app('translator')->get('Update'); ?>">
                                            <i class="la la-pen"></i>
                                        </button>
                                        <?php if($item->status != 1): ?>
                                            <button type="button"
                                            class="icon-btn btn--success ml-1 activeBtn"
                                            data-toggle="modal" data-target="#activeModal"
                                            data-id="<?php echo e($item->id); ?>"
                                            data-nick_name="<?php echo e($item->nick_name); ?>"
                                            data-register_no="<?php echo e($item->register_no); ?>"
                                            data-original-title="<?php echo app('translator')->get('Active'); ?>">
                                            <i class="la la-eye"></i>
                                        </button>
                                        <?php else: ?>
                                            <button type="button"
                                                class="icon-btn btn--danger ml-1 disableBtn"
                                                data-toggle="modal" data-target="#disableModal"
                                                data-id="<?php echo e($item->id); ?>"
                                                data-nick_name="<?php echo e($item->nick_name); ?>"
                                                data-register_no="<?php echo e($item->register_no); ?>"
                                                data-original-title="<?php echo app('translator')->get('Disable'); ?>">
                                                <i class="la la-eye-slash"></i>
                                            </button>
                                        <?php endif; ?>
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
                    <?php echo e(paginateLinks($vehicles)); ?>

                </div>
            </div>
        </div>
    </div>


    
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Add Vehicle'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.fleet.vehicles.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Seat Layout'); ?></label>
                            <select name="seat_layout" class="form-control">
                                <option value=""><?php echo app('translator')->get('Select an option'); ?></option>
                                <?php $__currentLoopData = $seatLayouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->layout); ?>"><?php echo e(__($item->layout)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('No of Deck'); ?></label>
                            <input type="number" min="0" class="form-control" placeholder="<?php echo app('translator')->get('Enter Number of Deck'); ?>" name="deck" required>
                        </div>

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Nick Name'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter nick name'); ?>" name="nick_name" required>
                        </div>

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Register No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Reg. No.'); ?>" name="register_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Engine No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Eng. No.'); ?>" name="engine_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Chasis No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Chasis No.'); ?>" name="chasis_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Model No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Model No.'); ?>" name="model_no" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Save'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Update Vehicle'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Seat Layout'); ?></label>
                            <select name="seat_layout" class="form-control">
                                <option value=""><?php echo app('translator')->get('Select an option'); ?></option>
                                <?php $__currentLoopData = $seatLayouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->layout); ?>"><?php echo e(__($item->layout)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('No of Deck'); ?></label>
                            <input type="number" min="0" class="form-control" placeholder="<?php echo app('translator')->get('Enter Number of Deck'); ?>" name="deck" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Nick Name'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter nick name'); ?>" name="nick_name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Register No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Reg. No.'); ?>" name="register_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Engine No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Eng. No.'); ?>" name="engine_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Chasis No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Chasis No.'); ?>" name="chasis_no" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Model No.'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Model No.'); ?>" name="model_no" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Update'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    
    <div id="activeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Active Vehicle'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.fleet.vehicles.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to active'); ?> <span class="font-weight-bold nick_name"></span> <?php echo app('translator')->get('Vehicle'); ?>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Active'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Disable Vehicle'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.fleet.vehicles.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to disable'); ?> <span class="font-weight-bold nick_name"></span> <?php echo app('translator')->get('Vehicle'); ?>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--danger"><?php echo app('translator')->get('Disable'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <a href="javascript:void(0)" class="btn btn--primary box--shadow1 addBtn"><i class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Add New'); ?></a>
    <form action="<?php echo e(route('compagnie.fleet.vehicles.search')); ?>" method="GET" class="form-inline float-sm-right bg--white mb-2 ml-0 ml-xl-2 ml-lg-0">
        <div class="input-group has_append  ">
            <input type="text" name="search" class="form-control" placeholder="<?php echo app('translator')->get('Reg. No.'); ?>" value="<?php echo e($search ?? ''); ?>">
            <div class="input-group-append">
                <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script>
    (function ($) {
        "use strict";

        $('.disableBtn').on('click', function () {
            var modal = $('#disableModal');
            modal.find('input[name=id]').val($(this).data('id'));
            modal.find('.nick_name').text($(this).data('nick_name') + "(" + $(this).data('register_no') + ")");
            modal.modal('show');
        });

        $('.activeBtn').on('click', function () {
            var modal = $('#activeModal');
            modal.find('input[name=id]').val($(this).data('id'));
            modal.find('.nick_name').text($(this).data('nick_name') + "(" + $(this).data('register_no') + ")");
            modal.modal('show');
        });
        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.editBtn').on('click', function () {
            var modal = $('#editModal');
            modal.find('form').attr('action' ,$(this).data('action'));
            var vehicle = $(this).data('vehicle');
            modal.find('input[name=nick_name]').val(vehicle.nick_name);
            modal.find('select[name=fleet_type]').val(vehicle.fleet_type_id);
            modal.find('input[name=deck]').val(vehicle.deck);
            modal.find('input[name=register_no]').val(vehicle.register_no);
            modal.find('input[name=engine_no]').val(vehicle.engine_no);
            modal.find('input[name=chasis_no]').val(vehicle.chasis_no);
            modal.find('input[name=model_no]').val(vehicle.model_no);
            modal.modal('show');
        });

    })(jQuery);

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('compagnie.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/fleet/vehicles.blade.php ENDPATH**/ ?>