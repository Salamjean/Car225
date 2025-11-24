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
                                    <th>@lang('Date de création')</th>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                    <tr>
                                        <td data-label="@lang('Date de création')">
                                            {{ dateFr($post->created_at, 'dayMonthYear') }}
                                        </td>
                                        <td data-label="@lang('Image')">
                                            <img src="{{ asset($post->image) }}" width="100" />
                                        </td>
                                        <td data-label="@lang('Title')">
                                            {{ $post->title }}
                                        </td>
                                        <td data-label="@lang('Action')">



                                            <button type="button" class="icon-btn btn--primary ml-1 editBtn"
                                                data-toggle="modal" data-target="#editModal" data-id="{{ $post->id }}"
                                                data-action="{{ route('admin.post.update', $post->id) }}" data-post="{{ $post }}"
                                                data-original-title="@lang('Edit')">
                                                <i class="las la-pen"></i>
                                            </button>

                                            <button type="button" class="icon-btn btn--danger ml-1 deleteBtn"
                                                data-toggle="modal" data-target="#deleteModal" data-id="{{ $post->id }}"
                                                data-title="{{ $post->title }}"
                                                data-action="{{ route('admin.post.destroy', $post->id) }}"
                                                data-original-title="@lang('Delete')">
                                                <i class="la la-trash"></i>
                                            </button>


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

            </div>
        </div>

        <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"> @lang('Créer un bonus')</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Title')</label>
                                <input type="text" class="form-control" placeholder="@lang('Title')" name="title"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Title')</label>
                                <textarea name="desctiption" class="form-control" id="" rows="10"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Image')</label>
                                <input type="file" accept=".jpg, .jpeg, .png" class="form-control"
                                    placeholder="@lang('Image')" name="image" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                            <button type="submit" class="btn btn--primary">@lang('Save')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Update METHOD MODAL --}}
        <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"> @lang('Modifier bonus kks')</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Title')</label>
                                <input type="text" class="form-control" placeholder="@lang('Title')" name="title"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Title')</label>
                                <textarea name="desctiption" class="form-control" id="" rows="10"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold"> @lang('Image')</label>
                                <input type="file" class="form-control" placeholder="@lang('Image')"
                                    name="image">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                            <button type="submit" class="btn btn--primary">@lang('Update')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- delete METHOD MODAL --}}
        <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Suppression d\un poste')</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="text" name="id" hidden="true">
                        <div class="modal-body">
                            <p>@lang('Are you sure to disable') <span class="font-weight-bold title"></span> ?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                            <button type="submit" class="btn btn--danger">@lang('Delete')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small addBtn"><i
            class="fa fa-fw fa-plus"></i>@lang('Créer un poste')</a>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var modal = $('#editModal');
                var post = $(this).data('post');
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('input[name=title]').val(post.title);
                modal.find('textarea[name=description]').val(post.description);
                modal.modal('show');
            });

            $('.deleteBtn').on('click', function() {
                var modal = $('#deleteModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.find('form').attr('action', $(this).data('action'));

                modal.find('.title').text($(this).data('title'));
                modal.modal('show');
            });

        })(jQuery);
    </script>
@endpush
