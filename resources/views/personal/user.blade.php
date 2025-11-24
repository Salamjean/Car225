@extends('compagnie.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('PNR Number')</th>
                                    <th>@lang('Starting Point')</th>
                                    <th>@lang('Dropping Point')</th>
                                    <th>@lang('Journey Date')</th>
                                    <th>@lang('Pickup Time')</th>
                                    <th>@lang('Booked Seats')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Fare')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($booked as $item)
                                    <tr>
                                        <td class="ticket-no" data-label="@lang('PNR Number')">{{ __($item->pnr_number) }}</td>
                                        <td class="pickup" data-label="Starting Point">{{ __($item->pickup->name) }}</td>
                                        <td class="drop" data-label="Dropping Point">{{ __($item->drop->name) }}</td>
                                        <td class="date" data-label="Journey Date">
                                            {{ __(showDateTime($item->date_of_journey, 'd M, Y')) }}</td>
                                        <td class="time" data-label="Pickup Time">
                                            {{ __(showDateTime($item->trip->schedule->start_from, 'H:i a')) }}</td>
                                        <td class="seats" data-label="Booked Seats">{{ $item->seats }}</td>
                                        <td data-label="@lang('Status')">
                                            @if ($item->status == 1)
                                                <span class="badge badge--success"> @lang('Booked')</span>
                                            @elseif($item->status == 2)
                                                <span class="badge badge--warning"> @lang('Pending')</span>
                                            @else
                                                <span class="badge badge--danger"> @lang('Rejected')</span>
                                            @endif
                                        </td>
                                        <td class="fare" data-label="Fare">{{ $item->sub_total }}
                                            {{ __($general->cur_text) }}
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
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
