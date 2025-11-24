<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-lg-12">

            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th><?php echo app('translator')->get('Date de création'); ?></th>
                                    <th><?php echo app('translator')->get('Image'); ?></th>
                                    <th><?php echo app('translator')->get('Title'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td data-label="<?php echo app('translator')->get('Date de création'); ?>">
                                            <?php echo e(dateFr($post->created_at, 'dayMonthYear')); ?>

                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Image'); ?>">
                                            <img src="<?php echo e(asset($post->image)); ?>" width="100" />
                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Title'); ?>">
                                            <?php echo e($post->title); ?>

                                        </td>
                                        <td data-label="<?php echo app('translator')->get('Action'); ?>">



                                            <button type="button" class="icon-btn btn--primary ml-1 editBtn"
                                                data-toggle="modal" data-target="#editModal" data-id="<?php echo e($post->id); ?>"
                                                data-action="<?php echo e(route('admin.post.update', $post->id)); ?>" data-post="<?php echo e($post); ?>"
                                                data-original-title="<?php echo app('translator')->get('Edit'); ?>">
                                                <i class="las la-pen"></i>
                                            </button>

                                            <button type="button" class="icon-btn btn--danger ml-1 deleteBtn"
                                                data-toggle="modal" data-target="#deleteModal" data-id="<?php echo e($post->id); ?>"
                                                data-title="<?php echo e($post->title); ?>"
                                                data-action="<?php echo e(route('admin.post.destroy', $post->id)); ?>"
                                                data-original-title="<?php echo app('translator')->get('Delete'); ?>">
                                                <i class="la la-trash"></i>
                                            </button>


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

            </div>
        </div>

        <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"> <?php echo app('translator')->get('Créer un bonus'); ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="<?php echo e(route('admin.post.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Title'); ?></label>
                                <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Title'); ?>" name="title"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Title'); ?></label>
                                <textarea name="desctiption" class="form-control" id="" rows="10"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Image'); ?></label>
                                <input type="file" accept=".jpg, .jpeg, .png" class="form-control"
                                    placeholder="<?php echo app('translator')->get('Image'); ?>" name="image" required>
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
                        <h5 class="modal-title"> <?php echo app('translator')->get('Modifier bonus kks'); ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Title'); ?></label>
                                <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Title'); ?>" name="title"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Title'); ?></label>
                                <textarea name="desctiption" class="form-control" id="" rows="10"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> <?php echo app('translator')->get('Image'); ?></label>
                                <input type="file" class="form-control" placeholder="<?php echo app('translator')->get('Image'); ?>"
                                    name="image">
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

        
        <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?php echo app('translator')->get('Suppression d\un poste'); ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <input type="text" name="id" hidden="true">
                        <div class="modal-body">
                            <p><?php echo app('translator')->get('Are you sure to disable'); ?> <span class="font-weight-bold title"></span> ?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn--dark" data-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                            <button type="submit" class="btn btn--danger"><?php echo app('translator')->get('Delete'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i
            class="fa fa-fw fa-plus"></i><?php echo app('translator')->get('Créer un poste'); ?></a>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var modal = $('#editModal');
                var post = $(this).data('post');
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('input[name=title]').val(post.title);
                modal.find('textarea[name=description]').val(post.description);
                modal.modal('show');
            });

            $('.deleteBtn').on('click', function() {
                var modal = $('#deleteModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('form').attr('action', $(this).data('action'));

                modal.find('.title').text($(this).data('title'));
                modal.modal('show');
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/admin/post/list.blade.php ENDPATH**/ ?>