@extends('compagnie.layouts.app')

@section('panel')

    <div class="row mb-none-30">
        <div class="col-xl-3 col-lg-4 mb-30">

            <div class="card b-radius--5 overflow-hidden">
                <div class="card-body p-0">
                    <div class="d-flex p-3 bg--primary align-items-center">
                        <div class="avatar avatar--lg">
                            <img src="{{ getImage(imagePath()['personal']['personal']['path'].'/'. $personal->image,imagePath()['personal']['personal']['size'],)}}" alt="@lang('Image')">
                        </div>
                        <div class="pl-3">
                            <h4 class="text--white">{{__($personal->name)}}</h4>
                        </div>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Name')
                            <span class="font-weight-bold">{{__($personal->name)}}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Username')
                            <span  class="font-weight-bold">{{__($personal->username)}}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Email')
                            <span  class="font-weight-bold">{{$personal->email}}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Role')
                            <span  class="font-weight-bold">{{ getRolePersonal($personal->role_as) }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Date de création')
                            <span  class="font-weight-bold">{{showDateTimeFr($personal->created_at)}}</span>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-8 mb-30">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-50 border-bottom pb-2">Modifier le mot de passe</h5>

                    <form action="{{ route('compagnie.personal.passwordd', $personal->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Password')</label>
                                    <input class="form-control" type="password" name="password" />
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">Mot de passe de confirmation</label>
                                    <input class="form-control" type="password" name="password_confirmation" />
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn--primary btn-block btn-lg">Modifier le mot de passe</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection



@push('script')
    <script src="{{asset('assets/global/js/sweetalert.min.js') }}"></script>

    <script>

        (function($) {
            "use strict";

        })(jQuery);

    </script>
@endpush
