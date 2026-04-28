@extends('layout.app')

@push('styles')
<!-- <link href="{{asset('datatable/bootstrap.min.css')}}" rel="stylesheet"> -->
<!-- <link href="{{asset('datatable/dataTables.bootstrap5.min.css')}}" rel="stylesheet"> -->
@endpush


@section('content')



<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-corner-up-left icon-lg ml-2 mr-n2 text-muted d-lg-none" id="backToChatList">
                        <polyline points="9 14 4 9 9 4"></polyline>
                        <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                    </svg>
                    <!-- <figure class="mb-0 ml-2">
                                        <img src="https://via.placeholder.com/37x37" class="img-sm rounded-circle" alt="image">
                                        <div class="status online"></div>
                                        <div class="status online"></div>
                                    </figure> -->
                    <div>
                        <!-- <p>Mariana Zenha</p> -->
                        <h5 class="text-muted">@lang('layout.AttachmentCategoryCreate')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('attachment_categories.store')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                            <!-- <input id="name" name="name" class="form-control @error('name') form-control-danger @enderror" name="name" type="text" aria-invalid="@error('name')true @else false @enderror"> -->

                            <!-- <input id="name" name="name" class="form-control  form-control-danger" name="name" type="text" aria-invalid="true" value="{{ old('name') }}" > -->

                            <input type="text" name="name" class="form-control @error('name')is-invalid @enderror" placeholder="@lang('layout.Name')">
                        </div>
                        @error('name')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror


                        <!-- <input id="name" class="form-control form-control-danger" name="name" type="text" aria-invalid="true"> -->

                        <!-- <input id="name" class="form-control form-control-danger" name="name" type="text" aria-invalid="true">
                        <label id="name-error" class="error mt-2 text-danger" for="name">Please enter a name</label> -->
                    </div><!-- Col -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                    </div><!-- Col -->
                </div>
                <!-- <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">City</label>
                            <input type="text" class="form-control" placeholder="Enter city">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">State</label>
                            <input type="text" class="form-control" placeholder="Enter state">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Zip</label>
                            <input type="text" class="form-control" placeholder="Enter zip code">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Email address</label>
                            <input type="email" class="form-control" placeholder="Enter email">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Password</label>
                            <input type="password" class="form-control" autocomplete="off" placeholder="Password">
                        </div>
                    </div>
                </div> -->
                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{route('attachment_categories.index')}}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>




@endsection


@push('scripts')






@endpush