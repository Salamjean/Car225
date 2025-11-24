@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-sm-8 mb-30">
            <div class="dashboard-w1 bg--white b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-money-check text--blue-gray"></i>
                </div>
                <div class="details">
                    <div class="desciption pb-1">
                        <span class="text--blue-gray" style="font-size: 20px">Votre solde</span>
                    </div>
                    <div class="numbers">
                        <span class="amount text--blue-gray">{{ $compagnie->balance }}  {{ __($general->cur_text) }}</span>
                    </div>
                    @if($compagnie->balance > 0)
                        <div class="actionlink sdk">
                            <button
                                @if($compagnie->payment_status == 1 && $bank->status == 1)
                                    id="effRetrait"
                                @elseif($compagnie->payment_status == 1)
                                    id="mobRetrait"
                                @elseif($bank->status == 1)
                                    id="bankRetrait"
                                @else
                                    id="noMethodRetrait"
                                @endif
                                class="btn btn-sm bg--white text--blue-gray box--shadow3 mt-3"
                            >
                                Effectué un rétraire
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-8 border b-radius--10 box-shadow">
            <div style="font-size: 22px; text-decoration: underline;" class="py-3 amount text--blue-gray">Transactions</div>
            <div class=" py-5 italic">

            @forelse($compagnie->transactions as $transaction)
                    <div class="py-1">
                        <span>12/12/2023 à 12:20</span>
                        <span class="" style="font-weight: bold">REF249393DJJ </span>
                        <span class=""> 10000 </span>
                        <span class=""> XOF </span>
                        <span class="text-success"> Succès. </span>
                    </div>

                    <div class="py-2">
                        <span>12/12/2023 à 12:20</span>
                        <span class="" style="font-weight: bold">REF394929394 </span>
                        <span class=""> 140000 </span>
                        <span class=""> XOF </span>
                        <span class="text-danger"> Echec. </span>
                    </div>
            @empty
                <div class="text-center py-5 italic">Liste vide.</div>
            @endforelse
            </div>
        </div>
    </div>

    {{-- alert modal --}}
    <div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Alert Message')</h5>
                    <button type="button" class="w-auto btn--close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
                </div>
                <div class="modal-body">
                    <strong>
                        <p class="error-message text-danger"></p>
                    </strong>
                </div>
                <div class="modal-footer ">
                    <button type="button" class="btn btn--danger w-auto btn--sm px-3" data-bs-dismiss="modal">
                        @lang('Continue')
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .selectedA
        {
            border: 2px #058d27 solid;
            background: rgba(5, 141, 39, 0.2);
        }
    </style>

@endsection

@push('breadcrumb-plugins')

@endpush

@push('script')
    <script src="{{asset('assets/global/js/sweetalert.min.js') }}"></script>

    <script>

        (function($) {
            "use strict";

            //booking form submit
            $('#effRetrait').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '50em',
                    position : 'top',
                    title: 'Faites votre choix',
                    html: '<div class="d-flex justify-content-around">' +
                        '<div>' +

                        '<img id="image1" src="{{ asset('assets/compagnie/assets/mobile.png') }}" class="product-image" style="width:250; height: 150; padding: 5px;" alt="ok" /> ' +
                        '</div>' +
                        '<div>' +
                            '<img id="image2" src="{{ asset('assets/compagnie/assets/visa.png') }}" class="product-image" style="width:250; height: 150; padding: 5px;" alt="ok" /> ' +
                        '</div>' +
                    '</div> ',
                    confirmButtonText: 'Continuer',
                    confirmButtonColor : 'orange',

                    didOpen: () => {
                        const productImages = document.getElementsByClassName('product-image');
                        Array.from(productImages).forEach((image) => {
                            image.addEventListener('click', () => {
                                Array.from(productImages).forEach((img) => {
                                    img.classList.remove('selectedA');
                                });
                                image.classList.add('selectedA');
                            });
                        });
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        const selectedImage = document.querySelector('.product-image.selectedA');
                        if (selectedImage) {
                            const choice = selectedImage.id;
                            if (choice === 'image1') {
                                const { value: formValues } = Swal.fire({
                                    title: 'Retrait d\'argent par Mobile Money',
                                    showConfirmButton : false,
                                    html:
                                        '<form action="{{ route('admin.compagnie.payment.transaction.store') }}" method="POST" />' +
                                        '@csrf' +
                                        '<input type="hidden" name="amount" value="{{ $compagnie->balance }}" >' +
                                        '<input type="hidden" name="methodd" value="mobile_money" >' +
                                        '<div>' +
                                        '<div>Somme à retirer: <span class="text-primary">{{ $compagnie->balance }}  {{ __($general->cur_text) }}</span></div>'+
                                        '<div>Numéro de paiement: <span class="text-primary">+225 {{ $compagnie->payment_mobile }}</span></div>'+
                                        '<div class="d-flex justify-content-center py-4"><button type="submit" class="btn btn-success my-3 w-75 btn-block btn-lg">Effectuer ma transaction</button></div>' +
                                        '</div>' +
                                        '</form>'
                                })

                                if (formValues) {
                                    Swal.fire(JSON.stringify(formValues))
                                }
                            } else if (choice === 'image2') {
                                const { value: formValues } = Swal.fire({
                                    width : '55em',
                                    title: 'Virement bancaire',
                                    showConfirmButton : false,
                                    html:
                                        '<form action="{{ route('admin.compagnie.payment.transaction.store') }}" method="POST" />' +
                                        '@csrf' +
                                        '<input type="hidden" name="amount" value="{{ $compagnie->balance }}" >' +
                                        '<input type="hidden" name="methodd" value="bank" >' +
                                        '<div>' +
                                        '<div>Somme à retirer: <span class="text-primary">{{ $compagnie->balance }}  {{ __($general->cur_text) }}</span></div>'+
                                        '<div>Nom de la banque: <span class="text-primary">{{ $bank->name_bank }}</span></div>'+
                                        '<div>Code BIC: <span class="text-primary">{{ $bank->bic }}</span></div>'+
                                        '<div>IBAN: <span class="text-primary">{{ $bank->iban }}</span></div>'+
                                        '<div class="d-flex justify-content-center py-4"><button type="submit" class="btn btn-success my-3 w-75 btn-block btn-lg">Effectuer ma transaction</button></div>' +
                                        '</div>' +
                                        '</form>',
                                })

                                if (formValues) {
                                    Swal.fire(JSON.stringify(formValues))
                                }
                            }
                        } else {
                            Swal.fire('Aucune mode n\'a été sélectionnée');
                        }
                    }
                });

            });

            //only mobile method
            $('#mobRetrait').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '50em',
                    position : 'top',
                    title: 'Faites votre choix',
                    html: '<div class="d-flex justify-content-around">' +
                        '<div>' +
                        '<img id="image1" src="{{ asset('assets/compagnie/assets/mobile.png') }}" class="product-image" style="width:250; height: 150; padding: 5px;" alt="ok" /> ' +
                        '</div>' +
                        '</div> ',
                    confirmButtonText: 'Continuer',
                    confirmButtonColor : 'orange',

                    didOpen: () => {
                        const productImages = document.getElementsByClassName('product-image');
                        Array.from(productImages).forEach((image) => {
                            image.addEventListener('click', () => {
                                Array.from(productImages).forEach((img) => {
                                    img.classList.remove('selectedA');
                                });
                                image.classList.add('selectedA');
                            });
                        });
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        const selectedImage = document.querySelector('.product-image.selectedA');
                        if (selectedImage) {
                            const choice = selectedImage.id;
                            if (choice === 'image1') {
                                const { value: formValues } = Swal.fire({
                                    title: 'Retrait d\'argent par Mobile Money',
                                    showConfirmButton : false,
                                    html:
                                        '<form action="{{ route('admin.compagnie.payment.transaction.store') }}" method="POST" />' +
                                        '@csrf' +
                                        '<input type="hidden" name="amount" value="{{ $compagnie->balance }}" >' +
                                        '<input type="hidden" name="methodd" value="mobile_money" >' +
                                        '<div>' +
                                        '<div>Somme à retirer: <span class="text-primary">{{ $compagnie->balance }}  {{ __($general->cur_text) }}</span></div>'+
                                        '<div>Numéro de paiement: <span class="text-primary">+225 {{ $compagnie->payment_mobile }}</span></div>'+
                                        '<div class="d-flex justify-content-center py-4"><button type="submit" class="btn btn-success my-3 w-75 btn-block btn-lg">Effectuer ma transaction</button></div>' +
                                        '</div>' +
                                        '</form>'
                                })

                                if (formValues) {
                                    Swal.fire(JSON.stringify(formValues))
                                }
                            }
                        } else {
                            Swal.fire('Aucune mode n\'a été sélectionnée');
                        }
                    }
                });

            });

            //only bank method
            $('#bankRetrait').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    width : '50em',
                    position : 'top',
                    title: 'Faites votre choix',
                    html: '<div class="d-flex justify-content-around">' +
                        '<div>' +
                        '<img id="image1" src="{{ asset('assets/compagnie/assets/visa.png') }}" class="product-image" style="width:250; height: 150; padding: 5px;" alt="ok" /> ' +
                        '</div>' +
                        '</div> ',
                    confirmButtonText: 'Continuer',
                    confirmButtonColor : 'orange',

                    didOpen: () => {
                        const productImages = document.getElementsByClassName('product-image');
                        Array.from(productImages).forEach((image) => {
                            image.addEventListener('click', () => {
                                Array.from(productImages).forEach((img) => {
                                    img.classList.remove('selectedA');
                                });
                                image.classList.add('selectedA');
                            });
                        });
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        const selectedImage = document.querySelector('.product-image.selectedA');
                        if (selectedImage) {
                            const choice = selectedImage.id;
                            if (choice === 'image1') {
                                const { value: formValues } = Swal.fire({
                                    title: 'Multiple inputs',
                                    showConfirmButton : false,
                                    html:
                                        '<form action="{{ route('admin.compagnie.payment.transaction.store') }}" method="POST" />' +
                                        '@csrf' +
                                        '<input type="hidden" name="amount" value="{{ $compagnie->balance }}" >' +
                                        '<input type="hidden" name="methodd" value="bank" >' +
                                        '<div>' +
                                        '<div>Somme à retirer: <span class="text-primary">{{ $compagnie->balance }}  {{ __($general->cur_text) }}</span></div>'+
                                        '<div>Nom de la banque: <span class="text-primary">{{ $bank->name_bank }}</span></div>'+
                                        '<div>Code BIC: <span class="text-primary">{{ $bank->bic }}</span></div>'+
                                        '<div>IBAN: <span class="text-primary">{{ $bank->iban }}</span></div>'+
                                        '<div class="d-flex justify-content-center py-4"><button type="submit" class="btn btn-success my-3 w-75 btn-block btn-lg">Effectuer ma transaction</button></div>' +
                                        '</div>' +
                                        '</form>',
                                })

                                if (formValues) {
                                    Swal.fire(JSON.stringify(formValues))
                                }
                            }
                        } else {
                            Swal.fire('Aucune mode n\'a été sélectionnée');
                        }
                    }
                });

            });

            //only bank method
            $('#noMethodRetrait').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title : 'Pas de methode de transaction enregistré',
                    text : 'Veuillez enregistrez vos methodes de transaction dans votre profil svp.',
                    icon : 'error'
                });

            });


        })(jQuery);

    </script>
@endpush
