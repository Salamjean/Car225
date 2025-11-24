<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Car225</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1dc8ff;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .qr-code {
            text-align: center;
            background-color: #ffffff;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .qr-code img {
            width: 200px;
            height: auto;
        }
        .message {
            margin-top: 20px;
            font-size: 18px;
            color: #333333;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #1dc8ff;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #1DC7FF8A
        }

        .footer {
            position: absolute;
            bottom: 10px;
            color: #ffffff;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        .heart {
            margin-left: 5px;
            font-size: 16px;
            color: #FF0000;
        }
        .logo {
            width: 150px;
            height: auto;
        }

        .header {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="header">
    <img class="logo" src="https://pay.wave.com/static/payez-avec-wave-stacked.svg" alt="Logo de Wave Côte d'Ivoire">
</div>
<div class="container">
    <form id="paie" action="<?php echo e(route('ticket.book.paie')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>
        <input type="hidden" name="seats" value="<?php echo e($data['seats']); ?>" />
        <input type="hidden" name="amount" value="<?php echo e($data['amount']); ?>" />
        <input type="hidden" name="id" value="<?php echo e($response['_id']); ?>" />
        <input type="hidden" name="trip_id" value="<?php echo e($data['trip_id']); ?>" />
        <input type="hidden" name="date_of_journey" value="<?php echo e($data['date_of_journey']); ?>" />
        <?php $__currentLoopData = $data['first_name']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $first_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="first_name[]" value="<?php echo e($first_name); ?>" />
            <input type="hidden" name="last_name[]" value="<?php echo e($data['last_name'][$key]); ?>" />
            <input type="hidden" name="mobile[]" value="<?php echo e($data['mobile'][$key]); ?>" />
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </form>
    <div class="qr-code">
        <?php echo QrCode::size(200)->generate($response['_url']); ?>

        <p class="message">Scannez le code QR avec l'application Wave.</p>
        <div class="">
            <button type="button" id="verification">Verification de l'etat du paiement</button>
        </div>
    </div>


</div>
<div class="footer">
    By KKS-Technologies | Car225 <span class="heart">&#10084;</span>
</div>

    <script src="<?php echo e(asset('assets/global/js/jquery-3.6.0.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/global/js/sweetalert.min.js')); ?>"></script>

    <script>
        (function($) {
            "use strict";

            $('#verification').click(function() {
                $.ajax({
                    url: '<?php echo e(route('ticket.book.wave.verify', ':code')); ?>'.replace(':code',
                        '<?php echo e($response['_id']); ?>'),
                    type: 'GET',
                    success: function(response) {
                        if(response === 'complete'){
                            $("#paie").submit();
                        }else if(response === 'open'){
                            Swal.fire({
                                title: 'Paiement en attente de confirmation!',
                                text: 'Veuillez scanner le QRCode dans votre Application Wave',
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            })
                        }else if(response === 'expired'){
                            Swal.fire({
                                title: 'Page expirée!',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            })
                        }else{
                            Swal.fire({
                                title: 'Veuillez réessayer plus tard!',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            })
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });

        })(jQuery);
    </script>

</body>
</html>
<?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/templates/basic/payment.blade.php ENDPATH**/ ?>