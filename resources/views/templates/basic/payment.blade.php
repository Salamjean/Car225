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
    <form id="paie" action="{{route('ticket.book.paie')}}" method="post">
        @csrf
        @method('POST')
        <input type="hidden" name="seats" value="{{$data['seats']}}" />
        <input type="hidden" name="amount" value="{{$data['amount']}}" />
        <input type="hidden" name="id" value="{{$response['_id']}}" />
        <input type="hidden" name="trip_id" value="{{$data['trip_id']}}" />
        <input type="hidden" name="date_of_journey" value="{{$data['date_of_journey']}}" />
        @foreach($data['first_name'] as $key => $first_name)
            <input type="hidden" name="first_name[]" value="{{$first_name}}" />
            <input type="hidden" name="last_name[]" value="{{$data['last_name'][$key]}}" />
            <input type="hidden" name="mobile[]" value="{{$data['mobile'][$key]}}" />
        @endforeach
    </form>
    <div class="qr-code">
        {!! QrCode::size(200)->generate($response['_url']) !!}
        <p class="message">Scannez le code QR avec l'application Wave.</p>
        <div class="">
            <button type="button" id="verification">Verification de l'etat du paiement</button>
        </div>
    </div>


</div>
<div class="footer">
    By KKS-Technologies | Car225 <span class="heart">&#10084;</span>
</div>

    <script src="{{ asset('assets/global/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{asset('assets/global/js/sweetalert.min.js') }}"></script>

    <script>
        (function($) {
            "use strict";

            $('#verification').click(function() {
                $.ajax({
                    url: '{{ route('ticket.book.wave.verify', ':code') }}'.replace(':code',
                        '{{$response['_id']}}'),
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
