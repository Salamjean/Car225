@extends('admin.layouts.app')

@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-4 col-lg-5 col-md-5 mb-30">

            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Information de la compagnie')</h5>
                    <ul class="list-group">

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang("Nom d'utilisateur :")
                            <span class="font-weight-bold">{{ $company->username }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                           Nom de la compagnie :
                            <span class="font-weight-bold">{{ $company->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Numéro de téléphone :
                            <span class="font-weight-bold">{{ $company->mobile }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @if ($company->status == 1)
                                <span class="badge badge-pill bg--success">@lang('Active')</span>
                            @elseif($company->status == 0)
                                <span class="badge badge-pill bg--danger">@lang('Banned')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
            @if($bank->status == '0')
                <div class="card b-radius--10 overflow-hidden mt-30 box--shadow1">
                    <div class="card-body">
                        <h5 class="mb-20 text-muted">@lang('Les actions')</h5>
                        <a href="{{ route('admin.compagnie.rib.submit', "yes $bank->id") }}"
                           class="btn btn--success btn--shadow btn-block btn-lg">
                            Valider
                        </a>
                        <a href="{{ route('admin.compagnie.rib.submit', "no $bank->id") }}"
                           class="btn btn--danger btn--shadow btn-block btn-lg">
                            Annuler
                        </a>

                    </div>
                </div>
            @endif
        </div>

        <div class="col-xl-8 col-lg-7 col-md-7 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title pb-2">@lang('Information sur le moyen de paiement du compte bancaire de la compagnie ') <span
                            class="font-weight-bold">{{ $company->name }}</span></h5>
                    <ul class="list-group">

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Nom de la banque :
                            <span class="font-weight-bold">{{ $bank->name_bank }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            IBAN :
                            <span class="font-weight-bold">{{ $bank->iban }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Code BIC :
                            <span class="font-weight-bold">{{ $bank->bic }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Status :
                            @if($bank->status == 0)
                                <span class="font-weight-normal badge-danger py-1 px-3 rounded-pill" style="font-size: 12px">pas encore vérifié</span>
                            @elseif($bank->status == 1)
                                <span class="font-weight-normal badge-success py-1 px-3 rounded-pill" style="font-size: 12px">confirmé</span>
                            @elseif($bank->status == 3)
                                <span class="font-weight-normal badge-danger py-1 px-3 rounded-pill" style="font-size: 12px">document non conforme.</span>
                            @elseif($bank->status == 2 || $bank->status == 4)
                                <span class="font-weight-normal badge-danger py-1 px-3 rounded-pill" style="font-size: 12px">Problème en interne.</span>
                            @endif
                        </li>
                        @if($bank->status == 1 || $bank->status == 0)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Pièce jointe du RIB :
                                <span class="font-weight-normal">
                                    <a href="{{ asset("assets/rib/$bank->url_support_attachment") }}"
                                       download="rib{{$company->username}}.pdf">
                                        télécharger le document
                                        <span class=" pl-3 fa fa-file-download"></span>
                                    </a>
                                </span>
                            </li>
                        @endif
                    </ul>
                     </div>
            </div>
        </div>
    </div>



    {{-- Add Sub Balance MODAL --}}
    <div id="addSubModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add / Subtract Balance')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.companies.add.sub.balance', $company->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                       data-toggle="toggle" data-on="@lang('Add Balance')" data-off="@lang('Subtract Balance')"
                                       name="act" checked>
                            </div>


                            <div class="form-group col-md-12">
                                <label>@lang('Amount')<span class="text-danger">*</span></label>
                                <div class="input-group has_append">
                                    <input type="text" name="amount" class="form-control"
                                           placeholder="@lang('Please provide positive amount')">
                                    <div class="input-group-append">
                                        <div class="input-group-text">{{ __($general->cur_sym) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--success">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
