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
                                    <th>@lang('Nick Name')</th>
                                    <th>@lang('Reg. No.')</th>
                                    <th>@lang('Engine No.')</th>
                                    <th>@lang('Chasis No.')</th>
                                    <th>@lang('Model No.')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($vehicles as $item)
                                <tr>

                                    <td >
                                        {{ $item->company->name }}
                                    </td>
                                    <td data-label="@lang('Nick Name')">
                                        {{ __($item->nick_name) }}
                                    </td>
                                    <td data-label="@lang('Reg. No.')">
                                        {{ __($item->register_no) }}
                                    </td>
                                    <td data-label="@lang('Engine No.')">
                                        {{ __($item->engine_no) }}
                                    </td>
                                    <td data-label="@lang('Chasis No.')">
                                        {{ __($item->chasis_no) }}
                                    </td>
                                    <td data-label="@lang('Model No.')">
                                        {{ __($item->model_no) }}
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
                    {{ paginateLinks($vehicles) }}
                </div>
            </div>
        </div>
    </div>


@endsection

@push('breadcrumb-plugins')
    <form action="{{route('admin.fleet.vehicles.search') }}" method="GET" class="form-inline float-sm-right bg--white mb-2 ml-0 ml-xl-2 ml-lg-0">
        <div class="input-group has_append  ">
            <input type="text" name="search" class="form-control" placeholder="@lang('Reg. No.')" value="{{ $search ?? '' }}">
            <div class="input-group-append">
                <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('.disableBtn').on('click', function () {
            var modal = $('#disableModal');
            modal.find('input[name=id]').val($(this).data('id'));
            modal.find('.nick_name').text($(this).data('nick_name') + "(" + $(this).data('register_no') + ")");
            modal.modal('show');
        });

        $('.activeBtn').on('click', function () {
            var modal = $('#activeModal');
            modal.find('input[name=id]').val($(this).data('id'));
            modal.find('.nick_name').text($(this).data('nick_name') + "(" + $(this).data('register_no') + ")");
            modal.modal('show');
        });
        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.editBtn').on('click', function () {
            var modal = $('#editModal');
            modal.find('form').attr('action' ,$(this).data('action'));
            var vehicle = $(this).data('vehicle');
            modal.find('input[name=nick_name]').val(vehicle.nick_name);
            modal.find('select[name=fleet_type]').val(vehicle.fleet_type_id);
            modal.find('input[name=register_no]').val(vehicle.register_no);
            modal.find('input[name=engine_no]').val(vehicle.engine_no);
            modal.find('input[name=chasis_no]').val(vehicle.chasis_no);
            modal.find('input[name=model_no]').val(vehicle.model_no);
            modal.modal('show');
        });

    })(jQuery);

</script>
@endpush
