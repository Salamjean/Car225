@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">

            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Logo')</th>
                                <th>@lang('Nom Compagnie')</th>
                                <th>@lang('Abbréviation')</th>
                                <th>@lang('E-mail') - @lang('Téléphone')</th>
                                <th>@lang('Localisation')</th>
                                <th>@lang('Joined At')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($companies as $company)
                            <tr>
                                <td data-label="@lang('Logo')">
                                    <img src="{{getImage(imagePath()['logo']['compagnie']['path'].'/'.$company->logo,imagePath()['logo']['compagnie']['size'])}}" class="img-responsive" />
                                </td>
                                <td data-label="@lang('Nom Compagnie')">
                                    <span class="font-weight-bold">{{$company->name}}</span>
                                    <br>
                                    <span class="small">
                                    <a href="{{ route('admin.companies.detail', $company->id) }}"><span>@</span>{{ $company->username }}</a>
                                    </span>
                                </td>

                                <td data-label="@lang('Single')">
                                    <span class="small">{{ $company->single }}</span>
                                </td>
                                <td data-label="@lang('E-mail-Téléphone')">
                                    {{ $company->email }}<br>{{ $company->mobile }}
                                </td>
                                <td data-label="@lang('Localisation')">
                                    @if ($company->country_code == 225)
                                        <span class="small">Côte d'Ivoire , </span>
                                    @endif
                                    <span class="small">{{ @$company->city->name }}, </span>
                                    <span class="small">{{ @$company->address }}, </span>
                                </td>
                                <td data-label="@lang('Joined At')">
                                    {{ showDateTime($company->created_at) }} <br> {{ diffForHumans($company->created_at) }}
                                </td>
                                <td data-label="@lang('Status')">
                                    @if ($company->status == 1)
                                        <span class="badge badge-pill bg--success">@lang('Active')</span>
                                    @elseif($company->status == 0)
                                        <span class="badge badge-pill bg--danger">@lang('Banned')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <a href="{{ route('admin.companies.detail', $company->id) }}" class="icon-btn" data-toggle="tooltip" title="" data-original-title="@lang('Details')">
                                        <i class="las la-desktop text--shadow"></i>
                                    </a>
                                    &nbsp;&nbsp;

                                    @if ($company->password_reset_status != 1)
                                            <button type="button"
                                            class="icon-btn btn--primary ml-1 activeBtn"
                                            data-toggle="modal" data-target="#activeModal"
                                            data-id="{{ $company->id }}"
                                            data-name="{{ $company->name }}"
                                            data-original-title="@lang('Active')">
                                            <i class="las la-sync-alt"></i>
                                        </button>
                                        @else
                                            <button type="button"
                                                class="icon-btn btn--warning ml-1 disableBtn"
                                                data-toggle="modal" data-target="#disableModal"
                                                data-id="{{ $company->id }}"
                                                data-name="{{ $company->name }}"
                                                data-original-title="@lang('Disable')">
                                                <i class="las la-sync-alt"></i>
                                            </button>
                                        @endif

                                    </a>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                <div class="card-footer py-4">
                    {{ paginateLinks($companies) }}
                </div>
            </div>
        </div>
        {{-- disabled METHOD MODAL --}}
     <div id="activeModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Réinitialiser le mot de passe')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.companies.resetdefaultpassword')}}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang('Etes-vous sure de réinitialiser le mot de passe de : ') <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--warning">@lang('Réinitialiser')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- active METHOD MODAL --}}
    <div id="disableModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Réinitialiser le mot de passe ')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.companies.resetdefaultpassword')}}" method="POST">
                    @csrf
                    <input type="text" name="id" hidden="true">
                    <div class="modal-body">
                        <p>@lang("Etes-vous sure de réinitialiser à nouveau le mot de passe") <span class="font-weight-bold name"></span> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--warning">@lang('Réinitialiser')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
@endsection

@push('breadcrumb-plugins')
    <div>
        <a class="btn btn-sm btn--primary box--shadow1 text--small" href="{{ route('admin.companies.register') }}"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</a>
    </div>
    <div>
        <br />
    </div>
    <form action="{{ route('admin.companies.search', $scope ?? str_replace('admin.companies.', '', request()->route()->getName())) }}" method="GET" class="form-inline float-sm-right bg--white">
        <div class="input-group has_append">
            <input type="text" name="search" class="form-control" placeholder="@lang('Username or email')" value="{{ $search ?? '' }}">
            <div class="input-group-append">
                <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>

@endpush

@push('script')

    <script>
        (function ($) {
            "use strict";

            $('.disableBtn').on('click', function () {
                var modal = $('#disableModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });

            $('.activeBtn').on('click', function () {
                var modal = $('#activeModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('.name').text($(this).data('name'));
                modal.modal('show');
            });



        })(jQuery);

    </script>

@endpush
