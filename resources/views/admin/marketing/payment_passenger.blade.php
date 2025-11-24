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
                                    <th>Nom & Prénoms</th>
                                    <th>Prix réel (voyage)</th>
                                    <th>Montant (promotion)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($passengers as $item)
                                    <tr>
                                        <td>
                                            {{ dateFr($item->created_at, 'dayMonthYear') }}
                                        </td>
                                        <td>
                                            {{ $item->fullName }}
                                        </td>
                                        <td>
                                            {{ amount($item->unit_price) }} {{ __($general->cur_text) }}
                                        </td>
                                        <td>
                                            {{ amount($promotion->amount_user_by_trip) }} {{ __($general->cur_text) }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">Vide...</td>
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


