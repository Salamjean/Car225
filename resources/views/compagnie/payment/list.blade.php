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
                        <span class="text--blue-gray" style="font-size: 20px">
                            @if($pg == 'all')
                                Somme de tout les paiements
                            @else
                                Motant perçu aujourd'hui
                            @endif
                        </span>
                    </div>
                    <div class="numbers">
                        <span class="amount text--blue-gray">{{ $sum }}  {{ __($general->cur_text) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-8">

        </div>
        <div class="col-12 ">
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

                    <div class="table-responsive--sm table-responsive " id="block1">
                        <table class="table table--dark style--two">
                            <thead>
                            <tr>
                                <th>Date et heure de paiement</th>
                                <th class="text-left">ID transaction</th>
                                <th>Montant</th>
                                <th>Opérateur </th>
                                <th>Status du paiement</th>
                                <th>Utilisateur</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>
                                        {{ showDateTimeFr($payment->date_payment, 'd - m - Y') }} à {{ showDateTime($payment->hour_payment, 'H:i') }}
                                    </td>
                                    <td class="text-left font-weight-bold">
                                        {{ $payment->reference  }}
                                    </td>
                                    <td >
                                        {{ $payment->amount }} {{ $payment->currency }}
                                    </td>
                                    <td>
                                        {{ $payment->payment_method }}
                                    </td>
                                    <td class="text-success">
                                        {{ $payment->status }}
                                    </td>
                                    <td>
                                        {{ $payment->user->firstname }} {{ $payment->user->lastname }}
                                        <div class="text--blue" style="text-decoration: underline">
                                            <span>@</span><span>
                                    <a href="{{ route('compagnie.payment.user', $payment->user->id) }}">{{ $payment->user->username }}</a>
                                </span>
                                        </div>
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
        <div class="card-footer py-4">
            {{ paginateLinks($payments) }}
        </div>
    </div>
@endsection

@php
    $fileName = date('d-m-Y').'_ Liste de paiement'
@endphp

@push('script')
    <script>
        const section_form = document.getElementById('section_form');
        section_form.style.border = '2px solid black'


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

@endpush
