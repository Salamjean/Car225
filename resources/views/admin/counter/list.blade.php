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
                                    <th>@lang('City')</th>
                                    <th>Compagnie</th>
                                    <th>@lang('Mobile Number')</th>
                                    <th>@lang('Location')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($counters as $item)
                                    <tr>
                                        <td data-label="@lang('Name')">
                                            {{ __($item->name) }}
                                        </td>
                                        <td data-label="@lang('Company')">
                                            {{ __($item->company->name) }}
                                        </td>
                                        <td data-label="@lang('Mobile Number')">
                                            {{ __($item->mobile) }}
                                        </td>

                                        <td data-label="@lang('Location')">
                                            {{ __($item->location) }}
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
            </div>
        </div>
    </div>



@endsection



