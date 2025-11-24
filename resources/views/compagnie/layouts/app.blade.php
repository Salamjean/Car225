@extends('compagnie.layouts.master')

@section('content')
    <!-- page-wrapper start -->
    <div class="page-wrapper default-version">
        @include('compagnie.partials.sidenav')
        @include('compagnie.partials.topnav')

        <div class="body-wrapper">
            <div class="bodywrapper__inner">

                @include('compagnie.partials.breadcrumb')

                @yield('panel')


            </div><!-- bodywrapper__inner end -->
        </div><!-- body-wrapper end -->
    </div>

@endsection
