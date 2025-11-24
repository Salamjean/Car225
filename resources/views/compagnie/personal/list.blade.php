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
                                <th>@lang('Name')</th>
                                <th>@lang('Mobile')</th>
                                <th>@lang('Role')</th>
                                <th>@lang('Creation date')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($personals as $item)
                                <tr>
                                    <td data-label="@lang('Username')">
                                        <span class="font-weight-bold">{{ __(@$item->username) }}</span>
                                    </td>
                                    <td data-label="@lang('Name')">
                                        <span class="text-muted">{{ __($item->name) }}</span>
                                    </td>
                                    <td data-label="@lang('Mobile')">
                                        {{ __(@$item->mobile) }}
                                    </td>
                                    <td data-label="@lang('Role')">
                                        <span class="font-weight-bold">{{ getRolePersonal($item->role_as) }}</span>
                                    </td>
                                    <td data-label="@lang('Creation date')">
                                        {{ __(showDateTimeFr($item->created_at)) }}
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <a class="icon-btn ml-1"
                                                href="{{ route('compagnie.personal.detail', $item->id) }}" >
                                            <i class="la la-pen"></i>
                                        </a>

                                        @if ($item->status != 1)
                                            <button type="button"
                                                    class="icon-btn btn--success ml-1 activeBtn"
                                                    data-toggle="modal" data-target="#activeModal"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-original-title="@lang('Active')">
                                                <i class="la la-eye"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="icon-btn btn--danger ml-1 disableBtn"
                                                    data-toggle="modal" data-target="#disableModal"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-original-title="@lang('Disable')">
                                                <i class="la la-eye-slash"></i>
                                            </button>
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

    {{-- Add METHOD MODAL --}}
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> Ajout d'un personnel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('compagnie.personal.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Username')</label>
                            <input type="text" class="form-control" placeholder="Entrez le nom d'utilisateur" name="username" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Name')</label>
                            <input type="text" class="form-control" placeholder="Entrez le nom et prénoms" name="name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Mobile')</label>
                            <input type="text" class="form-control" placeholder="Entrez le numero de téléphone" min="10" max="10" name="mobile" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Email')</label>
                            <input type="email" class="form-control" placeholder="Entrez l'adresse email" name="email">
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Role')</label>
                            <select name="role_as" id="role" class="form-control">
                                <option value="accounting">Comptable</option>
                                <option value="cashier">Casiere</option>
                                <option value="transport">Charger de transport</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Password')</label>
                            <input type="password" class="form-control" placeholder="Entrez le mot de passe" name="password">
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Password confirm')</label>
                            <input type="password" class="form-control" placeholder="Entrez le mot de passe" name="password_confirmation">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- active METHOD MODAL --}}
    <div id="activeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> Personel actif</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('compagnie.personal.status')}}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang('Are you sure to active') <span class="font-weight-bold name"></span> @lang('Personnel')?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Active')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- disable METHOD MODAL --}}
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Desacivayion d\'un personnel')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('compagnie.personal.status')}}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang('Are you sure to disable') <span class="font-weight-bold name"></span> @lang('Personnel')?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--danger">@lang('Disable')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('breadcrumb-plugins')
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</a>
@endpush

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
