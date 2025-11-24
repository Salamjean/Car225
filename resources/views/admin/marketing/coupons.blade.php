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
                                    <th>@lang('Code promo')</th>
                                    <th>@lang('Nombre total')</th>
                                    <th>@lang('Nombre utilisé')</th>
                                    <th>@lang('Date début')</th>
                                    <th>@lang('Date clôture')</th>
                                    <th>@lang('Temps')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($coupons as $item)
                                @php
                                    $start   = Carbon\Carbon::parse($item->start_from);
                                    $end    = Carbon\Carbon::parse($item->end_at);
                                    $diff   = $start->diff($end);
                                @endphp
                                <tr>
                                    <td data-label="@lang('Ref')">
                                        {{ __($item->reference) }}
                                    </td>
                                    <td data-label="@lang('Titre')">
                                        {{ __($item->titre) }}
                                    </td>
                                    <td data-label="@lang('Code promo')">
                                        {{ __($item->code) }}
                                    </td>
                                    <td data-label="@lang('Nombre total')">
                                        {{ $item->nb }}
                                    </td>
                                    <td data-label="@lang('Nombre utilisé')">
                                        {{ $item->nb_used }}
                                    </td>
                                    <td data-label="@lang('Date début')">
                                        {{ dateFr($item->start_from, 'dayMonthYear') }}
                                    </td>
                                    <td data-label="@lang('Date clôture')">
                                        {{ dateFr($item->end_at, 'dayMonthYear') }}
                                    </td>
                                    <td data-label="@lang('Duration')">
                                        {{ __($diff->format('%m Mois %d Jours')) }}
                                    </td>
                                    <td data-label="@lang('Status')">
                                        @if($item->status == 1)
                                        <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                        @else
                                        <span class="text--small badge font-weight-normal badge--warning">@lang('Disabled')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <button type="button" class="icon-btn ml-1 editBtn"
                                                data-toggle="modal" data-target="#editModal"
                                                data-coupon="{{ $item }}"
                                                data-action="{{ route('admin.marketing.coupon.update', $item->id) }}"
                                                data-original-title="@lang('Update')">
                                            <i class="la la-pen"></i>
                                        </button>

                                        @if ($item->status != 0)
                                            <button type="button"
                                            class="icon-btn btn--success ml-1 activeBtn"
                                            data-toggle="modal" data-target="#activeModal"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->reference }}"
                                            data-original-title="@lang('Active')">
                                            <i class="la la-eye"></i>
                                        </button>
                                        @else
                                            <button type="button"
                                                class="icon-btn btn--danger ml-1 disableBtn"
                                                data-toggle="modal" data-target="#disableModal"
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->reference }}"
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
                    <h5 class="modal-title"> @lang('Créer une coupon')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.coupon.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Titre')</label>
                            <input type="text" class="form-control" placeholder="@lang('Titre')" name="titre" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang("Nombre d'utilisation")</label>
                            <input type="number" min="1" class="form-control" placeholder="@lang("Nombre d'utilisation")" name="number" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control" placeholder="Montant par prestation" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Date début')</label>
                            <input type="date" class="form-control" min="{{ \Carbon\Carbon::now()->toDateString() }}" placeholder="@lang('date début')" name="date_begin" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Date fin')</label>
                            <input type="date" class="form-control" min="{{ \Carbon\Carbon::now()->addDay()->toDateString() }}" placeholder="@lang('date clôture')" name="date_end" required>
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
                    <h5 class="modal-title"> @lang('Modifier coupon')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Titre')</label>
                            <input type="text" class="form-control" placeholder="@lang('Titre')" name="titre" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang("Nombre d'utilisation")</label>
                            <input type="number" min="1" class="form-control" placeholder="@lang("Nombre d'utilisation")" name="number" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> Montant par prestation</label>
                            <input type="number" min="100" class="form-control" placeholder="Montant par prestation" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Date début')</label>
                            <input type="date" class="form-control" placeholder="@lang('date début')" name="date_begin" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold"> @lang('Date fin')</label>
                            <input type="date" class="form-control" min="{{ \Carbon\Carbon::now()->addDay()->toDateString() }}" placeholder="@lang('date clôture')" name="date_end" required>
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
                    <h5 class="modal-title"> @lang('Desactiver coupon')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.coupon.active.disable')}}" method="POST">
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
                    <h5 class="modal-title">@lang('Activer coupon')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.marketing.coupon.active.disable')}}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang("Etes-vous sure d'activer la coupon ") <span class="font-weight-bold name"></span> ?</p>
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
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i class="fa fa-fw fa-plus"></i>@lang('Créer un code promo')</a>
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

            $('.editBtn').on('click', function () {
                var modal = $('#editModal');
                var coupon = $(this).data('coupon');
                modal.find('form').attr('action' ,$(this).data('action'));
                modal.find('input[name=titre]').val(coupon.titre);
                modal.find('input[name=code]').val(coupon.code);
                modal.find('input[name=number]').val(coupon.nb);
                modal.find('input[name=amount]').val(coupon.amount);
                modal.find('input[name=date_begin]').val(coupon.start_from);
                modal.find('input[name=date_end]').val(coupon.end_at);
                modal.modal('show');
            });

        })(jQuery);

    </script>

@endpush
