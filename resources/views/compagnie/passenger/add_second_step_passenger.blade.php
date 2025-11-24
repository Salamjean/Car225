@extends('compagnie.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-12 col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">

                    <form action="{{ route('compagnie.passenger.store') }}" method="POST">
                        @csrf


                        <input type="hidden" name="trip_id" id="trip_id" value="{{ $attrs['trip_id'] }}" />
                        <input type="hidden" name="seats" id="seats" value="{{ $attrs['seats'] }}" />
                        <input type="hidden" name="date_of_journey" id="date_of_journey" value="{{ $attrs['date_of_journey'] }}" />

                        @for($i = 0; $i < $attrs['seats']; $i++)
                            <h5 class="card-title border-bottom pb-2">
                                @lang('Information sur le') passager  n° {{ $i + 1 }}
                            </h5>
                            <div class="row">



                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label font-weight-bold"> Nom du passager</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="first_name{{ $i }}" class="form-control" placeholder="Nom du passager" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label font-weight-bold"> Prénom du passager</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="last_name{{ $i }}" class="form-control" placeholder="Prénom du passager" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label font-weight-bold"> Numéro de téléphone </label>
                                        <div class="input-group mb-3">
                                            <input type="text" minlength="10" maxlength="10" name="mobile{{ $i }}" class="form-control" placeholder="Numero de telephone" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-control-label font-weight-bold mb-3">@lang('Select Gender')</label>
                                    <div class="d-flex flex-wrap" style="gap: 12px">
                                        <div class="form-group custom--radio">
                                            <input id="male{{ $i }}" type="radio" name="gender{{ $i }}" value="1">
                                            <label class="form-label" for="male{{ $i }}">@lang('Male')</label>
                                        </div>
                                        <div class="form-group custom--radio">
                                            <input id="female{{ $i }}" type="radio" name="gender{{ $i }}" value="2">
                                            <label class="form-label" for="female{{ $i }}">@lang('Female')</label>
                                        </div>
                                        <div class="form-group custom--radio">
                                            <input id="other{{ $i }}" type="radio" name="gender{{ $i }}" value="3">
                                            <label class="form-label" for="other{{ $i }}">@lang('Other')</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 py-3 d-flex flex-column justify-content-center align-items-center">
                                    <span class="" id="message"></span>
                                    <span class="" style="font-size: 12px" id="nbSeats"></span>
                                </div>
                            </div>
                        @endfor
                        <div class="row mt-4">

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
