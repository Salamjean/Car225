<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th><?php echo app('translator')->get('Réf'); ?></th>
                                    <th><?php echo app('translator')->get('Titre'); ?></th>
                                    <th>Montant par compagnie</th>
                                    <th>Montant par prestation</th>
                                    <th>Total</th>
                                    <th><?php echo app('translator')->get('Compagnies'); ?></th>
                                    <th><?php echo app('translator')->get('Status'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td data-label="<?php echo app('translator')->get('Ref'); ?>">
                                            <?php echo e(__($item->reference)); ?>

                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Titre'); ?>">
                                            <?php echo e(__($item->name)); ?>

                                        </td>

                                        <td data-label="Montant par compagnie">
                                            <?php echo e(amount($item->amount)); ?> <?php echo e(__($general->cur_text)); ?>

                                        </td>
                                        <td data-label="Montant par prestation">
                                            <?php echo e(amount($item->amount_user_by_trip)); ?> <?php echo e(__($general->cur_text)); ?>

                                        </td>

                                        <td data-label="Montant par prestation">
                                            <?php echo e(amount($item->amount * count(json_decode($item->compagnie_id)))); ?>

                                            <?php echo e(__($general->cur_text)); ?>

                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Compagnies'); ?>">

                                            <?php $__currentLoopData = json_decode($item->compagnie_id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="text--small badge font-weight-normal badge--primary">
                                                    <?php echo e(App\Models\Compagnie::find($value)->name); ?>

                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Status'); ?>">
                                            <?php if($item->status == 1): ?>
                                                <span
                                                    class="text--small badge font-weight-normal badge--success"><?php echo app('translator')->get('Active'); ?></span>
                                            <?php else: ?>
                                                <span
                                                    class="text--small badge font-weight-normal badge--warning"><?php echo app('translator')->get('Disabled'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                            <a href="<?php echo e(route('admin.marketing.promotion.show', $item->id)); ?>"
                                                class="icon-btn" data-toggle="tooltip" title=""
                                                data-original-title="<?php echo app('translator')->get('Details'); ?>">
                                                <i class="las la-desktop text--shadow"></i>
                                            </a>
                                            

                                            <?php if($item->status == '1'): ?>
                                                <button type="button" class="icon-btn btn--success ml-1 activeBtn"
                                                    data-toggle="modal" data-target="#activeModal"
                                                    data-id="<?php echo e($item->id); ?>" data-name="<?php echo e($item->reference); ?>"
                                                    data-original-title="<?php echo app('translator')->get('Active'); ?>">
                                                    <i class="la la-eye"></i>
                                                </button>
                                            <?php elseif($item->status == '0'): ?>
                                                <button type="button" class="icon-btn btn--danger ml-1 disableBtn"
                                                    data-toggle="modal" data-target="#disableModal"
                                                    data-id="<?php echo e($item->id); ?>" data-name="<?php echo e($item->reference); ?>"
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
            </div>
        </div>
    </div>


    
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Créer une promotion'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('admin.marketing.promotion.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Titre'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Titre'); ?>" name="name"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Description'); ?></label>
                            <textarea type="text" class="form-control" name="description"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par compagnie</label>
                            <input type="number" min="1000" class="form-control" placeholder="Montant par compagnie"
                                name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control" placeholder="Montant par compagnie"
                                name="amount_user_by_trip" required>
                        </div>


                        <div class="form-group">
                            <label class="form-control-label font-weight-bold" for="compagnie_id"><?php echo app('translator')->get('Compagnie(s) Concerné(es)'); ?></label>
                            <select class="select2-basic" name="compagnies[]" id="compagnie_id" multiple="multiple"
                                required>
                                <?php $__currentLoopData = $compagnies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>">
                                        <?php echo e(__($item->name)); ?></option>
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

    
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Modifier Promotion'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Titre'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Titre'); ?>" name="name"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Description'); ?></label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par compagnie</label>
                            <input type="number" min="1000" class="form-control"
                                placeholder="Montant par compagnie" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control"
                                placeholder="Montant par compagnie" name="amount_user_by_trip" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"
                                for="compagnies_id"><?php echo app('translator')->get('Compagnie(s) Concerné(es)'); ?></label>
                            <select class="select2-basic" name="compagniess[]" id="compagnies_id" multiple="multiple"
                                required>
                                <?php $__currentLoopData = $compagnies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>" data-name="<?php echo e($item->name); ?>">
                                        <?php echo e(__($item->name)); ?></option>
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
                    <h5 class="modal-title"> <?php echo app('translator')->get('Desactiver Promotion'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('admin.marketing.promotion.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Etes-vous sure de désactiver'); ?> <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--danger"><?php echo app('translator')->get('Désactiver'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Activer Promotion'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('admin.marketing.promotion.active.disable')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get("Etes-vous sure d'activer la promotion "); ?> <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--success"><?php echo app('translator')->get('Activer'); ?></button>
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

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var modal = $('#editModal');
                var promotion = $(this).data('promotion');
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('input[name=name]').val(promotion.name);
                modal.find('input[name=reference]').val(promotion.reference);
                modal.find('input[name=amount]').val(promotion.amount);
                modal.find('input[name=amount_user_by_trip]').val(promotion.amount_user_by_trip);
                modal.find('select[name="compagniess[]"]').val(JSON.parse(promotion.compagnie_id)).trwigger(
                    'change');
                modal.find('textarea[name=description]').val(promotion.description);
                modal.modal('show');
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/admin/marketing/promotions.blade.php ENDPATH**/ ?>