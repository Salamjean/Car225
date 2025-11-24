@extends('compagnie.layouts.app')

@section('panel')

    <div class="row mb-none-30">
        <div class="col-xl-3 col-lg-4 mb-30">

            <div class="card b-radius--5 overflow-hidden">
                <div class="card-body p-0">
                    <div class="d-flex p-3 bg--primary align-items-center">
                        <div class="avatar avatar--lg">
                            <img src="{{ getImage(imagePath()['logo']['compagnie']['path'].'/'. $compagnie->logo,imagePath()['logo']['compagnie']['size'],)}}" alt="@lang('Image')">
                        </div>
                        <div class="pl-3">
                            <h4 class="text--white">{{__($compagnie->name)}}</h4>
                        </div>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Name')
                            <span class="font-weight-bold">{{__($compagnie->name)}}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Username')
                            <span  class="font-weight-bold">{{__($compagnie->username)}}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Email')
                            <span  class="font-weight-bold">{{$compagnie->email}}</span>
                        </li>

                    </ul>
                </div>
            </div>
            {{-- <div class="card b-radius--5 overflow-hidden mt-3">
                <div class="card-body p-0">
                    <div class="d-flex p-3 bg--primary align-items-center">Informations sur le moyen de paiement par mobile moyen</div>
                </div>
                @if($compagnie->payment_mobile)
                    <div class="p-3">
                        <div><span class="font-weight-bold">NOM DE L'OPERATEUR :</span> {{ $compagnie->payment_method }} </div>
                        <div>
                            <span class="font-weight-bold">NUMERO :</span>
                            {{ $compagnie->payment_mobile }}
                        </div>
                        @if($compagnie->payment_status == 0)
                            <div class="d-flex justify-content-between">
                                <div class="text-danger">En attente...</div>
                                <button class="btn bg-white text--black btn--sm" style="text-decoration: underline" id="btnConfirmMobile">Code de confirmation</button>
                            </div>

                        @endif
                            <div class="d-flex justify-content-between">
                                <button class="btn bg-white text--black btn--sm" style="text-decoration: underline" id="btnUpdatePayment">Changer de numéro</button>
                            </div>
                    </div>
                @else
                    <div>
                        <div class="text-danger text-center pt-2">Vide</div>
                        <div class="font-weight-normal text-center p-0" style="font-style: italic;">Veuillez Renseigner</div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn bg-white text--black btn--sm" style="text-decoration: underline;" id="btnPayment">
                                Cliquez pour ajouter
                            </button>
                        </div>
                    </div>
                @endif
            </div> --}}
            <div class="card b-radius--5 overflow-hidden mt-3">
                <div class="card-body p-0">
                    <div class="d-flex p-3 bg--primary align-items-center">Informations sur le compte bancaire</div>
                </div>
                @if($bank)
                    <div class="p-3">
                        <div><span class="font-weight-bold">NOM :</span> {{ $bank->name_bank }}</div>
                        <div><span class="font-weight-bold">IBAN :</span> {{ $bank->iban }} </div>
                        <div><span class="font-weight-bold">CODE BIC :</span> {{ $bank->bic }} </div>
                        <div>
                            <span class="font-weight-bold">RIB :</span>
                            @if($bank->status == 0)
                                <span class="text-danger">En verification...</span>
                            @elseif($bank->status == 1)
                                <span class="text-success pl-2">
                                     <a href="{{ asset("assets/rib/$bank->url_support_attachment") }}" download="rib{{$compagnie->username}}.png">
                                          télécharger le document
                                         <span class=" pl-1 fa fa-file-download"></span>
                                     </a>
                                </span>
                            @elseif($bank->status == 3)
                                <span class="text-danger">Domcument invalide. Réessayez</span>
                            @endif
                        </div>
                        @if($bank->status == 0 || $bank->status == 3)
                            <div class="d-flex justify-content-between">
                                <button class="btn bg-white text--black btn--sm" style="text-decoration: underline" id="btnUpdateVisa">Modifier</button>
                            </div>
                        @endif
                    </div>
                @else
                    <div>
                        <div class="text-danger text-center pt-2">Vide</div>
                        <div class="font-weight-normal text-center p-0" style="font-style: italic;">Veuillez Renseigner</div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn bg-white text--black btn--sm" style="text-decoration: underline;" id="btnBank">
                                Cliquez pour ajouter
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-xl-9 col-lg-8 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-50 border-bottom pb-2">@lang('Profile Information')</h5>

                    <form action="{{ route('compagnie.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-4">

                                <div class="form-group">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview" style="height:200px; background-image: url({{ getImage(imagePath()['cover']['compagnie']['path'].'/'.auth()->guard('compagnie')->user()->image,imagePath()['cover']['compagnie']['size']) }})">
                                                    <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" name="image" id="profilePicUpload1" accept=".png, .jpg, .jpeg">
                                                <label for="profilePicUpload1" class="bg--success">@lang('Upload Image')</label>
                                                <small class="mt-2 text-facebook">@lang('Supported files'): <b>@lang('jpeg'), @lang('jpg').</b> @lang('Image will be resized into') 400x200px</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview" style="background-image: url({{ getImage(imagePath()['logo']['compagnie']['path'].'/'.auth()->guard('compagnie')->user()->logo,imagePath()['logo']['compagnie']['size']) }})">
                                                    <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" name="logo" id="profilePicUpload2" accept=".png, .jpg, .jpeg">
                                                <label for="profilePicUpload2" class="bg--success">@lang('Upload Image')</label>
                                                <small class="mt-2 text-facebook">@lang('Supported files'): <b>@lang('jpeg'), @lang('jpg').</b> @lang('Image will be resized into') 150x150px </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Email')</label>
                                    <input class="form-control" type="email" name="mail" value="{{ auth()->guard('compagnie')->user()->email }}" disabled>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Username')</label>
                                    <input class="form-control" type="text" name="username" value="{{ auth()->guard('compagnie')->user()->username }}" disabled>
                                </div>
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Name')</label>
                                    <input class="form-control" type="text" name="name" value="{{ auth()->guard('compagnie')->user()->name }}" >
                                </div>
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Address')</label>
                                    <input class="form-control" type="text" name="adresse" value="{{ auth()->guard('compagnie')->user()->address }}" >
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Mobile')</label>
                                    <input class="form-control" type="text" name="mobile" value="{{ auth()->guard('compagnie')->user()->mobile }}" >
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">Demande de confirmation pour le RIB par la compagnie </label>
                                    <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success" data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')" name="comfirm_payment_personal" @if(auth()->guard('compagnie')->user()->comfirm_payment_personal == 1) checked @endif>
                                </div>
                            </div>


                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn--primary btn-block btn-lg">@lang('Save Changes')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('breadcrumb-plugins')
    <a href="{{route('compagnie.password')}}" class="btn btn-sm btn--primary box--shadow1 text--small" ><i class="fa fa-key"></i>@lang('Password Setting')</a>
@endpush


@push('script')
    <script src="{{asset('assets/global/js/sweetalert.min.js') }}"></script>

    <script>

        (function($) {
            "use strict";

            //mobile money
            $('#btnPayment').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '45em',
                    title: 'Ajout du numéro de paiement',
                    showConfirmButton : false,
                    html:
                        '<form action="{{ route('compagnie.profile.payment_mobile.update') }}" method="POST" />' +
                        '@csrf' +
                        '<div class="">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="payment_method">Opérateur</label> '+
                        '</div> ' +
                        '<div>' +
                        '<select id="payment_method" name="payment_method" class="form--control w-75" >' +
                        '<option value="FLOOZ">MOOV</option>' +
                        '<option value="OM">ORANGE</option>' +
                        '<option value="MOMO">MTN</option>' +
                        '<option value="WAVECI">WAVECI</option>' +
                        '</select>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="payment_mobile">Numéro de téléphone</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="payment_mobile" type="text" name="payment_mobile" class="form--control w-75" placeholder="Entrez votre numéro pour les transactions" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="w-75 d-flex justify-content-center m-auto pt-4">' +
                        '<button type="submit" class="btn btn--primary w-75 btn-block btn-lg">Ajouter</button>' +
                        '</div>' +
                        '</form>'
                })

            });

            $('#btnUpdatePayment').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '45em',
                    title: 'Ajout du numéro de paiement',
                    showConfirmButton : false,
                    html:
                        '<form action="{{ route('compagnie.profile.payment_mobile.update') }}" method="POST" />' +
                        '@csrf' +
                        '@method('PUT')' +
                        '<div class="">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="payment_method">Opérateur</label> '+
                        '</div> ' +
                        '<div>' +
                        '<select id="payment_method" name="payment_method" class="form--control w-75" >' +
                        '<option value="FLOOZ">MOOV</option>' +
                        '<option value="OM">ORANGE</option>' +
                        '<option value="MOMO">MTN</option>' +
                        '<option value="WAVECI">WAVECI</option>' +
                        '</select>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="payment_mobile">Numéro de téléphone</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="payment_mobile" type="text" name="payment_mobile" class="form--control w-75" placeholder="Entrez votre numéro pour les transactions" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="w-75 d-flex justify-content-center m-auto pt-4">' +
                        '<button type="submit" class="btn btn--primary w-75 btn-block btn-lg">Ajouter</button>' +
                        '</div>' +
                        '</form>'
                })

            });

            $('#btnConfirmMobile').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '45em',
                    showConfirmButton : false,
                    title: 'Confirmation du numéro de transaction',
                    html:
                        '<form action="{{ route('compagnie.profile.payment_mobile.confirm') }}" method="POST" />' +
                        '@csrf' +
                        '<div class="">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="code_confirm">Code de confirmation</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="code_confirm" type="text" name="code_confirm" class="form--control w-75" placeholder="Entrez le code de confirmation" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="w-75 d-flex justify-content-center m-auto pt-4">' +
                        '<button type="submit" class="btn btn--primary w-75 btn-block btn-lg">Confirmer</button>' +
                        '</div>' +
                        '</form>'

                })

            });

            //Bank
            $('#btnBank').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '45em',
                    showConfirmButton : false,
                    title: 'Ajout de virement bancaire',
                    html:
                        '<form action="{{ route('compagnie.profile.rib.store') }}" method="POST" enctype="multipart/form-data" />' +
                        '@csrf' +
                        '<div class="">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="name_bank">Nom de la banque</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="name_bank" type="text" name="name_bank" class="form--control w-75" placeholder="Entrez le nom de la banque" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="iban">IBAN du compte</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="iban" type="text" name="iban" class="form--control w-75" min="28" max="28" placeholder="Entrez votre IBAN" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="bic">Code BIC</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="bic" type="text" name="bic" class="form--control w-75" placeholder="Entrez votre code BIC" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="url_support_attachment">Pièce jointe du RIB</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="url_support_attachment" type="file" name="url_support_attachment"  accept=".pdf" class="form--control w-75" required>' +
                        '</div> ' +
                        '</div> ' +
                        '<div class="w-75 d-flex justify-content-center m-auto pt-4">' +
                        '<button type="submit" class="btn btn--primary w-75 btn-block btn-lg">Ajouter</button>' +
                        '</div>' +
                        '</form>'

                })

            });

            $('#btnUpdateVisa').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '45em',
                    showConfirmButton : false,
                    title: 'Modification des données de virement bancaire',
                    html:
                        '<form action="{{ route('compagnie.profile.rib.update') }}" method="POST" enctype="multipart/form-data" />' +
                        '@csrf' +
                        '@method('PUT')' +
                        '<div class="">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="name_bank">Nom de la banque</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="name_bank" type="text" name="name_bank" class="form--control w-75" placeholder="Entrez le nom de la banque" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="iban">IBAN du compte</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="iban" type="text" name="iban" class="form--control w-75" min="28" max="28" placeholder="Entrez votre IBAN" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="bic">Code BIC</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="bic" type="text" name="bic" class="form--control w-75" placeholder="Entrez votre code BIC" required>' +
                        '</div> ' +
                        '</div>' +
                        '<div class="pt-4">' +
                        '<div class="w-75 d-flex justify-content-start m-auto">' +
                        '<label class="text-left" style="font-size: 18px;" for="url_support_attachment">Pièce jointe du RIB</label> '+
                        '</div> ' +
                        '<div>' +
                        '<input id="url_support_attachment" type="file" name="url_support_attachment"  accept=".pdf" class="form--control w-75" required>' +
                        '</div> ' +
                        '</div> ' +
                        '<div class="w-75 d-flex justify-content-center m-auto pt-4">' +
                        '<button type="submit" class="btn btn--primary w-75 btn-block btn-lg">Ajouter</button>' +
                        '</div>' +
                        '</form>'

                })

            });

        })(jQuery);

    </script>
@endpush
