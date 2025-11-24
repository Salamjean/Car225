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
                                    <th>@lang('Route')</th>
                                    <th>@lang('Price')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($prices as $item)
                                <tr>
                                    <td>
                                        {{ $item->company->name }}
                                    </td>
                                    <td data-label="@lang('Route')">
                                        {{ __($item->route->name) }}
                                    </td>
                                    <td data-label="@lang('Price')">
                                        <span class="font-weight-bold text-muted">{{ __(showAmount($item->price)) }} {{ __($general->cur_text) }}</span>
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
                    {{ paginateLinks($prices) }}
                </div>
            </div>
        </div>
    </div>


@endsection

