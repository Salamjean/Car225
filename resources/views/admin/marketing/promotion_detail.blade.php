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
                                    <th>Compagnies</th>
                                    <th>Total</th>
                                    <th>Montant utilisé</th>
                                    <th>Reste</th>

                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($promotion->items as $item)
                                    <tr>
                                        <td>
                                            {{ $item->compagnie->name }}
                                        </td>

                                        <td>
                                            {{ amount($item->total_amount) }} {{ __($general->cur_text) }}
                                        </td>

                                        <td>
                                            {{ amount($item->amount_used) }} {{ __($general->cur_text) }}
                                        </td>
                                        <td>
                                            {{ amount($item->amount_stay) }} {{ __($general->cur_text) }}
                                        </td>

                                        <td>
                                            @if ($item->amount_stay != 0)
                                                <span
                                                    class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                            @else
                                                <span
                                                    class="text--small badge font-weight-normal badge--warning">@lang('Disabled')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.marketing.promotion.payment.passenger', [$item->promotion_id, $item->compagnie_id]) }}"
                                                class="icon-btn" data-toggle="tooltip" title=""
                                                data-original-title="@lang('Details')">
                                                <i class="las la-desktop text--shadow"></i>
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


