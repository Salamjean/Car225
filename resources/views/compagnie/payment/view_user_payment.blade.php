@extends('compagnie.layouts.app')
@section('panel')
    <div class="row">
        <div class="d-flex justify-content-between w-100">
            <div style="font-size: 22px; text-decoration: underline;" class="py-1 amount text--blue-gray" style="font-size: 25px;">@lang('Payment')s de M/Mme {{ $payments[0]->user->firstname }} {{ $payments[0]->user->lastname }}</div>
            <div>

            </div>
        </div>
        <div class="table-responsive--sm table-responsive">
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
                            <div class="text--blue" style="text-decoration: underline"><span>@</span><span>{{ $payment->user->username }}</span></div>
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
        <div class="card-footer py-4">
            {{ paginateLinks($payments) }}
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')

@endpush

@push('script')
    <script>
        const section_form = document.getElementById('section_form');
        section_form.style.border = '2px solid black'
    </script>
@endpush
