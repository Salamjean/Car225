@extends('compagnie.layouts.app')

@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-4 col-lg-5 col-md-5 mb-30">

            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Information de la compagnie')</h5>
                    <ul class="list-group">

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang("Nom d'utilisateur :")
                            <span class="font-weight-bold">{{ $personal->username }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                           Nom du personel :
                            <span class="font-weight-bold">{{ $personal->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Service :
                            <span class="font-weight-bold">{{ getRolePersonal($personal->role_as) }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @if ($personal->status == 1)
                                <span class="badge badge-pill bg--success">@lang('Active')</span>
                            @elseif($personal->status == 0)
                                <span class="badge badge-pill bg--danger">@lang('Banned')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
            @if($bank->status == '2' )
                <div class="card b-radius--10 overflow-hidden mt-30 box--shadow1">
                    <div class="card-body">
                        <h5 class="mb-20 text-muted">@lang('Les actions')</h5>
                        <a href="{{ route('compagnie.personal.submitRib', "yes $bank->id") }}"
                           class="btn btn--success btn--shadow btn-block btn-lg">
                            Valider
                        </a>
                        <a href="{{ route('compagnie.personal.submitRib', "no $bank->id") }}"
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
                    <h5 class="card-title pb-2">@lang('Information sur le moyen de paiement du compte bancaire de la compagnie  ') <span
                            class="font-weight-bold">{{ auth()->guard('compagnie')->user()->name }}</span></h5>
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
                                <span class="font-weight-normal badge-danger py-1 px-3 rounded-pill" style="font-size: 12px">pas encore vérifié par l'administrateur</span>
                            @elseif($bank->status == 1)
                                <span class="font-weight-normal badge-success py-1 px-3 rounded-pill" style="font-size: 12px">confirmé</span>
                            @elseif($bank->status == 2)
                                <span class="font-weight-normal badge-success py-1 px-3 rounded-pill" style="font-size: 12px">pas encore confirmé par vous</span>
                            @elseif($bank->status == 3)
                                <span class="font-weight-normal badge-danger py-1 px-3 rounded-pill" style="font-size: 12px">document non conforme.</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pièce jointe du RIB :
                            <span class="font-weight-normal">
                                <a href="{{ asset("assets/rib/$bank->url_support_attachment") }}"
                                   download="rib{{$personal->username}}.pdf">
                                    télécharger le document
                                    <span class=" pl-3 fa fa-file-download"></span>
                                </a>
                            </span>
                        </li>

                    </ul>
                     </div>
            </div>
        </div>
    </div>


@endsection
