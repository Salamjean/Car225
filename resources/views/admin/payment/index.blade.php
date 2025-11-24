@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Utilisateur</th>
                                    <th>Compagnie</th>
                                    <th>Reference</th>
                                    <th>Methode de paiement</th>
                                    <th>Montant</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $item)
                                    <tr>
                                        <td>
                                            {{ dateFr($item->created_at, 'dayMonthYear') }}
                                        </td>
                                        <td data-label="Utilisateur">
                                            <span class="text-info">@<a class="text-info" href="{{ route('admin.users.detail', $item->user_id) }}">{{ $item->user->username }}</a></span>
                                        </td>
                                        <td data-label="Compagnie">
                                            <span class="text-success">@<a class="text-success" href="{{ route('admin.companies.detail', $item->compagnie_id) }}">{{ $item->compagnie->name }}</a></span>

                                        </td>
                                        <td data-label="Reference">
                                            {{ $item->reference }}
                                        </td>
                                        <td data-label="Methode de paiement">
                                            {{ __($item->payment_method) }}
                                        </td>

                                        <td data-label="Montant">
                                            {{ amount($item->amount) }} {{ __($general->cur_text) }}
                                        </td>
                                        <td data-label="@lang('Status')">
                                            @if ($item->status == 'ACCEPTED')
                                                <span
                                                    class="text--small badge font-weight-normal badge--success">Payé</span>
                                            @else
                                                <span class="text--small badge font-weight-normal badge--danger">Non payé</span>
                                            @endif
                                        </td>



                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">Liste vide...</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer py-4">
                    {{ paginateLinks($payments) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <form action="{{ route('admin.payment.search') }}" method="GET"
        class="mb-2 ml-0">
        <div class="row" style="gap: 10px;">
            <div class="col-md-4">
                <div class="form-group ">
                    <label class="form-control-label font-weight-bold">Date début</label>
                    <input class="form-control bg--white" type="date" name="date_beging" value="{{ Session::get('date_beging') ?? ''  }}" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group ">
                    <label class="form-control-label font-weight-bold">Date fin</label>
                    <input class="form-control bg--white" type="date" name="date_end" value="{{ Session::get('date_end') ?? ''  }}" />
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-control-label font-weight-bold" for="operator">Opérateur</label>
                    <select name="operator" id="operator" class="form-control">
                        <option disabled selected>-- Selectionner --</option>
                        <option value="OM" {{ Session::get('operator') == 'OM' ? 'selected' : '' }}>Orange</option>
                        <option value="MOMO" {{ Session::get('operator') == 'MOMO' ? 'selected' : '' }}>MTN</option>
                        <option value="FLOOZ" {{ Session::get('operator') == 'FLOOZ' ? 'selected' : '' }}>MOOV</option>
                        <option value="WAVECI" {{ Session::get('operator') == 'WAVECI' ? 'selected' : '' }}>WAVE</option>

                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-control-label font-weight-bold" for="company">Compagnie</label>
                    <select name="company" id="company" class="form-control">
                        <option disabled selected>-- Selectionner --</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ Session::get('company') == $company->id ? 'selected' : '' }}>{{ $company->name }}
                            </option>
                        @endforeach

                    </select>
                </div>
            </div>
            <div class="col-md-3 pt-3">
                <button class="btn btn--primary" type="submit">Rechercher <i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>
@endpush
