@extends($activeTemplate . $layout)

@section('content')
    @push('style')
        <style>
            .title-trip {
                max-width: 400px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                overflow-wrap: break-word;
            }

            @media screen and (max-width: 500px) {
                .title-trip {
                    max-width: 25 0px;
                }
        </style>
        }
    @endpush
    @php
        $counters = App\Models\City::get();
    @endphp
    <div class="ticket-search-bar bg_img padding-top"
        style="background: url({{ getImage('assets/templates/basic/images/inner.jpg') }}) center;">
        <div class="container-xl">
            <div class="bus-search-header">
                <form action="{{ route('search') }}" class="ticket-form ticket-form-two row g-3 justify-content-center">
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-location-arrow"></i>
                            <select name="pickup" class="form--control select2">
                                <option value="">@lang('Pickup Point')</option>
                                @foreach ($counters as $counter)
                                    <option value="{{ $counter->name }}" @if (request()->pickup == $counter->name) selected @endif>
                                        {{ __($counter->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-map-marker"></i>
                            <select name="destination" class="form--control select2">
                                <option value="">@lang('Dropping Point')</option>
                                @foreach ($counters as $counter)
                                    <option value="{{ $counter->name }}" @if (request()->destination == $counter->name) selected @endif>
                                        {{ __($counter->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="form--group">
                            <i class="las la-calendar-check"></i>
                            <input type="text" name="date_of_journey" class="form--control datepicker"
                                placeholder="@lang('Date of Journey')" autocomplete="off" value="{{ request()->date_of_journey }}">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form--group">
                            <button>@lang('Find Tickets')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Ticket Search Starts -->


    <!-- Ticket Section Starts Here -->
    <section class="ticket-section padding-bottom section-bg">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-3">
                    <form action="{{ route('search') }}" id="filterForm">
                        <div class="ticket-filter">
                            <div class="filter-header filter-item">
                                <h4 class="title mb-0">@lang('Filter')</h4>
                                <button type="reset" class="reset-button h-auto">@lang('Reset All')</button>
                            </div>

                            @if ($compagnies)
                                <div class="filter-item">
                                    <h5 class="title">@lang('Compagnies')</h5>
                                    <ul class="bus-type">
                                        @foreach ($compagnies as $compagnie)
                                            <li class="custom--checkbox">
                                                <input name="compagnie[]" class="search" value="{{ $compagnie->id }}"
                                                    id="{{ $compagnie->name }}" type="checkbox"
                                                    @if (request()->compagnie) @foreach (request()->compagnie as $item)
                                                    @if ($item == $compagnie->id)
                                                        checked @endif
                                                    @endforeach
                                        @endif >
                                        <label for="{{ $compagnie->name }}"><span><i
                                                    class="las la-bus"></i>{{ __($compagnie->name) }}</span></label>
                                        </li>
                            @endforeach
                            </ul>
                        </div>
                        @endif

                        @if ($routes)
                            <div class="filter-item">
                                <h5 class="title">@lang('Routes')</h5>
                                <ul class="bus-type">
                                    @foreach ($routes as $route)
                                        <li class="custom--checkbox">
                                            <input name="routes[]" class="search" value="{{ $route->name }}"
                                                id="route.{{ $route->name }}" type="checkbox"
                                                @if (request()->routes) @foreach (request()->routes as $item)
                                    @if ($item == $route->name)
                                    checked @endif
                                                @endforeach
                                    @endif >
                                    <label for="route.{{ $route->name }}"><span><span><i class="las la-road"></i>
                                                {{ __($route->name) }} </span></label>
                                    </li>
                        @endforeach
                        </ul>
                </div>
                @endif

                @if ($schedules)
                    <div class="filter-item">
                        <h5 class="title">@lang('Schedules')</h5>
                        <ul class="bus-type">
                            @foreach ($schedules as $schedule)
                                <li class="custom--checkbox">
                                    <input name="schedules[]" class="search" value="{{ $schedule->id }}"
                                        id="schedule.{{ $schedule->id }}" type="checkbox"
                                        @if (request()->schedules) @foreach (request()->schedules as $item)
                                    @if ($item == $schedule->id)
                                    checked @endif
                                        @endforeach
                            @endif>
                            <label for="schedule.{{ $schedule->id }}"><span><span><i class="las la-clock"></i>
                                        {{ showDateTime($schedule->start_from, 'H:i') . ' - ' . showDateTime($schedule->end_at, 'H:i') }}
                                    </span></label>
                            </li>
                @endforeach
                </ul>
            </div>
            @endif
        </div>
        </form>
        </div>
        <div class="col-lg-9">
            <div class="ticket-wrapper">
                @forelse ($trips as $trip)
                    @php
                        $start = Carbon\Carbon::parse($trip->schedule->start_from);
                        $end = Carbon\Carbon::parse($trip->schedule->end_at);
                        $diff = $start->diff($end);
                        $ticket = App\Models\TicketPrice::where('vehicle_id', $trip->vehicle->id)
                            ->where('vehicle_route_id', $trip->route->id)
                            ->first();
                    @endphp


                    <div class="ticket-item mb-2">
                        <div class="ticket-item-inner">
                            <h5 class="bus-name">
                                <img src="{{ getImage('assets/compagnie/images/logo/' . $trip->compagnie->logo) }}"
                                    width="50" alt="">

                                <span class="ms-2 title-trip">
                                    {{ __($trip->title) }}
                                </span>

                            </h5>
                            <span class="bus-info">@lang('type de disposition - ') {{ __($trip->vehicle->seat_layout) }}</span>
                            <span class="ratting"><i class="las la-bus"></i>{{ __($trip->vehicle->nick_name) }}</span>
                            <span class="text--primary" style="font-size: small">
                                <i class="las la-swatchbook pr-4"></i>
                                Nombre de place disponible :
                                @php

                                    if (request()->date_of_journey) {
                                        $datee = Carbon\Carbon::createFromFormat(
                                            'd/m/Y',
                                            request()->date_of_journey,
                                        )->format('Y-m-d');
                                    } else {
                                        $datee = date('Y-m-d');
                                    }

                                    if (
                                        $pl = App\Models\BookedPlace::where('trip_id', $trip->id)
                                            ->where('date_of_journey', $datee)
                                            ->first()
                                    ) {
                                        echo $pl->nb_remaining;
                                    } else {
                                        echo $trip->reserved_seat;
                                    }

                                @endphp
                            </span>
                        </div>
                        <div class="ticket-item-inner travel-time">
                            <div class="bus-time">
                                <p class="time">{{ showDateTime($trip->schedule->start_from, 'H:i') }}</p>
                                <p class="place">{{ __($trip->startFrom->name) }}</p>
                            </div>
                            <div class=" bus-time">
                                <i class="las la-arrow-right"></i>
                                <p>{{ $diff->format('%H:%I') }}</p>
                            </div>
                            <div class=" bus-time">
                                <p class="time">{{ __(showDateTime($trip->schedule->end_at, 'H:i')) }}</p>
                                <p class="place">{{ __($trip->endTo->name) }}</p>
                            </div>
                        </div>
                        <div class="ticket-item-inner book-ticket">

                            @if (promotion($trip->compagnie_id))
                                <p class="mb-0" style="font-size: 14px;">
                                    <s>{{ applyTransferFee($ticket->price + bonusKKs()) }}
                                        {{ __($general->cur_sym) }}</s>
                                </p>
                            @endif
                            <p class="rent mb-0">
                                {{ applyTransferFeeAndPromotion($trip->compagnie_id, $ticket->price + bonusKKs()) }}
                                {{ __($general->cur_sym) }}</p>
                            @if ($trip->day_off)
                                <div class="seats-left mt-2 mb-3 fs--14px">
                                    @lang('Off Days'):
                                    <div class="d-inline-flex flex-wrap" style="gap:5px">
                                        @foreach ($trip->day_off as $item)
                                            <span class="badge badge--primary">{{ __(showDayOff($item)) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="seats-left mt-2 mb-3 fs--14px">
                                    <span style="font-size: small;">@lang('Every day available')</span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-end">
                                <a class="btn btn--base"
                                    href="{{ route('ticket.seats', [$trip->id, slug($trip->title)]) }}">@lang('Select Seat')</a>
                            </div>
                        </div>
                        @if ($trip->vehicle->facilities)
                            <div class="ticket-item-footer">
                                <div class="d-flex content-justify-center">
                                    <span>
                                        <strong>@lang('Facilities - ')</strong>
                                        @foreach ($trip->fleetType->facilities as $item)
                                            <span class="facilities">{{ __($item) }}</span>
                                        @endforeach
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="ticket-item">
                        <h5>{{ __($emptyMessage) }}</h5>
                    </div>
                @endforelse
                @if ($trips->hasPages())
                    {{ paginateLinks($trips) }}
                @endif
            </div>
        </div>
        </div>
        </div>
    </section>

@endsection
@push('script')
    <script>
        (function($) {
            "use strict";
            $('.search').on('change', function() {
                $('#filterForm').submit();
            });

            $('.reset-button').on('click', function() {
                $('.search').attr('checked', false);
                $('#filterForm').submit();
            })
        })(jQuery)
    </script>
@endpush
