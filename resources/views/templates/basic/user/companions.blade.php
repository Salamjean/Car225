@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="padding-top padding-bottom">
        <div class="container">
            <div class="profile__edit__wrapper">
                <div class="">

                    <div class="row justify-content-center">
                        <div class="col-xl-12">
                            <div class=" p-0">
                                <h5 class="title d-flex justify-content-start align-items-center gap-5">
                                    <div>{{ __($pageTitle) }}</div>
                                    <div>
                                        <button class="addBtn">Ajouter un compagnon de voyage</button>
                                    </div>
                                </h5>
                                <div class="row gy-3 p-4">
                                    @foreach ($companions as $companion)
                                        @if ($companion->alias != 'Moi-même')
                                            <div class="col-sm-4 mb-3 mb-sm-0">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ $companion->civility }}.
                                                            {{ $companion->alias }}</h5>
                                                        <p class="card-text mb-2">
                                                            {{ dateFr($companion->birth_date, 'dayMonthYear') }}</p>
                                                        <div class="d-flex justify-content-end gap-5">
                                                            <div class="">
                                                                <a href="#" class="editBtn" data-toggle="modal"
                                                                    data-target="#editModal"
                                                                    data-companion="{{ $companion }}"
                                                                    data-action="{{ route('user.companion.update', $companion->id) }}"
                                                                    data-original-title="@lang('Update')"> Editer</a>

                                                            </div>
                                                            <div class="">
                                                                <a href="#" class=" deleteBtn" data-toggle="modal"
                                                                    data-target="#deleteModal"
                                                                    data-id="{{ $companion->id }}"
                                                                    data-action="{{ route('user.companion.destroy', $companion->id) }}"
                                                                    data-name="{{ $companion->firstname . ' ' . $companion->lastname }}"
                                                                    data-original-title="@lang('Delete')">Supprimer</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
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
                    <h5 class="modal-title"> @lang('Add Companion')</h5>

                </div>
                <form action="{{ route('user.companion.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold">@lang('Civility')</label>
                            <select name="civility" id="civility" class="form-select" required>
                                <option value="M">M</option>
                                <option value="Mme">Mme</option>
                                <option value="Mx">Mx</option>
                            </select>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('First Name')</label>
                            <input name="firstname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Last Name')</label>
                            <input name="lastname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Birth Date')</label>
                            <input type="date" name="birth_date" max="{{ date('Y-m-d') }}" class="form-control"
                                placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Email')</label>
                            <input name="email" class="form-control" placeholder="" />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Mobile')</label>
                            <input name="mobile" class="form-control" placeholder="" />
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Update METHOD MODAL --}}
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Update Companion')</h5>

                </div>
                <form action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold">@lang('Civility')</label>
                            <select name="civility" id="civility" class="form-select" required>
                                <option value="M">M</option>
                                <option value="Mme">Mme</option>
                                <option value="Mx">Mx</option>
                            </select>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('First Name')</label>
                            <input name="firstname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Last Name')</label>
                            <input name="lastname" class="form-control" placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Birth Date')</label>
                            <input type="date" name="birth_date" max="{{ date('Y-m-d') }}" class="form-control"
                                placeholder="" required />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Email')</label>
                            <input name="email" class="form-control" placeholder="" />
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-control-label font-weight-bold"> @lang('Mobile')</label>
                            <input name="mobile" class="form-control" placeholder="" />
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- delete METHOD MODAL --}}
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Companion')</h5>

                </div>
                <form action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>@lang('Are you sure to delete') <span class="font-weight-bold"></span>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">@lang('Delete')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            (function($) {
                "use strict";

                $('.deleteBtn').on('click', function() {
                    var modal = $('#deleteModal');
                    modal.find('form').attr('action', $(this).data('action'));
                    modal.find('.name').text($(this).data('name'));
                    modal.modal('show');
                });

                $('.addBtn').on('click', function() {
                    var modal = $('#addModal');
                    modal.modal('show');
                });

                $('.editBtn').on('click', function() {
                    var modal = $('#editModal');
                    var companion = $(this).data('companion');
                    modal.find('form').attr('action', $(this).data('action'));
                    modal.find('select[name=civility]').val(companion.civility);
                    modal.find('input[name=firstname]').val(companion.firstname);
                    modal.find('input[name=lastname]').val(companion.lastname);
                    modal.find('input[name=birth_date]').val(companion.birth_date);
                    modal.find('input[name=email]').val(companion.email);
                    modal.find('input[name=mobile]').val(companion.mobile);
                    modal.modal('show');
                });

            })(jQuery);
        </script>
    @endpush
@endsection
