@extends('admin.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-12 col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">@lang('Information') </h5>

                    <form action="{{ route('compagnie.passenger.store') }}" method="POST">
                        @csrf
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Trip')</label>
                                    <select name="trip" class="select2-basic checkinfo"  required>
                                        <option value="">@lang('Select an option')</option>
                                        @foreach ($trips as $item)
                                            <option value="{{ $item }}">{{ __($item->title) }} - ( {{ __(showDateTime($item->schedule->start_from, 'H:i')) }} à {{ __(showDateTime($item->schedule->end_at, 'H:i')) }} ) </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> Nombre de Tickets</label>
                                    <div class="input-group mb-3">
                                        <input type="number" min="1" name="seats" class="form-control" placeholder="@lang('NB')" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Journey Date')</label>
                                    <div class="input-group mb-3">
                                        <input type="date" name="date_of_journey" class="form-control" placeholder="@lang('Journey Date')" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Journey hour')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="hour" id="hour" placeholder="" disabled/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">@lang('Starting Point')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="depart" id="depart" class="form-control" placeholder="" disabled />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">@lang('Dropping Point')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="arrive" id="arrive" class="form-control" placeholder="" disabled />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">@lang('Price ticket')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="prix" id="prix" class="form-control" placeholder="" disabled />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> Nom du passager</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="first_name" class="form-control" placeholder="Nom du passager" required />
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="trip_id" id="trip_id" />

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> Prénom du passager</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="last_name" class="form-control" placeholder="Prénom du passager" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> Numéro de téléphone </label>
                                    <div class="input-group mb-3">
                                        <input type="text" minlength="10" maxlength="10" name="mobile" class="form-control" placeholder="Numero de telephone" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Person_sos')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="person_sos" class="form-control" placeholder="@lang('Person_sos')" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Mobile_person_sos')</label>
                                    <div class="input-group mb-3">
                                        <input type="text" minlength="10" maxlength="10" name="mobile_person_sos" class="form-control" placeholder="@lang('Mobile_person_sos')" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-control-label font-weight-bold mb-3">@lang('Select Gender')</label>
                                <div class="d-flex flex-wrap" style="gap: 12px">
                                    <div class="form-group custom--radio">
                                        <input id="male" type="radio" name="gender" value="1">
                                        <label class="form-label" for="male">@lang('Male')</label>
                                    </div>
                                    <div class="form-group custom--radio">
                                        <input id="female" type="radio" name="gender" value="2">
                                        <label class="form-label" for="female">@lang('Female')</label>
                                    </div>
                                    <div class="form-group custom--radio">
                                        <input id="other" type="radio" name="gender" value="3">
                                        <label class="form-label" for="other">@lang('Other')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 pt-3 d-flex flex-column justify-content-end align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckIndeterminate" required>
                                    <label class="form-check-label" for="flexCheckIndeterminate">
                                        Veuillez confirmer le mode paiement (Espèce)
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 py-3 d-flex flex-column justify-content-center align-items-center">
                                <span class="" id="message"></span>
                                <span class="" style="font-size: 12px" id="nbSeats"></span>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn--primary btn-block btn-lg submit-button">@lang('Save')
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script>

        (function($) {
            "use strict";

            var tripId = 0;
            var tId = document.getElementById('trip_id');

            var message = document.getElementById('message');
            var nbSeat = document.getElementById('nbSeats');

            var hour = document.getElementById('hour');
            var depart = document.getElementById('depart');
            var arrive = document.getElementById('arrive');
            var prix = document.getElementById('prix');

            $('.checkinfo').on('change', function() {
                var info = JSON.parse($('select[name="trip"]').val())
                tripId = info.id
                tId.value = info.id
                hour.value = info.schedule.end_at.slice(0, 5)
                depart.value = info.start_from.name
                arrive.value = info.end_to.name
                prix.value = info.fleet_type.price.price
                message.innerHTML = ''
                nbSeat.innerHTML = ''
            })


            $(document).on('change', 'input[name="date_of_journey"]', 'input[name="seats"]', function(e) {
                var dateCick = $('input[name="date_of_journey"]').val();
                var nbplace = $('input[name="seats"]').val();
                verifyDateNbPlaceDispo(dateCick, nbplace)
            });

            // check price, booked seat etc
            function verifyDateNbPlaceDispo(date, nbplace) {

                var data = {
                    "trip_id": tripId,
                    "date": date,
                    "nbplace": nbplace,
                }
                $.ajax({
                    type: "get",
                    url: "{{ route('ticket.verify-date-nb-place-dispo') }}",
                    data: data,
                    success: function(response) {

                        if (response.status === 'error')
                        {

                            message.classList.contains('text--success')
                                ? message.classList.replace('text--success', 'text--danger')
                                : message.classList.contains('text--warning')
                                    ? message.classList.replace('text--warning', 'text--danger')
                                    : message.classList.add('text--danger')

                            message.innerHTML = response.message
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}.`
                        }
                        if (response.status === 'warning')
                        {

                            message.classList.contains('text--success')
                                ? message.classList.replace('text--success', 'text--warning')
                                : message.classList.contains('text--danger')
                                    ? message.classList.replace('text--danger', 'text--warning')
                                    : message.classList.add('text--warning')

                            message.innerHTML = response.message
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}.`
                        }
                        if (response.status === 'success')
                        {

                            message.classList.contains('text--danger')
                                ? message.classList.replace('text--danger', 'text--success')
                                : message.classList.contains('text--warning')
                                    ? message.classList.replace('text--warning', 'text--success')
                                    : message.classList.add('text--success')

                            message.innerHTML = ''
                            nbSeat.innerHTML = `Nombre de place disponible : ${response.nb}`
                        }
                    }
                });
            }

            //booking form submit
            $('#bookingForm').on('submit', function(e) {
                e.preventDefault();
                var modal = $('#bookConfirm');
                modal.modal('show');
            });

            //confirmation modal
            $(document).on('click', '#btnBookConfirm', function(e) {
                var modal = $('#bookConfirm');
                modal.modal('hide');
                document.getElementById("bookingForm").submit();
            });

        })(jQuery);

    </script>

@endpush
