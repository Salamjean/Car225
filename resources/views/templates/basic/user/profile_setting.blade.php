@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="padding-top padding-bottom">
        <div class="container">
            <div class="profile__edit__wrapper">
                <div class="profile__edit__form">
                    <form class="register prevent-double-click" action="" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row justify-content-center">
                            <div class="col-xl-10">
                                <div class="profile__content__edit p-0">
                                    <h5 class="title">{{ __($pageTitle) }}</h5>
                                    <div class="row gy-3 p-4 d-flex justify-content-between">
                                        <div class="col-md-3">
                                            Votre code de parrainage
                                        </div>
                                        <div class="col-md-5">

                                            <div
                                                class=" border border--info rounded p-1 pl-3 pr-1 d-flex align-items-center justify-content-between">
                                                <div>{{ $user->sponsorship }}</div>
                                                <div><button type="button" id="copy" class="py-0"
                                                        style="padding: 0px 10px !important;">COPIER</button></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="civility" class="form-label">@lang('Civility')</label>
                                                <input class=" form--control radius-0" id="civility"
                                                    value="{{ $user->civility }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username" class="form-label">@lang('Username')</label>
                                                <input class=" form--control radius-0" id="username"
                                                    value="{{ $user->username }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="birth_date" class="form-label">@lang('Birth Date')</label>
                                                <input type="date" class=" form--control radius-0" id="birth_date"
                                                    value="{{ $user->birth_date }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone" class="form-label">@lang('Mobile Number')</label>
                                                <input class=" form--control radius-0" name="mobile" id="phone"
                                                    value="{{ $user->mobile }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="InputFirstname" class="form-label">@lang('First Name')</label>
                                                <input type="text" class=" form--control radius-0" id="InputFirstname"
                                                    name="firstname" placeholder="@lang('First Name')"
                                                    value="{{ $user->firstname }}" minlength="3">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="lastname" class="form-label">@lang('Last Name')</label>
                                                <input type="text" class=" form--control radius-0" id="lastname"
                                                    name="lastname" placeholder="@lang('Last Name')"
                                                    value="{{ $user->lastname }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email" class="form-label">@lang('E-mail Address')</label>
                                                <input class=" form--control radius-0" name="email" id="email"
                                                    value="{{ $user->email }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city" class="form-label">@lang('City')</label>
                                                <input type="text" class=" form--control radius-0" id="city"
                                                    name="city" placeholder="@lang('City')"
                                                    value="{{ @$user->address->city }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="person_sos" class="form-label">@lang('Person_sos')</label>
                                                <input class=" form--control radius-0" id="person_sos" name="person_sos"
                                                    value="{{ $user->person_sos }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mobile_person_sos" class="form-label">@lang('Mobile_person_sos')</label>
                                                <input class=" form--control radius-0" id="mobile_person_sos"
                                                    name="mobile_person_sos" value="{{ $user->mobile_person_sos }}">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit"
                                                class="btn btn--base btn--block mt-3 h-auto">@lang('Update Profile')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const copy = document.getElementById('copy');

        copy.addEventListener('click', function() {

            navigator.clipboard.writeText('{{ url('/') . '/register?code=' . $user->sponsorship }}');

            // alert("Copied the text: " + '{{ $user->sponsorship }}');

        })
    </script>
@endsection
