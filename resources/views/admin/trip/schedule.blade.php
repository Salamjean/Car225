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
                                    <th>Compagnie</th>
                                    <th>@lang('Start From')</th>
                                    <th>@lang('End At')</th>
                                    <th>@lang('Duration')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schedules as $item)
                                    @php
                                        $start = Carbon\Carbon::parse($item->start_from);
                                        $end = Carbon\Carbon::parse($item->end_at);
                                        $diff = $start->diff($end);
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $item->company->name }}
                                        </td>
                                        <td data-label="@lang('Start From')">
                                            {{ showDateTime($item->start_from, 'h:i a') }}
                                        </td>
                                        <td data-label="@lang('End At')">
                                            {{ showDateTime($item->end_at, 'h:i a') }}
                                        </td>
                                        <td data-label="@lang('Duration')">
                                            {{ __($diff->format('%h hours %i minutes')) }}
                                        </td>
                                        <td data-label="@lang('Status')">
                                            @if ($item->status == 1)
                                                <span
                                                    class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                            @else
                                                <span
                                                    class="text--small badge font-weight-normal badge--warning">@lang('Disabled')</span>
                                            @endif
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
                <div class="card-footer py-4">
                    {{ paginateLinks($schedules) }}
                </div>
            </div>
        </div>
    </div>
@endsection
