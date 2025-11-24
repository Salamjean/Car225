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
                                    <th><?php echo app('translator')->get('N°'); ?></th>
                                    <th><?php echo app('translator')->get('Layout'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td data-label="<?php echo app('translator')->get('Actor'); ?>">
                                        <?php if($item->personal): ?>
                                            <a href="<?php echo e(route('compagnie.personal.detail', $item->personal_id)); ?>"><?php echo e(__($item->personal->name)); ?></a>
                                        <?php else: ?>
                                            <span class="">Vous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="<?php echo app('translator')->get('S.N.'); ?>">
                                        <?php echo e($item ->current_page-1 * $item ->per_page + $loop->iteration); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Layout'); ?>">
                                        <?php echo e(__($item->layout)); ?>

                                    </td>
                                    <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                        <button type="button" class="icon-btn ml-1 editBtn"
                                                data-toggle="modal" data-target="#editModal"
                                                data-layout="<?php echo e(__($item->layout)); ?>"
                                                data-action="<?php echo e(route('compagnie.fleet.seat.layouts.update', $item->id)); ?>"
                                                data-original-title="<?php echo app('translator')->get('Update'); ?>">
                                            <i class="la la-pen"></i>
                                        </button>

                                        <button type="button"
                                                class="icon-btn btn--danger ml-1 removeBtn"
                                                data-toggle="modal" data-target="#removeModal"
                                                data-id="<?php echo e($item->id); ?>"
                                                data-original-title="<?php echo app('translator')->get('Delete'); ?>">
                                            <i class="las la-trash"></i>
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
                    <?php echo e(paginateLinks($layouts)); ?>

                </div>
            </div>
        </div>
    </div>


    
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Add Seat Layouts'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.fleet.seat.layouts.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Layout'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('2 x 3'); ?>" name="layout" required>
                            <small class="text-primary"><?php echo app('translator')->get('Just type left and right value, a seperator (x) will be added automatically'); ?></small>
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
                    <h5 class="modal-title"> <?php echo app('translator')->get('Update Seat Layouts'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Layout'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('2 x 3'); ?>" name="layout" required>
                            <small class="text-primary"><?php echo app('translator')->get('Just type left and right value, a seperator (x) will be added automatically'); ?></small>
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

    
    <div id="removeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Delete Seat Layouts'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('compagnie.fleet.seat.layouts.delete')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <strong><?php echo app('translator')->get('Are you sure, you want to delete this?'); ?></strong>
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
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Add New'); ?></a>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>

    <script>
        (function ($) {
            "use strict";

            $(document).on('keypress', 'input[name=layout]', function(e){
                var layout = $(this).val();
                if(layout != ''){
                    if(layout.length > 0 && layout.length <= 1)
                    $(this).val(`${layout} x `);

                    if(layout.length > 4) {
                        return false;
                    }
                }
            });

            $(document).on('keyup', 'input[name=layout]', function(e){
                var key = event.keyCode || event.charCode;
                if( key == 8 || key == 46 ){
                    console.log($(this).val());
                    $(this).val($(this).val().replace(' x ',''));
                }

            });

            $('.removeBtn').on('click', function () {
                var modal = $('#removeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.modal('show');
            });

            $('.addBtn').on('click', function () {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.editBtn').on('click', function () {
                var modal = $('#editModal');
                modal.find('form').attr('action' ,$(this).data('action'));
                modal.find('input[name=layout]').val($(this).data('layout'));
                modal.modal('show');
            });

        })(jQuery);

    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('compagnie.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/fleet/seat_layouts.blade.php ENDPATH**/ ?>