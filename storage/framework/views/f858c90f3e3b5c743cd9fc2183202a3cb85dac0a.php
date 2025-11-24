<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            @media (min-width: 640px) {
                .sub_container {
                    margin-top: 20px;
                    margin-bottom: 20px;
                }

                .seat-overview-wrapper {
                    padding-top: 20px;
                    padding-bottom: 20px;
                }
            }

            @media (max-width: 640px) {
                .image---fluid {
                    display: none !important;
                }
            }
        </style>
    <?php $__env->stopPush(); ?>
    <div class="padding-top padding-bottom bg-light">
        <div class="container ">
            <div class="row gx-xl-5 gy-4 gy-sm-5 justify-content-between position-relative sub_container" style="">
                <div class="position-absolute d-flex justify-content-center image---fluid">
                    <svg style="width: 50%" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#FFD6E8"
                            d="M25.5,-18.2C30.1,-6.8,28.8,4.5,23.5,15C18.3,25.5,9.1,35.1,-9.5,40.6C-28.1,46.1,-56.1,47.3,-60.7,37.3C-65.2,27.2,-46.2,5.8,-32.1,-11C-18.1,-27.8,-9,-40,0.7,-40.4C10.5,-40.8,21,-29.5,25.5,-18.2Z"
                            transform="translate(100 100)" />
                    </svg>
                </div>
                <div class="col-lg-5 d-flex position-sticky justify-content-center image---fluid">
                    <img src="<?php echo e(asset('assets/images/Save.svg')); ?>" />
                </div>
                <div class="col-lg-1"> </div>
                <div class="col-lg-6 col-md-8 ">

                    <div class="seat-overview-wrapper bg-white d-flex justify-content-center align-items-center">
                        <form action="" method="GET" id="bookingForm" class="row gy-2">
                            <input type="text" name="price" hidden>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fs-5" for="seats"><?php echo app('translator')->get('Nombre de place'); ?></label>
                                    <input id="seats" type="number" name="seats" class="form-control fs-5"
                                        min="1" required>
                                </div>
                            </div>
                            <div class="col-12 pt-2">
                                <div class="form-group">
                                    <label for="date_of_journey" class="form-label fs-5"><?php echo app('translator')->get('Journey Date'); ?></label>
                                    <input type="date" id="date_of_journey"
                                        min="<?php echo e(\Carbon\Carbon::now()->addDay()->toDateString()); ?>"
                                        class="form-control fs-5"
                                        value="<?php echo e(Session::get('date_of_journey') ? Session::get('date_of_journey') : date('m/d/Y')); ?>"
                                        name="date_of_journey">
                                </div>
                            </div>

                            <div class="col-12">
                                <div id="error"
                                    class="text--danger text--small d-flex justify-content-center text-center"
                                    style="font-size: 14px; line-height: 1em"></div>
                                <div id="success" class="text--success text--small d-flex justify-content-center"
                                    style="font-size: 14px; line-height: 1em"></div>
                                <div id="warning" class="text--warning text--small d-flex justify-content-center"
                                    style="font-size: 14px; line-height: 1em"></div>
                                <div id="nbSeats" class="text--dark text--small d-flex justify-content-center"></div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn text-dark"
                                    style="font-weight: bold; background-color: #FFFFFF; border:1px solid #8A8A8A; box-shadow:2px 2px;"
                                    id="progress-next"
                                    data-url="<?php echo e(route('ticket.controller', ['id' => $trip->id, 'type' => 'cinetPay'])); ?>">
                                    <div class="d-flex justify-content-between align-content-center align-items-center">
                                        <div>Continuer avec cinetPay</div>
                                        <div><img src="<?php echo e(asset('assets/images/method_payment/cinetPay.png')); ?>"
                                                alt="cinetPaye" height="20"></div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-12 pt-1">
                                <button type="submit" class="btn text-white"
                                    data-url="<?php echo e(route('ticket.controller', ['id' => $trip->id, 'type' => 'wave'])); ?>"
                                    style="font-weight: bold; background-color: #1dc8ff; " id="progress-next-wave">
                                    <div class="d-flex justify-content-between align-content-center align-items-center">
                                        <div class=""><?php echo app('translator')->get('Continuer avec Wave'); ?></div>
                                        <div class=""><img src="<?php echo e(asset('assets/images/method_payment/wave.png')); ?>"
                                                width="30" height="30" alt="wave"></div>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <div class="modal fade" id="bookConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> <?php echo app('translator')->get('Confirm Booking'); ?></h5>
                    <button type="button" class="w-auto btn--close" data-bs-dismiss="modal"><i
                            class="las la-times"></i></button>
                </div>
                <div class="modal-body">
                    <strong class="text-dark"><?php echo app('translator')->get('Are you sure to book these seats?'); ?></strong>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--danger w-auto btn--sm px-3" data-bs-dismiss="modal">
                        <?php echo app('translator')->get('Close'); ?>
                    </button>
                    <button type="submit" class="btn btn--success btn--sm w-auto" id="btnBookConfirm">
                        <?php echo app('translator')->get('Confirm'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('assets/global/js/sweetalert.min.js')); ?>"></script>

    <script>
        (function($) {
            "use strict";


            $(document).on('change', 'input[name="date_of_journey"]', 'input[name="seats"]', function(e) {
                var dateCick = $('input[name="date_of_journey"]').val();
                var nbplace = $('input[name="seats"]').val();
                verifyDateNbPlaceDispo(dateCick, nbplace)
            });

            // check price, booked seat etc
            function verifyDateNbPlaceDispo(date, nbplace) {

                var data = {
                    "trip_id": '<?php echo e($trip->id); ?>',
                    "date": date,
                    "nbplace": nbplace,
                }
                $.ajax({
                    type: "get",
                    url: "<?php echo e(route('ticket.verify-date-nb-place-dispo')); ?>",
                    data: data,
                    success: function(response) {
                        var success = document.getElementById('success');
                        var error = document.getElementById('error');
                        var warning = document.getElementById('warning');
                        var nbSeat = document.getElementById('nbSeats');
                        var input = document.getElementById("seats");
                        if (response.status === 'error') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message,
                            })
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}`
                            input.setAttribute("max", parseInt(response.nb));
                        }
                        if (response.status === 'warning') {

                            Swal.fire({
                                icon: 'warning',
                                title: 'Attention',
                                text: response.message,
                            })
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}`
                            input.setAttribute("max", parseInt(response.nb));
                        }
                        if (response.status === 'success') {
                            // iziToast.show({
                            //     title: 'Succès',
                            //     color : 'green',

                            // });
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}`
                            input.setAttribute("max", parseInt(response.nb));
                        }
                    }
                });
            }

            var action;


            $('#bookingForm button[type="submit"]').on('click', function(e) {
                action = $(this).data('url');
            });

            $('#bookingForm').on('submit', function(e) {
                e.preventDefault();
                var modal = $('#bookConfirm');
                modal.modal('show');
            });

            $(document).on('click', '#btnBookConfirm', function(e) {
                var modal = $('#bookConfirm');
                modal.modal('hide');
                $('#bookingForm').attr('action', action);
                document.getElementById('bookingForm').submit();
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make($activeTemplate . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/book_ticket.blade.php ENDPATH**/ ?>