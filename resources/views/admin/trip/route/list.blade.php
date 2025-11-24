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
                                    <th>@lang('Name')</th>
                                    <th>@lang('Starting Point')</th>
                                    <th>@lang('Ending Point')</th>
                                    <th>@lang('Distance')</th>
                                    <th>@lang('Time')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($routes as $item)
                                <tr>
                                    <td>
                                        {{ $item->company->name }}
                                    </td>
                                    <td data-label="@lang('Name')">
                                        {{ __($item->name) }}
                                    </td>
                                    <td data-label="@lang('Starting Point')">
                                        {{ __($item->startFrom->name) }}
                                    </td>
                                    <td data-label="@lang('Ending Point')">
                                        {{ __($item->endTo->name) }}
                                    </td>
                                    <td data-label="@lang('Distance')">
                                        {{ __($item->distance) }}
                                    </td>
                                    <td data-label="@lang('Time')">
                                        {{ __($item->time) }}
                                    </td>
                                    <td data-label="@lang('Status')">
                                        @if($item->status == 1)
                                        <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                        @else
                                        <span class="text--small badge font-weight-normal badge--warning">@lang('Disabled')</span>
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
                    {{ paginateLinks($routes) }}
                </div>
            </div>
        </div>
    </div>


@endsection


