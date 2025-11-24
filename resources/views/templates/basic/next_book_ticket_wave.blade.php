@extends($activeTemplate . $layout)

@section('content')
    @php
        setlocale(LC_TIME, 'fr_FR.UTF-8');
    @endphp
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="bg-light">
        <div class="container sdk">
            <form action="{{ route('ticket.book.wave', $trip->id) }}" method="GET" id="bookingForm" class="row gy-2">
                <div class="row gx-xl-5 gy-4 gy-sm-5 justify-content-between" style="margin-top: 20px; margin-bottom: 20px">

                    <div class="col-lg-7 col-md-8 ">
                        <div class="">

                            <input type="text" name="amount"
                                value="{{ applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs()) * $array[1] }}"
                                hidden>
                            <input type="hidden" name="seats" value="{{ $array[1] }}" />
                            <input type="hidden" name="date_of_journey" value="{{ $array[0] }}" />
                            @for ($i = 0; $i < $array[1]; $i++)
                                <div class="passenger-container bg-white p-4 radius-5 my-4"
                                    style="background: white !important;">
                                    <div class="border-bottom pt-3">Information sur le passager n°{{ $i + 1 }}</div>
                                    <div class="col-12 mt-3">
                                        <label class="form-label" for="companion{{ $i + 1 }}">Selectionner un
                                            compagnon enrégistré</label>
                                        <select id="companion{{ $i + 1 }}" name="companion[]" class="form-select">
                                            <option selected disabled>Selectionner</option>
                                            @foreach ($companions as $companion)
                                                <option value="{{ $companion->id }}">{{ $companion->alias }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="first_name{{ $i + 1 }}">@lang('First name')</label>
                                            <input id="first_name{{ $i + 1 }}" type="text"
                                                name="first_name{{ $i }}" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="last_name{{ $i + 1 }}">@lang('Last name')</label>
                                            <input id="last_name{{ $i + 1 }}" type="text"
                                                name="last_name{{ $i }}" class="form--control" required>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <div class="form-group">
                                            <label class="form-label"
                                                for="mobile{{ $i + 1 }}">@lang('Mobile')</label>
                                            <input id="mobile{{ $i + 1 }}" type="text"
                                                name="mobile{{ $i }}" class="form--control" required>
                                        </div>
                                    </div>
                                </div>
                            @endfor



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
                                            {{ showDateTimeFr($array[0], 'd - m - Y') }}</h6>
                                        <div class="d-flex">
                                            <div class="pe-2">
                                                <div>{{ showDateTime($trip->schedule->start_from, 'H:i') }}</div>
                                                <div>{{ showDateTime($trip->schedule->end_at, 'H:i') }}</div>
                                            </div>
                                            <div class=" pe-2 pt-2">
                                                <img src="{{ asset('assets/images/route.png') }}"
                                                    style="width: 24px; height: 24px" alt="">
                                            </div>
                                            <div class="">
                                                <div>{{ $trip->startFrom->name }}</div>
                                                <div>{{ $trip->endTo->name }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card border-0 mb-2">
                                    <div class="card-body p-3 fs-5">
                                        <div class="d-flex justify-content-between border-bottom pb-2">
                                            <div class="text-capitalize">Un billet</div>
                                            <div>
                                                @if (promotion($trip->compagnie_id))
                                                    <s>{{ applyTransferFee($array[2] + bonusKKs()) }}
                                                        {{ __($general->cur_sym) }}</s>
                                                @endif
                                                {{ amount(applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs())) }}
                                                {{ __($general->cur_sym) }}
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between pt-2">
                                            <div>Total</div>
                                            @php
                                                $total =
                                                    $array[2] * $array[1] - $array[1] * promotion($trip->compagnie_id);
                                            @endphp

                                            <div>
                                                @if (promotion($trip->compagnie_id))
                                                    <s>{{ applyTransferFee($array[2] + bonusKKs()) * $array[1] }}
                                                        {{ __($general->cur_sym) }}</s>
                                                @endif
                                                {{ amount(applyTransferFeeAndPromotion($trip->compagnie_id, $array[2] + bonusKKs()) * $array[1]) }}
                                                {{ __($general->cur_sym) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-12">
                                <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                    class="btn text-white" style="font-weight: bold; background-color: #1dc8ff;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class=""><img src="{{ asset('assets/images/method_payment/wave.png') }}"
                                                width="30" alt=""></div>
                                        <div class="">@lang('Pay now')</div>
                                    </div>


                                </button>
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
    <script>
        (function($) {
            "use strict";

            var companions = {!! json_encode($companions) !!};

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
    <script src="{{ asset('assets/global/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/meta.js') }}"></script>
@endpush
