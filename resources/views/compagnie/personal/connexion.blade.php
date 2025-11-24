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
                                <th>@lang('Username')</th>
                                <th>@lang('Adresse IP')</th>
                                <th>@lang('Support')</th>
                                <th>@lang('Navigateur')</th>
                                <th>@lang('Role')</th>
                                <th>@lang('Date connexion')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($logins as $item)
                                <tr>
                                    <td data-label="@lang('Username')">
                                        <span class="font-weight-bold">{{ __(@$item->personal->name   ) }}</span>
                                    </td>
                                    <td data-label="@lang('Name')">
                                        <span class="text-muted">{{ __($item->personal_ip) }}</span>
                                    </td>
                                    <td data-label="@lang('Mobile')">
                                        {{ __(@$item->os) }}
                                    </td>
                                    <td data-label="@lang('Mobile')">
                                        {{ __(@$item->browser) }}
                                    </td>
                                    <td data-label="@lang('Role')">
                                        <span class="font-weight-bold">{{ getRolePersonal($item->personal->role_as) }}</span>
                                    </td>
                                    <td data-label="@lang('Creation date')">
                                        {{ __(showDateTimeFr($item->created_at)) }}
                                        {{ __(showDateTime($item->created_at, 'à H:i')) }}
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


@push('script')

    <script>
        (function ($) {
            "use strict";

            $('.disableBtn').on('click', function () {
                var modal = $('#disableModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function () {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.addBtn').on('click', function () {
                var modal = $('#addModal');
                modal.modal('show');
            });

        })(jQuery);

    </script>

@endpush
