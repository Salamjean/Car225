@extends($activeTemplate.'layouts.master')
@section('content')
    <div>Paiement : {{ $passenger->reference }}</div>
<div class="container padding-top padding-bottom">
    <div class="row justify-content-center gy-4">
        @foreach($methodPayment as $data)
        <div class="col-lg-5 col-md-7 col-xl-4">
            <div class="card cmn--card card-deposit">
                <div class="card-header text-center">
                    <h5 class="title">{{__($data->name)}}</h5>
                </div>
                <div class="card-body card-body-deposit">
                    <img src="{{$data->image}}" class="card-img-top w-100" alt="{{__($data->name)}}" >
                </div>
                <div class="card-footer pt-0 pb-4">
                    <a href="javascript:void(0)" data-id="{{$data->id}}" data-name="{{$data->name}}" data-passenger="{{ $passenger }}" class=" btn btn--base w-100 deposit" data-bs-toggle="modal" data-bs-target="#depositModal">
                        @lang('Pay Now')
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="depositModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title method-name" id="depositModalLabel"></h5>
                <a href="javascript:void(0)" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </a>
            </div>
            <form action="{{route('user.deposit.insert')}}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" name="currency" class="edit-currency">
                        <input type="hidden" name="method_code" class="edit-method-code">
                    </div>
                    <span>Etes vous sûre de vouloir payer par <strong class="method-name font-weight-bold"></strong> ?</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--danger w-auto btn--sm" data-bs-dismiss="modal">@lang('Close')</button>
                    <div class="prevent-double-click">
                        <button type="submit" class="btn btn--success confirm-btn btn--sm">@lang('Confirm')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    (function($) {
        "use strict";
        $('.deposit').on('click', function() {
            var passenger = $(this).data('passenger');
            var name = $(this).data('name');

            $('.method-name').text(`@lang('Payment By ') ${name}`);
            $('#amount').val(parseInt(passenger.sub_total));
        });
    })(jQuery);
</script>
@endpush
