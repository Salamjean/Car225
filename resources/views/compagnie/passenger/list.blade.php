@extends('compagnie.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div id="block1" class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('id')</th>
                                <th class="text-left">@lang('Title')</th>
                                <th class="text-left">@lang('Departure day')</th>
                                <th class="text-left">@lang('Departure time')</th>
                                <th class="text-left">Nb de @lang('Passenger')s</th>
                                <th class="text-left">@lang('Action')s</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($places as $item)
                                <tr>
                                    <td class="text-left" data-label="@lang('id')">
                                        {{ $item->trip->reference }}
                                    </td>
                                    <td class="text-left" data-label="@lang('Title')" class="text-left">
                                        {{ $item->trip->title }}
                                    </td>
                                    <td class="text-left" data-label="@lang('Departure day')">
                                        {{__(showDateTime($item->date_of_journey, 'd - m - Y'))}}
                                    </td>
                                    <td class="text-left" data-label="@lang('Departure time')">
                                        {{__(showDateTime($item->hour_end_of_journey, 'H:i'))}}
                                    </td>
                                    <td class="text-left" data-label="@lang('Passenger')s">
                                        {{ $item->nb_seat - $item->nb_remaining }}
                                        @if($item->nb_seat - $item->nb_remaining === $item->nb_seat)
                                            <span class="text--success">(complet)</span>
                                        @endif
                                    </td>
                                    <td class="text-left" data-label="@lang('Action')">
                                        <a href="{{ route('compagnie.passenger.view.trip', __(showDateTime($item->date_of_journey, 'Y-m-d')) . ' ' . $item->trip->id ) }}" class="icon-btn text-capitalize" data-toggle="tooltip" title="" data-original-title="@lang('Details')">
                                            @lang('view passengers')
                                        </a>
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

@push('breadcrumb-plugins')
    <button type="button" class="btn-download btn-dark p-2" id="demo">Télécharger PDF</button>
@endpush

@php
    $fileName = date('d-m-Y').'_'.time()
@endphp

@push('script')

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
                orientation: 'landscape'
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
