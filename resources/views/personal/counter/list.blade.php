@extends('personal.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    
                                    <th>@lang('Name')</th>
                                    <th>@lang('Stations')</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse($counters as $item)
                                    <tr>

                                        <td data-label="@lang('Name')">
                                            {{ __($item->name) }}
                                        </td>

                                        <td data-label="@lang('Stations')">

                                            @forelse($item->stations as $station)
                                                <span data-toggle="modal" data-target="#showStationModal{{ $station->id }}"
                                                    class="text--small badge font-weight-normal {{ $station->status == 'enabled' ? 'badge--success' : 'badge--danger' }} "
                                                    style="cursor: pointer;"
                                                >
                                                    {{ $station->station_name }}
                                                </span>
                                                {{-- Show Station METHOD MODAL --}}
                                                <div id="showStationModal{{ $station->id }}" class="modal fade" style="text-align: left;"
                                                    tabindex="-1" role="dialog">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"> @lang('Detail')</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>

                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            @lang('Station name')</label>
                                                                        <input type="text" class="form-control"
                                                                            name="station_name"
                                                                            value="{{ $station->station_name }}" disabled>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            @lang('Location')</label>
                                                                        <textarea name="location" class="form-control" placeholder="@lang('Enter Location')" disabled>{{ $station->location }}</textarea>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="form-control-label font-weight-bold">
                                                                            @lang('Mobile')</label>
                                                                        <input type="text" class="form-control"
                                                                            placeholder="@lang('Enter Counter Contact Number')" name="mobile" value="{{ $station->mobile }}" disabled>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">

                                                                    <button type="button" class="btn btn--dark"
                                                                        data-dismiss="modal">@lang('Close')</button>

                                                                </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                vide...
                                            @endforelse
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

