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
                        <h5 class="text-muted">ویرایش گدام</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('warehouses.update', $warehouse->id)}}" method="post"enctype="multipart/form-data ">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                            <input type="text" name="name" class="form-control @error('name')is-invalid @enderror" placeholder="@lang('layout.Name')"value = "{{$warehouse->name}}">
                       
                        </div>
                       
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.location')</label>
                            <input type="string" name="location" class="form-control @error('location')is-invalid @enderror" placeholder="@lang('layout.location')">
                        </div>
                       
                    </div>
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <!-- <label class="control-label">@lang('layout.website')</label>
                            <input type="website" name="website" class="form-control @error('website')is-invalid @enderror" placeholder="@lang('layout.website')"value = "{{$warehouse->website}}"> -->
                        </div>
                       
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <!-- <label class="control-label">@lang('layout.phone')</label>
                            <input type="string" name="phone" class="form-control @error('phone')is-invalid @enderror" placeholder="@lang('layout.phone')" value = "{{$warehouse->phone}}"> -->
                        </div>
                       
                    </div>
                    
                </div>
                <div class="row">
                <div class="col-sm-6">
                        <div class="form-group">
                            <!-- <label class="control-label">@lang('layout.address')</label>
                            <textarea name="address" class="form-control">{{$warehouse->address}}</textarea> -->
                        </div>
                    </div>
                <div class="col-sm-6">
                        <div class="form-group">
                            <!-- <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control">{{$warehouse->description}}</textarea> -->
                        </div>
                    </div>
                </div>
                <div class="row">
                <div class="col-sm-6">
                        <div class="form-group">
                            <!-- <label class="control-label">@lang('layout.logo')</label>
                            <input type="file"name="logo" class="form-control" id="file"> -->
                        </div>
                    </div>
                    
                    
                </div>
              
                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{route('warehouses.index')}}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>




@endsection


@push('scripts')






@endpush