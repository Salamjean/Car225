@extends($activeTemplate.'layouts.master')
@section('content')
<!-- booking history Starts Here -->
<section class="dashboard-section padding-top padding-bottom">
    <div class="container">
        <div class="dashboard-wrapper">
            <div class="row pb-60 gy-4 justify-content-center">
                <div class="col-lg-4 col-md-4 col-sm-10">
                    <div class="dashboard-widget">
                        <div class="dashboard-widget__content">
                            <p>@lang('Total Booked Ticket')</p>
                            <h3 class="title">{{ $widget['booked'] }}</h3>
                        </div>
                        <div class="dashboard-widget__icon">
                            <i class="las la-ticket-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-10">
                    <div class="dashboard-widget">
                        <div class="dashboard-widget__content">
                            <p>@lang('Points')</p>
                            <h3 class="title">{{ $widget['point'] }}</h3>
                        </div>
                        <div class="dashboard-widget__icon">
                            <i class="las la-wallet"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-10">
                    <div class="dashboard-widget">
                        <div class="dashboard-widget__content">
                            <p>@lang('Total Points')</p>
                            <h3 class="title">{{ $widget['total_point'] }}</h3>
                        </div>
                        <div class="dashboard-widget__icon">
                            <i class="las la-wallet"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="booking-table-wrapper">
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>Date de paiement</th>
                            <th>@lang('PNR Number')</th>
                            <th>@lang('Starting Point')</th>
                            <th>@lang('Dropping Point')</th>
                            <th>@lang('Journey Date')</th>
                            <th>@lang('Boarding Time')</th>
                            <th>@lang('Pickup Time')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Fare')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($qrP['item'] as $item)
                        <tr>
                            <td class="ticket-no" data-label="date">{{ showDateTime($item->created_at, 'd - m - Y') }}</td>
                            <td class="ticket-no" data-label="@lang('PNR Number')">{{ __($item->reference) }}</td>
                            <td class="pickup" data-label="Starting Point">{{ __($item->pickup->name) . ' '  }} </td>
                            <td class="drop" data-label="Dropping Point">{{ __($item->drop->name) . '' }} </td>
                            <td class="date" data-label="Journey Date">{{ __(showDateTime($item->date_of_journey , 'd - m - Y')) }}</td>
                            <td class="seats" data-label="Boarding Time">{{ __(showDateTime($item->trip->schedule->start_from, 'H:i')) }}</td>
                            <td class="time" data-label="Pickup Time">{{ __(showDateTime($item->trip->schedule->end_at, 'H:i')) }}</td>
                            <td data-label="@lang('Status')">
                                @if($item->status == '1')
                                    <span class="badge badge--success"> @lang('Booked')</span>
                                @endif
                            </td>
                            <td class="fare" data-label="Fare">{{ __(showAmount($item->sub_total)) }} {{ __($general->cur_text) }}</td>
                            <td class="action" data-label="Action">
                                <div class="action-button-wrapper">
                                    @if ($item->date_of_journey >= \Carbon\Carbon::today()->format('Y-m-d') && $item->status == 1)
                                    <a href="{{ route('user.ticket.print', $item->id) }}" target="_blank" class="print"><i class="las la-print"></i></a>
                                    @else
                                    <a href="javascript::void(0)" class="checkinfo" data-info="{{ $item }}" data-bs-toggle="modal" data-bs-target="#infoModal"><i class="las la-info-circle"></i></a>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center" colspan="100%">{{ $emptyMessage }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($passengers->hasPages())
            {{ paginateLinks($passengers) }}
            @endif
        </div>
    </div>
</section>
<!-- booking history end Here -->

<div class="modal fade" id="infoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"> @lang('Ticket Booking History')</h5>
                <button type="button" class="w-auto btn--close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn--danger w-auto btn--sm px-3" data-bs-dismiss="modal"></i>
                    @lang('Close')
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('style')
<style>
    .modal-body p:not(:last-child){
        border-bottom: 1px dashed #ebebeb;
        padding:5px 0;
    }
</style>
@endpush

@push('script')
<script>
    "use strict"

    $('.checkinfo').on('click', function() {
        var info = $(this).data('info');
        var modal = $('#infoModal');
        var html = '';
        html += `
                    <p class="d-flex flex-wrap justify-content-between pt-0"><strong>@lang('Journey Date')</strong>  <span>${info.date_of_journey}</span></p>
                    <p class="d-flex flex-wrap justify-content-between"><strong>@lang('PNR Number')</strong>  <span>${info.reference}</span></p>
                    <p class="d-flex flex-wrap justify-content-between"><strong>@lang('Route')</strong>  <span>${info.trip.start_from.name} @lang('to') ${info.trip.end_to.name}</span></p>
                    <p class="d-flex flex-wrap justify-content-between"><strong>@lang('Fare')</strong>  <span>${parseInt(info.sub_total).toFixed(2)} {{ __($general->cur_text) }}</span></p>
                    <p class="d-flex flex-wrap justify-content-between"><strong>@lang('Status')</strong>  <span>${ info.status == 1 ? '<span class="badge badge--success">@lang('Successful')</span>' : info.status == 2 ? '<span class="badge badge--warning">@lang('Pending')</span>' : '<span class="badge badge--danger">@lang('Rejected')</span>'}</span></p>
                `;
        var link = '';
        var ref = info.reference
        link += `
            <a href="{{ route('user.pursuePayment','') }}/${ref}" class="btn btn--success w-auto btn--sm px-3" >
                        Poursuivre le paiement
                    </a>
        `
        modal.find('.modal-body').html(html);
        modal.find('.modal-footer-1').html(link);
    })
</script>
@endpush
