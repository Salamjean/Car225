@extends('compagnie.layouts.app')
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
                                @if($bank->status == 1)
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
        <div class="col-xl-8 ">

        </div>
        <div class="col-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="card-title border-bottom pb-2 d-flex justify-content-between">
                        <div style="font-size: 22px; text-decoration: underline;" class="py-1 amount text--blue-gray" style="font-size: 25px;">@lang('Payment')s</div>
                        <div class="d-flex " style="gap: 20px">
                            <div>
                                @if($pg ==  'all')
                                    <form action="{{route('compagnie.payment.search') }}" method="GET" class="form-inline float-sm-right bg--white mb-2 ml-0 ml-xl-2 ml-lg-0">
                                        <div class="input-group has_append ">
                                            <div class="" id="section_form">
                                                <input type="date" name="search" class="form-control border-0" placeholder="Entrez de paiement" value="{{ $search ?? '' }}" required>
                                                <input type="hidden" name="pg" value="{{ $pg }}">
                                            </div>
                                            <div class="input-group-append">
                                                <button class="btn btn--dark" type="submit"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                @endif
                            </div>
                            <span class="btn-download " style="cursor: pointer;" id="demo">
                                <span class="la la-print la-3x text-primary" ></span>
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive--sm table-responsive" id="block1">
                        <table class="table table--dark style--two">
                            <thead>
                            <tr>
                                <th>Date et heure de paiement</th>
                                <th class="text-left">ID transaction</th>
                                <th>Montant</th>
                                <th>Status du paiement</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($compagnie->transactions as $transaction)
                                <tr>
                                    <td>
                                        {{ showDateTimeFr($transaction->created_at, 'd - m - Y') }} à {{ showDateTime($transaction->created_at, 'H:i') }}
                                    </td>
                                    <td class="text-left font-weight-bold">
                                        {{ $transaction->reference  }}
                                    </td>
                                    <td >
                                        {{ $transaction->amount }}  {{ __($general->cur_text) }}
                                    </td>

                                    <td class="text-success text-uppercase">
                                        {{ $transaction->status }}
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

@php
    $fileName = date('d-m-Y').'_ Liste de retrait'
@endphp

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

                        '<img id="image1" src="{{ asset('assets/compagnie/assets/mobile.png') }}" class="product-image" style="width:250px; height: 150px; padding: 5px;" alt="ok" /> ' +
                        '</div>' +
                        '<div>' +
                            '<img id="image2" src="{{ asset('assets/compagnie/assets/visa.png') }}" class="product-image" style="width:250px; height: 150px; padding: 5px;" alt="ok" /> ' +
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
                                        '<form action="{{ route('compagnie.payment.transaction.store') }}" method="POST" />' +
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
                                        '<form action="{{ route('compagnie.payment.transaction.store') }}" method="POST" />' +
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
                                        '<form action="{{ route('compagnie.payment.transaction.store') }}" method="POST" />' +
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
                                        '<form action="{{ route('compagnie.payment.transaction.store') }}" method="POST" />' +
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

    <!-- jquery -->
    <script src="{{asset($activeTemplateTrue.'js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset($activeTemplateTrue.'js/html2pdf.bundle.min.js')}}"></script>
    <script>
        "use strict";
        const options = {
            margin: 0.3,
            filename: `{{ $fileName }}`,
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'in',
                format: 'A4',
                orientation: 'portrait'
            }
        }

        var objstr = document.getElementById('block1').innerHTML;
        var strr = objstr;
        $(document).on('click', '.btn-download', function(e) {
            e.preventDefault();
            var element = document.getElementById('demo');
            html2pdf().from(strr).set(options).save();
        });
    </script>

    <script>
        function tableToCSV() {

            // Variable to store the final csv data
            var csv_data = [];

            // Get each row data
            var rows = document.getElementsByTagName('tr');
            for (var i = 0; i < rows.length; i++) {

                // Get each column data
                var cols = rows[i].querySelectorAll('td,th');

                // Stores each csv row data
                var csvrow = [];
                for (var j = 0; j < cols.length; j++) {

                    // Get the text data of each cell
                    // of a row and push it to csvrow
                    csvrow.push(cols[j].innerHTML);
                }

                // Combine each column value with comma
                csv_data.push(csvrow.join(","));
            }

            // Combine each row data with new line character
            csv_data = csv_data.join('\n');

            // Call this function to download csv file
            downloadCSVFile(csv_data);

        }

        function downloadCSVFile(csv_data) {

            // Create CSV file object and feed
            // our csv_data into it
            CSVFile = new Blob([csv_data], {
                type: "text/csv"
            });

            // Create to temporary link to initiate
            // download process
            var temp_link = document.createElement('a');

            // Download csv file
            temp_link.download = "GfG.csv";
            var url = window.URL.createObjectURL(CSVFile);
            temp_link.href = url;

            // This link should not be displayed
            temp_link.style.display = "none";
            document.body.appendChild(temp_link);

            // Automatically click the link to
            // trigger download
            temp_link.click();
            document.body.removeChild(temp_link);
        }
    </script>

@endpush

