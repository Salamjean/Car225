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
                                    <th>@lang('Réf')</th>
                                    <th>@lang('Titre')</th>
                                    <th>Montant par compagnie</th>
                                    <th>Montant par prestation</th>
                                    <th>Total</th>
                                    <th>@lang('Compagnies')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($promotions as $item)
                                    <tr>
                                        <td data-label="@lang('Ref')">
                                            {{ __($item->reference) }}
                                        </td>
                                        <td data-label="@lang('Titre')">
                                            {{ __($item->name) }}
                                        </td>

                                        <td data-label="Montant par compagnie">
                                            {{ amount($item->amount) }} {{ __($general->cur_text) }}
                                        </td>
                                        <td data-label="Montant par prestation">
                                            {{ amount($item->amount_user_by_trip) }} {{ __($general->cur_text) }}
                                        </td>

                                        <td data-label="Montant par prestation">
                                            {{ amount($item->amount * count(json_decode($item->compagnie_id))) }}
                                            {{ __($general->cur_text) }}
                                        </td>
                                        <td data-label="@lang('Compagnies')">

                                            @foreach (json_decode($item->compagnie_id) as $value)
                                                <span class="text--small badge font-weight-normal badge--primary">
                                                    {{ App\Models\Compagnie::find($value)->name }}
                                                </span>
                                            @endforeach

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
                                        <td data-label="@lang('Action')">
                                            <a href="{{ route('admin.marketing.promotion.show', $item->id) }}"
                                                class="icon-btn" data-toggle="tooltip" title=""
                                                data-original-title="@lang('Details')">
                                                <i class="las la-desktop text--shadow"></i>
                                            </a>
                                            {{-- @if ($item->status != '2')
                                                <button type="button" class="icon-btn ml-1 editBtn" data-toggle="modal"
                                                    data-target="#editModal" data-promotion="{{ $item }}"
                                                    data-action="{{ route('admin.marketing.promotion.update', $item->id) }}"
                                                    data-original-title="@lang('Update')">
                                                    <i class="la la-pen"></i>
                                                </button>
                                            @endif --}}

                                            @if ($item->status == '1')
                                                <button type="button" class="icon-btn btn--success ml-1 activeBtn"
                                                    data-toggle="modal" data-target="#activeModal"
                                                    data-id="{{ $item->id }}" data-name="{{ $item->reference }}"
                                                    data-original-title="@lang('Active')">
                                                    <i class="la la-eye"></i>
                                                </button>
                                            @elseif ($item->status == '0')
                                                <button type="button" class="icon-btn btn--danger ml-1 disableBtn"
                                                    data-toggle="modal" data-target="#disableModal"
                                                    data-id="{{ $item->id }}" data-name="{{ $item->reference }}"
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
                    <h5 class="modal-title"> @lang('Créer une promotion')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.promotion.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Titre')</label>
                            <input type="text" class="form-control" placeholder="@lang('Titre')" name="name"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Description')</label>
                            <textarea type="text" class="form-control" name="description"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par compagnie</label>
                            <input type="number" min="1000" class="form-control" placeholder="Montant par compagnie"
                                name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control" placeholder="Montant par compagnie"
                                name="amount_user_by_trip" required>
                        </div>


                        <div class="form-group">
                            <label class="form-control-label font-weight-bold" for="compagnie_id">@lang('Compagnie(s) Concerné(es)')</label>
                            <select class="select2-basic" name="compagnies[]" id="compagnie_id" multiple="multiple"
                                required>
                                @foreach ($compagnies as $item)
                                    <option value="{{ $item->id }}">
                                        {{ __($item->name) }}</option>
                                @endforeach
                            </select>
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

    {{-- Update METHOD MODAL --}}
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Modifier Promotion')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Titre')</label>
                            <input type="text" class="form-control" placeholder="@lang('Titre')" name="name"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Description')</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par compagnie</label>
                            <input type="number" min="1000" class="form-control"
                                placeholder="Montant par compagnie" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control"
                                placeholder="Montant par compagnie" name="amount_user_by_trip" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"
                                for="compagnies_id">@lang('Compagnie(s) Concerné(es)')</label>
                            <select class="select2-basic" name="compagniess[]" id="compagnies_id" multiple="multiple"
                                required>
                                @foreach ($compagnies as $item)
                                    <option value="{{ $item->id }}" data-name="{{ $item->name }}">
                                        {{ __($item->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Update')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- disabled METHOD MODAL --}}
    <div id="activeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Desactiver Promotion')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.promotion.active.disable') }}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang('Etes-vous sure de désactiver') <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--danger">@lang('Désactiver')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- active METHOD MODAL --}}
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Activer Promotion')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.promotion.active.disable') }}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang("Etes-vous sure d'activer la promotion ") <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--success">@lang('Activer')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i
            class="fa fa-fw fa-plus"></i>@lang('Add New')</a>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            $('.disableBtn').on('click', function() {
                var modal = $('#disableModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function() {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var modal = $('#editModal');
                var promotion = $(this).data('promotion');
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('input[name=name]').val(promotion.name);
                modal.find('input[name=reference]').val(promotion.reference);
                modal.find('input[name=amount]').val(promotion.amount);
                modal.find('input[name=amount_user_by_trip]').val(promotion.amount_user_by_trip);
                modal.find('select[name="compagniess[]"]').val(JSON.parse(promotion.compagnie_id)).trwigger(
                    'change');
                modal.find('textarea[name=description]').val(promotion.description);
                modal.modal('show');
            });

        })(jQuery);
    </script>
@endpush
