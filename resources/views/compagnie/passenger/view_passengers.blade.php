@extends('compagnie.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="card-title border-bottom pb-2 d-flex justify-content-between">
                        <h5>
                            @if(count($passengers) > 0)
                                {{$passengers[0]->trip->startFrom->name}} - {{$passengers[0]->trip->endTo->name}}
                            @endif
                        </h5>
                        <div>
                            <a href=" {{ route('compagnie.passenger.view.pdf', $array[0] . ' '. $array[1]) }}">
                                <span class="la la-print la-3x"></span>
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--dark style--two">
                            <thead>
                            <tr>
                                <th>@lang('Actor')</th>
                                <th>Reférence</th>
                                <th class="text-left">@lang('First name') & @lang('Last name')</th>
                                <th>Mode de paiement</th>
                                <th>@lang('Action')s</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($passengers as $item)
                                <tr>
                                    <td data-label="@lang('Actor')">
                                        @if($item->personal)
                                            <a href="{{ route('compagnie.personal.detail', $item->personal_id) }}">{{ __($item->personal->name) }}</a>
                                        @else
                                            <span class="">Vous</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('id')">
                                        {{ $item->reference }}
                                    </td>
                                    <td data-label="@lang('Title')" class="text-left">
                                        {{ $item->fullname }}
                                        @if($item->user_id)
                                            <div class="text--blue block">@ {{ $item->user->username }}</div>
                                        @endif
                                    </td>

                                    <td data-label="@lang('Status')">
                                        @if($item->status == 1)
                                            <span class="badge badge--success"> @lang('En Ligne')</span>
                                        @elseif($item->status == 0)
                                            <span class="badge badge--warning"> @lang('Pending')</span>
                                        @elseif($item->status == 2)
                                            <span class="badge badge--primary"> @lang('En Espece')</span>
                                        @else
                                            <span class="badge badge--danger"> @lang('Anormale')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <a href="{{ route('compagnie.passenger.info', $item->id) }}" class="icon-btn" data-toggle="tooltip" title="" data-original-title="@lang('Details')">
                                            Voir details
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
    <form action="{{route('compagnie.passenger.search') }}" method="GET" class="form-inline float-sm-right bg--white mb-2 ml-0 ml-xl-2 ml-lg-0">
        <div class="input-group has_append ">
            <div class="" id="section_form">
                <select name="champ" id="champ" class="border-0">
                    <option value="ref">Reférence</option>
                    <option value="firstname">Nom</option>
                    <option value="lastname">Prénoms</option>
                </select>
                <input type="text" name="search" class="form-control border-0" placeholder="Recherche de passager" value="{{ $search ?? '' }}">
            </div>
            <input type="hidden" name="_trip" value="{{ $array[1] }}">
            <input type="hidden" name="_date" value="{{ $array[0] }}">
            <div class="input-group-append">
                <button class="btn btn--dark" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>
@endpush

@push('script')
    <script>
        const section_form = document.getElementById('section_form');
        section_form.style.border = '2px solid black'
    </script>
@endpush


