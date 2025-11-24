<?php $__env->startSection('content'); ?>
    <div class="padding-top padding-bottom">
        <div class="container">
            <div class="profile__edit__wrapper">
                <div class="">

                    <div class="row justify-content-center">
                        <div class="col-xl-12">
                            <div class=" p-0">
                                <h5 class="title d-flex justify-content-start align-items-center gap-5">
                                    <div><?php echo e(__($pageTitle)); ?></div>
                                    <div>
                                        <button class="addBtn">Ajouter un compagnon de voyage</button>
                                    </div>
                                </h5>
                                <div class="row gy-3 p-4">
                                    <?php $__currentLoopData = $companions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($companion->alias != 'Moi-même'): ?>
                                            <div class="col-sm-4 mb-3 mb-sm-0">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title"><?php echo e($companion->civility); ?>.
                                                            <?php echo e($companion->alias); ?></h5>
                                                        <p class="card-text mb-2">
                                                            <?php echo e(dateFr($companion->birth_date, 'dayMonthYear')); ?></p>
                                                        <div class="d-flex justify-content-end gap-5">
                                                            <div class="">
                                                                <a href="#" class="editBtn" data-toggle="modal"
                                                                    data-target="#editModal"
                                                                    data-companion="<?php echo e($companion); ?>"
                                                                    data-action="<?php echo e(route('user.companion.update', $companion->id)); ?>"
                                                                    data-original-title="<?php echo app('translator')->get('Update'); ?>"> Editer</a>

                                                            </div>
                                                            <div class="">
                                                                <a href="#" class=" deleteBtn" data-toggle="modal"
                                                                    data-target="#deleteModal"
                                                                    data-id="<?php echo e($companion->id); ?>"
                                                                    data-action="<?php echo e(route('user.companion.destroy', $companion->id)); ?>"
                                                                    data-name="<?php echo e($companion->firstname . ' ' . $companion->lastname); ?>"
                                                                    data-original-title="<?php echo app('translator')->get('Delete'); ?>">Supprimer</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Add Companion'); ?></h5>

                </div>
                <form action="<?php echo e(route('user.companion.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"><?php echo app('translator')->get('Civility'); ?></label>
                            <select name="civility" id="civility" class="form-select" required>
                                <option value="M">M</option>
                                <option value="Mme">Mme</option>
                                <option value="Mx">Mx</option>
                            </select>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('First Name'); ?></label>
                            <input name="firstname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Last Name'); ?></label>
                            <input name="lastname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Birth Date'); ?></label>
                            <input type="date" name="birth_date" max="<?php echo e(date('Y-m-d')); ?>" class="form-control"
                                placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Email'); ?></label>
                            <input name="email" class="form-control" placeholder="" />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Mobile'); ?></label>
                            <input name="mobile" class="form-control" placeholder="" />
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class=""><?php echo app('translator')->get('Save'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Update Companion'); ?></h5>

                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"><?php echo app('translator')->get('Civility'); ?></label>
                            <select name="civility" id="civility" class="form-select" required>
                                <option value="M">M</option>
                                <option value="Mme">Mme</option>
                                <option value="Mx">Mx</option>
                            </select>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('First Name'); ?></label>
                            <input name="firstname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Last Name'); ?></label>
                            <input name="lastname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Birth Date'); ?></label>
                            <input type="date" name="birth_date" max="<?php echo e(date('Y-m-d')); ?>" class="form-control"
                                placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Email'); ?></label>
                            <input name="email" class="form-control" placeholder="" />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Mobile'); ?></label>
                            <input name="mobile" class="form-control" placeholder="" />
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class=""><?php echo app('translator')->get('Save'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Delete Companion'); ?></h5>

                </div>
                <form action="" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Are you sure to delete'); ?> <span class="font-weight-bold"></span>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger"><?php echo app('translator')->get('Delete'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $__env->startPush('script'); ?>
        <script>
            (function($) {
                "use strict";

                $('.deleteBtn').on('click', function() {
                    var modal = $('#deleteModal');
                    modal.find('form').attr('action', $(this).data('action'));
                    modal.find('.name').text($(this).data('name'));
                    modal.modal('show');
                });

                $('.addBtn').on('click', function() {
                    var modal = $('#addModal');
                    modal.modal('show');
                });

                $('.editBtn').on('click', function() {
                    var modal = $('#editModal');
                    var companion = $(this).data('companion');
                    modal.find('form').attr('action', $(this).data('action'));
                    modal.find('select[name=civility]').val(companion.civility);
                    modal.find('input[name=firstname]').val(companion.firstname);
                    modal.find('input[name=lastname]').val(companion.lastname);
                    modal.find('input[name=birth_date]').val(companion.birth_date);
                    modal.find('input[name=email]').val(companion.email);
                    modal.find('input[name=mobile]').val(companion.mobile);
                    modal.modal('show');
                });

            })(jQuery);
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/user/companions.blade.php ENDPATH**/ ?>