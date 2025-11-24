<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-lg-12">

            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th><?php echo app('translator')->get('Logo'); ?></th>
                                <th><?php echo app('translator')->get('Nom Compagnie'); ?></th>
                                <th><?php echo app('translator')->get('Abbréviation'); ?></th>
                                <th><?php echo app('translator')->get('E-mail'); ?> - <?php echo app('translator')->get('Téléphone'); ?></th>
                                <th><?php echo app('translator')->get('Localisation'); ?></th>
                                <th><?php echo app('translator')->get('Joined At'); ?></th>
                                <th><?php echo app('translator')->get('Status'); ?></th>
                                <th><?php echo app('translator')->get('Action'); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td data-label="<?php echo app('translator')->get('Logo'); ?>">
                                    <img src="<?php echo e(getImage(imagePath()['logo']['compagnie']['path'].'/'.$company->logo,imagePath()['logo']['compagnie']['size'])); ?>" class="img-responsive" />
                                </td>
                                <td data-label="<?php echo app('translator')->get('Nom Compagnie'); ?>">
                                    <span class="font-weight-bold"><?php echo e($company->name); ?></span>
                                    <br>
                                    <span class="small">
                                    <a href="<?php echo e(route('admin.companies.detail', $company->id)); ?>"><span>@</span><?php echo e($company->username); ?></a>
                                    </span>
                                </td>

                                <td data-label="<?php echo app('translator')->get('Single'); ?>">
                                    <span class="small"><?php echo e($company->single); ?></span>
                                </td>
                                <td data-label="<?php echo app('translator')->get('E-mail-Téléphone'); ?>">
                                    <?php echo e($company->email); ?><br><?php echo e($company->mobile); ?>

                                </td>
                                <td data-label="<?php echo app('translator')->get('Localisation'); ?>">
                                    <?php if($company->country_code == 225): ?>
                                        <span class="small">Côte d'Ivoire , </span>
                                    <?php endif; ?>
                                    <span class="small"><?php echo e(@$company->city->name); ?>, </span>
                                    <span class="small"><?php echo e(@$company->address); ?>, </span>
                                </td>
                                <td data-label="<?php echo app('translator')->get('Joined At'); ?>">
                                    <?php echo e(showDateTime($company->created_at)); ?> <br> <?php echo e(diffForHumans($company->created_at)); ?>

                                </td>
                                <td data-label="<?php echo app('translator')->get('Status'); ?>">
                                    <?php if($company->status == 1): ?>
                                        <span class="badge badge-pill bg--success"><?php echo app('translator')->get('Active'); ?></span>
                                    <?php elseif($company->status == 0): ?>
                                        <span class="badge badge-pill bg--danger"><?php echo app('translator')->get('Banned'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="<?php echo app('translator')->get('Action'); ?>">
                                    <a href="<?php echo e(route('admin.companies.detail', $company->id)); ?>" class="icon-btn" data-toggle="tooltip" title="" data-original-title="<?php echo app('translator')->get('Details'); ?>">
                                        <i class="las la-desktop text--shadow"></i>
                                    </a>
                                    &nbsp;&nbsp;

                                    <?php if($company->password_reset_status != 1): ?>
                                            <button type="button"
                                            class="icon-btn btn--primary ml-1 activeBtn"
                                            data-toggle="modal" data-target="#activeModal"
                                            data-id="<?php echo e($company->id); ?>"
                                            data-name="<?php echo e($company->name); ?>"
                                            data-original-title="<?php echo app('translator')->get('Active'); ?>">
                                            <i class="las la-sync-alt"></i>
                                        </button>
                                        <?php else: ?>
                                            <button type="button"
                                                class="icon-btn btn--warning ml-1 disableBtn"
                                                data-toggle="modal" data-target="#disableModal"
                                                data-id="<?php echo e($company->id); ?>"
                                                data-name="<?php echo e($company->name); ?>"
                                                data-original-title="<?php echo app('translator')->get('Disable'); ?>">
                                                <i class="las la-sync-alt"></i>
                                            </button>
                                        <?php endif; ?>

                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td class="text-muted text-center" colspan="100%"><?php echo e(__($emptyMessage)); ?></td>
                                </tr>
                            <?php endif; ?>

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                <div class="card-footer py-4">
                    <?php echo e(paginateLinks($companies)); ?>

                </div>
            </div>
        </div>
        
     <div id="activeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Réinitialiser le mot de passe'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('admin.companies.resetdefaultpassword')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get('Etes-vous sure de réinitialiser le mot de passe de : '); ?> <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--warning"><?php echo app('translator')->get('Réinitialiser'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Réinitialiser le mot de passe '); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('admin.companies.resetdefaultpassword')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p><?php echo app('translator')->get("Etes-vous sure de réinitialiser à nouveau le mot de passe"); ?> <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                        <button type="submit" class="btn btn--warning"><?php echo app('translator')->get('Réinitialiser'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <div>
        <a class="btn btn-sm btn--primary box--shadow1 text--small" href="<?php echo e(route('admin.companies.register')); ?>"><i class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Add New'); ?></a>
    </div>
    <div>
        <br />
    </div>
    <form action="<?php echo e(route('admin.companies.search', $scope ?? str_replace('admin.companies.', '', request()->route()->getName()))); ?>" method="GET" class="form-inline float-sm-right bg--white">
        <div class="input-group has_append">
            <input type="text" name="search" class="form-control" placeholder="<?php echo app('translator')->get('Username or email'); ?>" value="<?php echo e($search ?? ''); ?>">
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
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function () {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });



        })(jQuery);

    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/admin/companies/list.blade.php ENDPATH**/ ?>