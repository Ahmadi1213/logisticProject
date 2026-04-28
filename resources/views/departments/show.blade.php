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
                        <h5 class="text-muted">نمایش دیپارتمنت</h5>

                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">

                </div>
            </div>
            <hr>
             <?php
            $logo = null;
            if($department && $department->logo != null ){
                $logo = url("/uploads/".$department->logo);
 
            }else {
                $logo = asset('uploads/logo.png');

            }
            
            ?>

            <div class="table-responsive">
                <table class="table table-striped" >
                    <thead>
                        <tr>
                            <th>@lang('layout.No')</th>
                            <th>@lang('layout.Name')</th>
                            <th>@lang('layout.Email')</th>
                            <th>@lang('layout.Website')</th>
                            <th>@lang('layout.Address')</th>
                            <th>@lang('layout.Description')</th>
                            <th>@lang('layout.logo')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{$department->id}}</td>
                            <td>{{$department->name}}</td>
                            <td>{{$department->email}}</td>
                            <td>{{$department->website}}</td>
                            <td>{{$department->address}}</td>
                            <td>{{$department->description}}</td>
                             <td>
                                 <img src="{{$logo}}" alt="" >
                             </td>
                        </tr>

                    </tbody>
                  
                  
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
