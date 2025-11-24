@extends($activeTemplate.$layout)
@section('content')
    @php
        setlocale(LC_TIME, 'fr_FR.UTF-8');
    @endphp
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="bg-light">
        <div class="container sdk">
            <form action="{{ route('ticket.book', $trip->id) }}" method="POST" id="bookingForm" class="row gy-2">
                @csrf
            <div class="row gx-xl-5 gy-4 gy-sm-5 justify-content-between" style="margin-top: 20px; margin-bottom: 20px">

                <div class="col-lg-7 col-md-8 ">
                    <div class="">

                            <input type="text" name="price" hidden>
                            <input type="hidden" name="seats" value="{{ $array[1] }}" />
                            <input type="hidden" name="date_of_journey" value="{{ $array[0] }}" />
                            @for($i = 0; $i < $array[1]; $i++)
                                <div class="bg-white p-4 radius-5 my-4"  style="background: white !important;">
                                    <div class="border-bottom pt-3">Information sur le passager n°{{$i + 1}}</div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label" for="first_name{{$i + 1}}">@lang('First name')</label>
                                            <input id="first_name{{$i + 1}}" type="text" name="first_name{{$i}}" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label" for="last_name{{$i + 1}}">@lang('Last name')</label>
                                            <input id="last_name{{$i + 1}}" type="text" name="last_name{{$i}}" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label" for="mobile{{$i + 1}}">@lang('Mobile')</label>
                                            <input id="mobile{{$i + 1}}" type="text" name="mobile{{$i}}" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">@lang('Select Gender')</label>
                                        <div class="d-flex flex-wrap justify-content-between">
                                            <div class="form-group custom--radio">
                                                <input id="male{{$i + 1}}" type="radio" name="gender{{$i}}" value="1" required>
                                                <label class="form-label" for="male{{$i + 1}}">@lang('Male')</label>
                                            </div>
                                            <div class="form-group custom--radio">
                                                <input id="female{{$i + 1}}" type="radio" name="gender{{$i}}" value="2">
                                                <label class="form-label" for="female{{$i + 1}}">@lang('Female')</label>
                                            </div>
                                            <div class="form-group custom--radio">
                                                <input id="other{{$i + 1}}" type="radio" name="gender{{$i}}" value="3">
                                                <label class="form-label" for="other{{$i + 1}}">@lang('Other')</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor



                    </div>
                </div>
                <div class="col-lg-1"> </div>
                <div class="col-lg-4" >
                    <div class="card--payment">
                        <div class="">
                            <div style="font-size: 22px; color: #0a0e26">Votre commande</div>
                            <div class="border radius-5 bg-white mb-2">
                                <div class="card-body">
                                    <h6 class="card-title text-capitalize ">{{  showDateTimeFr($array[0], 'd - m - Y') }}</h6>
                                    <div class="d-flex">
                                        <div class="pe-2">
                                            <div>{{ showDateTime($trip->schedule->start_from, 'H:i') }}</div>
                                            <div>{{ showDateTime($trip->schedule->end_at, 'H:i') }}</div>
                                        </div>
                                        <div class=" pe-2 pt-2">
                                            <img src="{{ asset('assets/images/route.png') }}" style="width: 24px; height: 24px" alt="">
                                        </div>
                                        <div class="">
                                            <div>{{ $trip->startFrom->name }}</div>
                                            <div>{{ $trip->endTo->name }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between border-bottom p-2">
                                <div class="text-capitalize">1 passager</div>
                                <div>{{ number_format($array[2], 0, ',', ' ') }} {{ __($general->cur_sym) }}</div>
                            </div>
                            <div class="d-flex justify-content-between p-2">
                                <div>Total</div>
                                @php
                                    $total = $array[2] * $array[1];
                                @endphp
                                <div>{{ number_format($total, 0, ',', ' ') }}  {{ __($general->cur_sym) }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="book-bus-btn" >@lang('Pay now')</button>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
    @php $notify[] = ['success', 'Billet(s) reservé(s) avec succès.'];  @endphp
@endsection

@push('script')
    <script src="{{asset('assets/global/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/meta.js') }}"></script>

    <script>

        (function($) {
            "use strict";

            //booking form submit
            $('#bookingForm').on('submit', function(e) {
                e.preventDefault();
                var dateCick = $('input[name="date_of_journey"]').val();
                var nbplace = $('input[name="seats"]').val();
                verify(dateCick, nbplace)

            });

            // check price, booked seat etc
            function verify(date, nbplace) {

                var dataa = {
                    "trip_id": '{{ $trip->id }}',
                    "date_of_journey": date,
                    "seats": nbplace,
                }
                $.ajax({
                    type: "get",
                    url: "{{ route('ticket.verify') }}",
                    data: dataa,
                    success:  function  (response)  {

                        if (response.status === 'error')
                        {
                            history.back();
                        }
                        if (response.status === 'success')
                        {
                            iziToast.show({
                                title: 'Veuillez effectuer le paiment ',
                                color : 'green',
                            });
                            var _tr = Math.floor(Math.random() * 100000000).toString()
                                CinetPay.setConfig({
                                    apikey: '521006956621e4e7a6a3d16.70681548',
                                    site_id: '181104',
                                    notify_url: '{{ route('ticket.notify') }}',
                                    mode: 'PRODUCTION'
                                });
                                CinetPay.getCheckout({
                                    transaction_id: _tr,
                                    amount: 100,
                                    currency: 'XOF',
                                    channels: 'ALL',
                                    description: 'Test de paiement',
                                });
                                CinetPay.waitResponse(function(data) {
                                    if (data.status == "REFUSED") {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Paiement',
                                            text: 'Paiement non effectuer',
                                        })
                                    } else if (data.status == "ACCEPTED") {
                                        completed(data, date, nbplace, _tr);
                                   }
                                });
                                CinetPay.onError(function(data) {
                                    console.log(data);
                                });
                        }
                    }
                });
            }

            function completed(datas, date, nbplace, _tr) {

                var first_name = []
                var i = 0
                for ( i = 0; i < {{ $array[1] }}; i++) {
                    first_name.push($(`input[name='first_name${i}']`).val())
                }
                var last_name = []
                for ( i = 0; i < {{ $array[1] }}; i++) {
                    last_name.push($(`input[name='last_name${i}']`).val())
                }

                var gender = []
                for ( i = 0; i < {{ $array[1] }}; i++) {
                    gender.push($(`input[name='gender${i}']`).val())
                }

                var mobile = []
                for ( i = 0; i < {{ $array[1] }}; i++) {
                    mobile.push($(`input[name='mobile${i}']`).val())
                }

                var data = {
                    "date_of_journey": date,
                    "seats": nbplace,
                    "data" : datas,
                    "first_name" : first_name,
                    "last_name" : last_name,
                    "mobile" : mobile,
                    "gender" : gender,
                    "_tr" : _tr,
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('ticket.book', $trip->id ) }}",
                    data: data,
                    success: function(response) {

                        if (response.status === 'error')
                        {
                            history.back();
                        }
                        if (response.status === 'success')
                        {

                            alert("Votre paiement a été effectué")
                            //redirect()->route('user.home')->withNotify($notify);
                            window.location.replace("{{ route('user.home') }}");

                            Swal.fire({
                                icon: 'success',
                                title: 'Paiement',
                                text: response.message,
                            })

                        }

                    }
                });
            }


        })(jQuery);

    </script>
2    <script src="https://cdn.cinetpay.com/seamless/main.js"></script>
@endpush
