@extends('admin.layouts.app')
@section('panel')


    <div class="row mb-none-30">
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--primary b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['total_users'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Total Users')</span>
                    </div>
                    <a href="{{ route('admin.users.all') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--cyan b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['verified_users'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Total Verified Users')</span>
                    </div>
                    <a href="{{ route('admin.users.active') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--orange b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="la la-envelope"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['email_unverified_users'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Total Email Unverified Users')</span>
                    </div>

                    <a href="{{ route('admin.users.email.unverified') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--pink b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-shopping-cart"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['sms_unverified_users'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Total SMS Unverified Users')</span>
                    </div>

                    <a href="{{ route('admin.users.sms.unverified') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->


    </div><!-- row end-->


    <div class="row mb-none-30 mt-30">
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--warning b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-dollar-sign"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount"> {{ amount($widget['amount_cinetpay']) }}{{ __($general->cur_text) }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">Somme sur CinetPay</span>
                    </div>
                    <a href="#"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--success b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-dollar-sign"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ amount($widget['successful_payment']) }} {{ __($general->cur_text) }}
                        </span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Successful Payment')</span>
                    </div>
                    <a href="{{ route('admin.payment.index', 'all') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--info b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-dollar-sign"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ amount($widget['successful_payment_current']) }}
                            {{ __($general->cur_text) }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Paiement du mois courant ')</span>
                    </div>

                    <a href="{{ route('admin.payment.index', 'month') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
    </div><!-- row end-->
    <div class="row mb-none-30 mt-30">
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--1 b-radius--10 box-shadow">
                <div class="icon">
                    <i class="fa fa-car"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ $widget['compagnie'] }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Compagnies')</span>
                    </div>
                    <a href=""
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--danger b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fa fa-dollar-sign"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ amount($widget['rejected_payment']) }}
                            {{ __($general->cur_text) }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Rejected Payment')</span>
                    </div>

                    <a href="{{ route('admin.payment.index', 'reject') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-4 col-lg-4 col-sm-6 mb-30">
            <div class="dashboard-w1 bg--4 b-radius--10 box-shadow ">
                <div class="icon">
                    <i class="fas fa-car-building"></i>
                </div>
                <div class="details">
                    <div class="numbers">
                        <span class="amount">{{ __($widget['total_counter']) }}</span>
                    </div>
                    <div class="desciption">
                        <span class="text--small">@lang('Total Counter')</span>
                    </div>

                    <a href="{{ route('admin.manage.counter') }}"
                        class="btn btn-sm text--small bg--white text--black box--shadow3 mt-3">@lang('View All')</a>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->


    </div><!-- row end-->



@endsection


