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
                                    <th><?php echo app('translator')->get('Name'); ?></th>
                                    <th><?php echo app('translator')->get('Stations'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $counters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td data-label="<?php echo app('translator')->get('Actor'); ?>">
                                            <?php if($item->personal): ?>
                                                <a
                                                    href="<?php echo e(route('compagnie.personal.detail', $item->personal_id)); ?>"><?php echo e(__($item->personal->name)); ?></a>
                                            <?php else: ?>
                                                <span class="">#</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Name'); ?>">
                                            <?php echo e(__($item->name)); ?>

                                        </td>

                                        <td data-label="<?php echo app('translator')->get('Stations'); ?>">

                                            <?php $__empty_2 = true; $__currentLoopData = $item->stations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $station): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                <span data-toggle="modal" data-target="#showStationModal<?php echo e($station->id); ?>"
                                                    class="text--small badge font-weight-normal <?php echo e($station->status == 'enabled' ? 'badge--success' : 'badge--danger'); ?> "
                                                    style="cursor: pointer;"
                                                >
                                                    <?php echo e($station->station_name); ?>

                                                </span>
                                                
                                                <div id="showStationModal<?php echo e($station->id); ?>" class="modal fade" style="text-align: left;"
                                                    tabindex="-1" role="dialog">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"> <?php echo app('translator')->get('Detail'); ?></h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form
                                                                action="<?php echo e(route('compagnie.manage.counter.station.update', $station->id)); ?>"
                                                                method="POST">
                                                                <?php echo csrf_field(); ?>
                                                                <?php echo method_field('PUT'); ?>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            <?php echo app('translator')->get('Station name'); ?></label>
                                                                        <input type="text" class="form-control"
                                                                            name="station_name"
                                                                            value="<?php echo e($station->station_name); ?>">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            <?php echo app('translator')->get('Location'); ?></label>
                                                                        <textarea name="location" class="form-control" placeholder="<?php echo app('translator')->get('Enter Location'); ?>"><?php echo e($station->location); ?></textarea>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            <?php echo app('translator')->get('Mobile'); ?></label>
                                                                        <input type="text" class="form-control"
                                                                            placeholder="<?php echo app('translator')->get('Enter Counter Contact Number'); ?>" name="mobile" value="<?php echo e($station->mobile); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">

                                                                    <button type="button" class="btn btn--dark"
                                                                        data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                                                                        <a
                                                                        href="<?php echo e(route('compagnie.manage.counter.station.enableDisable', $station->id)); ?>"
                                                                        class="btn <?php echo e($station->status == 'enabled' ? 'btn--danger' : 'btn--success'); ?> "
                                                                    >
                                                                        <?php echo e($station->status == 'enabled' ? 'Désactiver' : 'Activé'); ?>

                                                                    </a>
                                                                    <button type="submit"
                                                                        class="btn btn--primary"><?php echo app('translator')->get('Update'); ?></button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                vide...
                                            <?php endif; ?>
                                        </td>

                                        <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                            <button type="button" class="icon-btn btn--success ml-1 addStationBtn"
                                                data-toggle="modal" data-target="#addStationModal"
                                                data-counter="<?php echo e($item); ?>" data-original-title="<?php echo app('translator')->get('Add Station'); ?>">
                                                <i class="la fa-plus"></i>
                                            </button>

                                            <button type="button" class="icon-btn ml-1 editBtn" data-toggle="modal"
                                                data-target="#editModal" data-counter="<?php echo e($item); ?>"
                                                data-action="<?php echo e(route('compagnie.manage.counter.update', $item->id)); ?>"
                                                data-original-title="<?php echo app('translator')->get('Update'); ?>">
                                                <i class="la la-pen"></i>
                                            </button>

                                            <button type="button" class="icon-btn btn--danger ml-1 deleteBtn"
                                                data-toggle="modal" data-target="#deleteModal"
                                                data-id="<?php echo e($item->id); ?>" data-name="<?php echo e($item->name); ?>"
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
            </div>
        </div>
    </div>


    
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Add Counter'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.manage.counter.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Name'); ?></label>
                            <select class="form-control" placeholder="<?php echo app('translator')->get('Enter Counter Name'); ?>" name="name" required>
                                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->name); ?>"><?php echo e($item->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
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

    
    <div id="addStationModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Add Station'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.manage.counter.station.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" class="form-control" name="counter_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Station name'); ?></label>
                            <input type="text" class="form-control" name="station_name">
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Location'); ?></label>
                            <textarea name="location" class="form-control" placeholder="<?php echo app('translator')->get('Enter Location'); ?>"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Mobile'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter Counter Contact Number'); ?>" name="mobile">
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
                    <h5 class="modal-title"> <?php echo app('translator')->get('Update Counter'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Name'); ?></label>
                            <select class="form-control" placeholder="<?php echo app('translator')->get('Enter Counter Name'); ?>" name="name" required>
                                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->name); ?>"><?php echo e($item->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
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
                    <h5 class="modal-title"> <?php echo app('translator')->get('Active Counter'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.manage.counter.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to active'); ?> <span class="font-weight-bold name"></span> <?php echo app('translator')->get('Counter'); ?>?</p>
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
                    <h5 class="modal-title"><?php echo app('translator')->get('Disable Counter'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.manage.counter.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to disable'); ?> <span class="font-weight-bold name"></span> <?php echo app('translator')->get('Counter'); ?>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--danger"><?php echo app('translator')->get('Disable'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Disable Counter'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.manage.counter.delete')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to disable'); ?> <span class="font-weight-bold name"></span> <?php echo app('translator')->get('Counter'); ?>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--danger" disabled><?php echo app('translator')->get('Delete'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i
            class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Add New'); ?></a>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            $('.disableBtn').on('click', function() {
                var modal = $('#disableModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function() {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.deleteBtn').on('click', function() {
                var modal = $('#deleteModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.addStationBtn').on('click', function() {
                var modal = $('#addStationModal');
                var counter = $(this).data('counter');
                modal.find('input[name=counter_id]').val(counter.id);
                modal.modal('show');

            });

            $('.editBtn').on('click', function() {
                var modal = $('#editModal');
                var counter = $(this).data('counter');
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('select[name=name]').val(counter.name);
                // modal.find('input[name=city]').val(counter.city);
                // modal.find('input[name=mobile]').val(counter.mobile);
                // modal.find('textarea[name=location]').val(counter.location);
                modal.modal('show');
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('compagnie.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/counter/list.blade.php ENDPATH**/ ?>