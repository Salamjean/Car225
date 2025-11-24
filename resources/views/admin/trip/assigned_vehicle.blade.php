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
                                    <th>@lang('Trip')</th>
                                    <th>@lang('Vehicle\'s Nick Name')</th>
                                    <th>@lang('Reg. No.')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($assignedVehicles as $item)
                                <tr>

                                    <td data-label="@lang('Trip')">
                                        {{ __($item->trip->title) }}
                                    </td>

                                    <td data-label="@lang('Vehicle\'s Nick Name')">
                                        {{ __($item->vehicle->nick_name) }}
                                    </td>
                                    <td data-label="@lang('Reg. No.')">
                                        {{ __($item->vehicle->register_no) }}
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
                    {{ paginateLinks($assignedVehicles) }}
                </div>
            </div>
        </div>
    </div>


@endsection
