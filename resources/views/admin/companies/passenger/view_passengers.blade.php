@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('id')</th>
                                <th class="text-left">@lang('First name') & @lang('Last name')</th>
                                <th>Nb de passagers</th>
                                <th>Status de paiement</th>
                                <th>@lang('Action')s</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($passengers as $item)
                                <tr>
                                    <td data-label="@lang('id')">
                                        {{ $item->id }}
                                    </td>
                                    <td data-label="@lang('Title')" class="text-left">
                                        {{ $item->fullname }}
                                        @if($item->user_id)
                                            <div class="text--blue block">@user</div>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Departure day')">
                                        {{ $item->ticket_count }}
                                    </td>
                                    <td data-label="@lang('Status')">
                                        @if($item->status == 1)
                                            <span class="badge badge--success"> @lang('Booked')</span>
                                        @elseif($item->status == 0)
                                            <span class="badge badge--warning"> @lang('Pending')</span>
                                        @else
                                            <span class="badge badge--primary"> @lang('Espece')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <a href="{{ route('admin.compagnie.passenger.info', $item->id) }}" class="icon-btn" data-toggle="tooltip" title="" data-original-title="@lang('Details')">
                                            Voir details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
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
@push('breadcrumb-plugins')
    <a href="{{ route('compagnie.passenger.view.pdf', $array[0] . ' '. $array[1]) }}" class="btn btn--primary">PDF</a>
@endpush
