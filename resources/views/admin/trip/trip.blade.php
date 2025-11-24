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
                                    <th>@lang('Title')</th>
                                    <th>@lang('Day Off')</th>
                                    <th>@lang('Status')</th>
                                 </tr>
                            </thead>
                            <tbody>
                            @forelse($trips as $item)
                                <tr>
                                    <td data-label="@lang('Title')">
                                        {{ __($item->title) }}
                                    </td>


                                    <td data-label="@lang('Day Off')">
                                        @if($item->day_off)
                                            @foreach ($item->day_off as $day)
                                                {{ __(showDayOff($day)) }} @if(!$loop->last) , @endif
                                            @endforeach
                                        @else
                                            @lang('No Off Day')
                                        @endif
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
                    {{ paginateLinks($trips) }}
                </div>
            </div>
        </div>
    </div>



@endsection

