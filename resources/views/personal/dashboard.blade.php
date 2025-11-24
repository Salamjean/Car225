@extends('personal.layouts.app')
@section('panel')

    <div class="row mb-none-30">
        @if(auth()->guard('personal')->user()->role_as == 'transport')
            <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
                <div class="dashboard-w1 bg--white b-radius--10 box-shadow">
                    <div class="icon">
                        <i class="fa fa-money-check text--blue-gray"></i>
                    </div>
                    <div class="details">
                        <div class="numbers">
                            <span class="amount text--blue-gray">{{ $widget['passenger_today'] }} </span>
                        </div>
                        <div class="desciption">
                            <span class="text--small text--blue-gray">Passenger ayant réservé aujourd'hui</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
                <div class="dashboard-w1 bg--white b-radius--10 box-shadow">
                    <div class="icon">
                        <i class="fa fa-money-check text--blue-gray"></i>
                    </div>
                    <div class="details">
                        <div class="numbers">
                            <span class="amount text--blue-gray">{{ $widget['balance'] }}  {{ __($general->cur_text) }}</span>
                        </div>
                        <div class="desciption">
                            <span class="text--small text--blue-gray">Solde</span>
                        </div>
                        <a href="{{route('personal.payment.pay')}}" class="btn btn-sm text--small bg--white text--blue-gray box--shadow3 mt-3">@lang('View All')</a>
                    </div>
                </div>
            </div>
        @endif

        @if(auth()->guard('personal')->user()->role_as == 'transport')
                <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
                    <div class="dashboard-w1 bg--danger b-radius--10 box-shadow ">
                        <div class="icon">
                            <i class="fa fa-credit-card"></i>
                        </div>
                        <div class="details">
                            <div class="numbers">
                                <span class="amount">{{ $widget['passenger_list'] }} </span>
                            </div>
                            <div class="desciption">
                                <span class="text--small text-capitalize">Historique de passagers</span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
                    <div class="dashboard-w1 bg--danger b-radius--10 box-shadow ">
                        <div class="icon">
                            <i class="fa fa-credit-card"></i>
                        </div>
                        <div class="details">
                            <div class="numbers">
                                <span class="amount">{{ $widget['payment_today'] }}  {{ __($general->cur_text) }}</span>
                            </div>
                            <div class="desciption">
                                <span class="text--small text-capitalize">@lang('payment made today')</span>
                            </div>

                            <a href="{{route('personal.payment.today')}}" class="btn btn-sm text--small bg--white text--danger box--shadow3 mt-3">@lang('View All')</a>
                        </div>
                    </div>
                </div>
        @endif


        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--cyan b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-history"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['payment_list'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('List of payments')</span>
                    </div>
                    <a href="{{route('personal.payment.list')}}" class="btn btn-sm text--small bg--white text--cyan box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-none-30 mt-30">
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--success b-radius--10 box-shadow">
                <div class="icon">
                    <i class="la la-tripadvisor text--white"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount text--white">{{ $widget['trips_today_count'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small text--white">Voyages du jour</span>
                    </div>
                    <a href="{{route('personal.passenger.today')}}" class="btn btn-sm text--small bg--white text--success box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--indigo b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-spell-check"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['trips_new_count'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">Nouveaux voyages réservé</span>
                    </div>

                    <a href="{{route('personal.passenger.all')}}" class="btn btn-sm text--small bg--white text--indigo box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--orange b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-list-alt"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['trips_history_count'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Historique de voyages')</span>
                    </div>
                    <a href="{{route('personal.passenger.history')}}" class="btn btn-sm text--small bg--white text--orange box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--danger b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-bell"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['new_notifications'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('new notification')s</span>
                    </div>
                    <a href="{{route('personal.notifications')}}" class="btn btn-sm text--small bg--white text--danger box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-none-30 mt-5">
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Derniers voyages reservés')</h5>
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Reference')</th>
                                <th class="text-left">@lang('First name')</th>
                                <th class="text-left">@lang('Trip')</th>
                                <th class="">@lang('Status') @lang('payment')</th>
                                <th>@lang('Jour de depart')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($places as $item)
                                <tr>
                                    <td data-label="@lang('User')">
                                        <strong>{{ __($item->reference) }}</strong>
                                    </td>
                                    <td data-label="@lang('Trip')" class="text-left">
                                        {{ __($item->fullname) }}
                                        @if($item->user_id)
                                            <div class="text--blue">
                                                @utilisateur
                                            </div>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Trip')" class="text-left">
                                        {{ __($item->trip->title) }}
                                    </td>
                                    <td data-label="@lang('Status')" class="text-left">
                                        @if($item->status == 1)
                                            <span class="badge badge--success"> @lang('Booked')</span>
                                        @elseif($item->status == 0)
                                            <span class="badge badge--warning"> @lang('Pending')</span>
                                        @else
                                            <span class="badge badge--primary"> @lang('Espece')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Jour de depart')">
                                        {{ __(showDateTime($item->date_of_journey, 'd - m - Y')) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ $emptyMessagePlaces }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Last 30 days Payment History')</h5>
                    <div id="revenue-line"></div>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('script')
    <script src="{{asset('assets/admin/js/vendor/apexcharts.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/vendor/chart.js.2.8.0.js')}}"></script>

    <script>
        "use strict"

        var options = {
            chart: {
                height: 430,
                type: "area",
                toolbar: {
                    show: false
                },
                dropShadow: {
                    enabled: true,
                    enabledSeries: [0],
                    top: -2,
                    left: 0,
                    blur: 10,
                    opacity: 0.08
                },
                animations: {
                    enabled: true,
                    easing: 'linear',
                    dynamicAnimation: {
                        speed: 1000
                    }
                },
            },
            colors: ['#00E396', '#0090FF'],
            dataLabels: {
                enabled: false
            },
            series: [
                {
                    name: "Series 1",
                    data: @json($revenues['somme']->flatten())
                }
            ],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: @json($revenues['jour']->flatten())
            },
            grid: {
                padding: {
                    left: 5,
                    right: 5
                },
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
            },
        };
        var chart = new ApexCharts(document.getElementById("revenue-line"), options);
        chart.render();
    </script>

@endpush
