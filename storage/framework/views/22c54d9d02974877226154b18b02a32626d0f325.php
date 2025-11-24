<?php $__env->startSection('content'); ?>
    <?php
        setlocale(LC_TIME, 'fr_FR.UTF-8');
    ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <div class="bg-light">
        <div class="container sdk">
            <form action="<?php echo e(route('ticket.book.wave', $trip->id)); ?>" method="GET" id="bookingForm" class="row gy-2">
                <div class="row gx-xl-5 gy-4 gy-sm-5 justify-content-between" style="margin-top: 20px; margin-bottom: 20px">

                    <div class="col-lg-7 col-md-8 ">
                        <div class="">

                            <input type="text" name="amount"
                                value="<?php echo e(applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs()) * $array[1]); ?>"
                                hidden>
                            <input type="hidden" name="seats" value="<?php echo e($array[1]); ?>" />
                            <input type="hidden" name="date_of_journey" value="<?php echo e($array[0]); ?>" />
                            <?php for($i = 0; $i < $array[1]; $i++): ?>
                                <div class="passenger-container bg-white p-4 radius-5 my-4"
                                    style="background: white !important;">
                                    <div class="border-bottom pt-3">Information sur le passager n°<?php echo e($i + 1); ?></div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label" for="companion<?php echo e($i + 1); ?>">Selectionner un
                                            compagnon enrégistré</label>
                                        <select id="companion<?php echo e($i + 1); ?>" name="companion[]" class="form-select">
                                            <option selected disabled>Selectionner</option>
                                            <?php $__currentLoopData = $companions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($companion->id); ?>"><?php echo e($companion->alias); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="first_name<?php echo e($i + 1); ?>"><?php echo app('translator')->get('First name'); ?></label>
                                            <input id="first_name<?php echo e($i + 1); ?>" type="text"
                                                name="first_name<?php echo e($i); ?>" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="last_name<?php echo e($i + 1); ?>"><?php echo app('translator')->get('Last name'); ?></label>
                                            <input id="last_name<?php echo e($i + 1); ?>" type="text"
                                                name="last_name<?php echo e($i); ?>" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="mobile<?php echo e($i + 1); ?>"><?php echo app('translator')->get('Mobile'); ?></label>
                                            <input id="mobile<?php echo e($i + 1); ?>" type="text"
                                                name="mobile<?php echo e($i); ?>" class="form--control" required>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>



                        </div>
                    </div>
                    <div class="col-lg-1"> </div>
                    <div class="col-lg-4">
                        <div class="card--payment">
                            <div class="">
                                <div style="font-size: 22px; color: #0a0e26">Votre commande</div>

                                <div class="border radius-5 bg-white mb-2">
                                    <div class="card-body">
                                        <h6 class="card-title text-capitalize ">
                                            <?php echo e(showDateTimeFr($array[0], 'd - m - Y')); ?></h6>
                                        <div class="d-flex">
                                            <div class="pe-2">
                                                <div><?php echo e(showDateTime($trip->schedule->start_from, 'H:i')); ?></div>
                                                <div><?php echo e(showDateTime($trip->schedule->end_at, 'H:i')); ?></div>
                                            </div>
                                            <div class=" pe-2 pt-2">
                                                <img src="<?php echo e(asset('assets/images/route.png')); ?>"
                                                    style="width: 24px; height: 24px" alt="">
                                            </div>
                                            <div class="">
                                                <div><?php echo e($trip->startFrom->name); ?></div>
                                                <div><?php echo e($trip->endTo->name); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card border-0 mb-2">
                                    <div class="card-body p-3 fs-5">
                                        <div class="d-flex justify-content-between border-bottom pb-2">
                                            <div class="text-capitalize">Un billet</div>
                                            <div>
                                                <?php if(promotion($trip->compagnie_id)): ?>
                                                    <s><?php echo e(applyTransferFee($array[2] + bonusKKs())); ?>

                                                        <?php echo e(__($general->cur_sym)); ?></s>
                                                <?php endif; ?>
                                                <?php echo e(amount(applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs()))); ?>

                                                <?php echo e(__($general->cur_sym)); ?>

                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between pt-2">
                                            <div>Total</div>
                                            <?php
                                                $total =
                                                    $array[2] * $array[1] - $array[1] * promotion($trip->compagnie_id);
                                            ?>

                                            <div>
                                                <?php if(promotion($trip->compagnie_id)): ?>
                                                    <s><?php echo e(applyTransferFee($array[2] + bonusKKs()) * $array[1]); ?>

                                                        <?php echo e(__($general->cur_sym)); ?></s>
                                                <?php endif; ?>
                                                <?php echo e(amount(applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs()) * $array[1])); ?>

                                                <?php echo e(__($general->cur_sym)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-12">
                                <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                    class="btn text-white" style="font-weight: bold; background-color: #1dc8ff;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class=""><img src="<?php echo e(asset('assets/images/method_payment/wave.png')); ?>"
                                                width="30" alt=""></div>
                                        <div class=""><?php echo app('translator')->get('Pay now'); ?></div>
                                    </div>


                                </button>
                            </div>


                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php $notify[] = ['success', 'Billet(s) reservé(s) avec succès.'];  ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            var companions = <?php echo json_encode($companions); ?>;

            $("select[name='companion[]']").change(function() {
                var selectedCompanionId = $(this).val();
                var selectedCompanion = companions.find(c => c.id == selectedCompanionId);

                // Fill the corresponding input fields
                $(this).closest('.passenger-container').find("input[name^='first_name']").val(selectedCompanion
                    .firstname);
                $(this).closest('.passenger-container').find("input[name^='last_name']").val(selectedCompanion
                    .lastname);
                $(this).closest('.passenger-container').find("input[name^='mobile']").val(selectedCompanion
                    .mobile);

                // Disable the selected option in other select elements
                $("select[name='companion[]']").not(this).find(`option[value='${selectedCompanionId}']`).prop(
                    'disabled', true);
            });

            // When a companion is deselected, enable it in all select elements
            $("select[name='companion[]']").on('select2:unselect', function() {
                var deselectedCompanionId = $(this).val();

                $("select[name='companion[]']").find(`option[value='${deselectedCompanionId}']`).prop(
                    'disabled', false);
            });

        })(jQuery);
    </script>
    <script src="<?php echo e(asset('assets/global/js/sweetalert.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/global/js/meta.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make($activeTemplate . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/next_book_ticket_wave.blade.php ENDPATH**/ ?>