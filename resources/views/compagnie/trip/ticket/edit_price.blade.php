@extends('compagnie.layouts.app')

@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-12 col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <form method="POST" action="{{ route('compagnie.trip.ticket.price.update', $ticketPrice->id) }}"
                                class="update-form">
                                @csrf
                                @method('PUT')
                                <label for="point-{{ $ticketPrice->iteration }}">{{ $ticketPrice->route->name }}</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="btn--light input-group-text">{{ $general->cur_sym }}</span>
                                    </div>
                                    <input type="text" name="price" value=" {{ $ticketPrice->price }}"
                                        id="point-{{ $ticketPrice->iteration }}"
                                        class="form-control prices-auto numeric-validation" placeholder="@lang('Enter a price')"
                                        required />
                                    <div class="input-group-append">
                                        <button type="submit"
                                            class="btn--primary input-group-text update-price">@lang('Update')</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('breadcrumb-plugins')
    <a href="{{ route('compagnie.trip.ticket.price') }}" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i
            class="la la-fw la-backward"></i>@lang('Go Back')</a>
@endpush

@push('script')
    <script>
        'use strict';
        (function($) {


        })(jQuery)
    </script>
@endpush
