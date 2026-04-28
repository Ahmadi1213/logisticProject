@extends('layout.app')

@push('styles')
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
                    <div>
                        <h5 class="text-muted">ثبت دیپارتمنت</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('departments.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                  <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                           <select name="faculty_id" id="">
                            <option value="">پوهنحی ر انتخاب نمایید.</option>
                            @foreach($faculties as $faculty)
                            <option value="{{$faculty->id}}">{{$faculty->name}}</option>

                            @endforeach
                           </select>
                        </div>
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                            <input type="text" name="name" class="form-control" placeholder="@lang('layout.Name')" autocomplete="off">
                        </div>
                    </div>

                     <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Email')</label>
                            <input type="email" name="email" class="form-control" placeholder="@lang('layout.Email')" autocomplete="off">
                        </div>
                    </div>
                    
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Website')</label>
                            <input type="text" name="website" class="form-control" placeholder="@lang('layout.Website')" autocomplete="off">
                        </div>
                    </div>

                     <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Phone')</label>
                            <input type="text" name="phone" class="form-control" placeholder="@lang('layout.Phone')" autocomplete="off">
                        </div>
                    </div>
                    
                </div>

                <div class="row">
                     <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Address')</label>
                            <textarea name="address" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Logo')</label>
                            <input type="file" name="logo" class="form-control" id="file">

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{route('departments.index')}}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection


@push('scripts')
@endpush