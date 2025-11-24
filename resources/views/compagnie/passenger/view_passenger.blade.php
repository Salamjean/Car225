@extends('compagnie.layouts.app')
@section('panel')
    <div class="row"  id="block1">
        <div class="col-md-12">
            <div class="card b-radius--10 my-2">
                <div class="card-body ">
                    <div class="row">
                        <div class="position-relative col-lg-12 row py-3">
                            <div class="position-absolute top-0" style="right: 20px">
                                <span>N° Ref : </span>
                                <span>{{ $passenger->reference }}</span>
                            </div>
                            <div class="col-lg-2">
                                {{ $qrP }}
                            </div>
                            <div class="col-lg-10">
                                <div class="py-2">
                                    <span class="text--black" style="text-decoration: underline; font-size: 17px">Information </span>
                                    @if($passenger->user_id != null)
                                        <span class="text--blue">
                                        (@utilisateur de Car225) <span class="la la-external-link text--blue"></span>
                                    </span>
                                    @endif
                                </div>
                                <div class="py-2">
                                    <span>@lang('First name') & @lang('Last name') : </span>
                                    <span>{{ $passenger->first_name }} {{ $passenger->last_name }}</span>
                                </div>
                                <div class="py-2">
                                    <span>@lang('Mobile') : </span>
                                    <span>{{ $passenger->mobile }}</span>
                                </div>
                                <div class="py-2">
                                    <span>@lang('Person_sos') : </span>
                                    <span>{{ $passenger->person_sos }}</span>
                                </div>
                                <div class="py-2">
                                    <span>@lang('Mobile_person_sos') : </span>
                                    <span>{{ $passenger->mobile_person_sos }}</span>
                                </div>
                                <div class="py-2">
                                    <span>Point de départ : </span>
                                    <span>{{ $passenger->trip->startFrom->name }}</span>
                                </div>
                                <div class="py-2">
                                    <span>Point d'arriver : </span>
                                    <span>{{ $passenger->trip->endTo->name }}</span>
                                </div>
                                <div class="py-2">
                                    <span>Nombre de places reservée : </span>
                                    <span >
                                        {{ $passenger->ticket_count }}

                                    </span>
                                    <span class="pl-4">
                                        @if($passenger->status == 1)
                                            <span class="badge badge--success"> @lang('Booked')</span>
                                        @elseif($passenger->status == 0)
                                            <span class="badge badge--warning"> @lang('Pending')</span>
                                        @else
                                            <span class="badge badge--primary"> @lang('Espece')</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="py-2">
                                    <span>Prix d'un ticket : </span>
                                    <span>{{ $passenger->unit_price }} FCFA</span>
                                </div>
                                <div class="py-2">
                                    <span>Somme payée : </span>
                                    <span>{{ $passenger->sub_total }} FCFA</span>
                                </div>
                                <div class="py-2">
                                    <span>Jour et heure de départ : </span>
                                    <span>Le {{ showDateTime($passenger->date_of_journey, 'd-m-Y') }} à {{ showDateTime($passenger->trip->schedule->end_at, 'H:i') }} </span>
                                </div>
                                <div class="py-2">
                                    <span>Heure d'embarcement : </span>
                                    <span> {{ showDateTime($passenger->trip->schedule->start_from, 'H:i') }} </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="{{asset($activeTemplateTrue.'js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset($activeTemplateTrue.'js/html2pdf.bundle.min.js')}}"></script>

    @php
        $fileName = slug($passenger->reference).'_'.time()
    @endphp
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
                format: 'a2',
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
@endsection

@push('breadcrumb-plugins')

    <button class="btn btn--primary btn-download"  id="demo">PDF</button>
@endpush
