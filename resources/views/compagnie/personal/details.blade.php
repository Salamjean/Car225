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
                    <h5 class="card-title mb-50 border-bottom pb-2">@lang('Profile Information')</h5>

                    <form action="{{ route('compagnie.personal.update', $personal->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview" style="background-image: url({{ getImage(imagePath()['personal']['personal']['path'].'/'.$personal->image,imagePath()['personal']['personal']['size']) }})">
                                                    <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" name="image" id="profilePicUpload2" accept=".png, .jpg, .jpeg">
                                                <label for="profilePicUpload2" class="bg--success">@lang('Upload Image')</label>
                                                <small class="mt-2 text-facebook">@lang('Supported files'): <b>@lang('jpeg'), @lang('jpg').</b> @lang('Image will be resized into') 150x150px </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Email')</label>
                                    <input class="form-control" type="email" name="email" value="{{ $personal->email }}" disabled>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Username')</label>
                                    <input class="form-control" type="text" name="username" value="{{ $personal->username }}" disabled>
                                </div>
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Name')</label>
                                    <input class="form-control" type="text" name="name" value="{{ $personal->name }}" >
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Mobile')</label>
                                    <input class="form-control" type="text" name="mobile" value="{{ $personal->mobile }}" >
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold"> @lang('Role')</label>
                                    <select name="role_as" id="role" class="form-control">
                                        <option value="accounting">Comptable</option>
                                        <option value="cashier">Casiere</option>
                                        <option value="transport">Charger de transport</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">Status </label>
                                    <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success" data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')" name="status" @if($personal->status == 1) checked @endif>
                                </div>

                            </div>


                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn--primary btn-block btn-lg">@lang('Save Changes')</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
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
