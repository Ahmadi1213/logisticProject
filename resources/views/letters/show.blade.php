@extends('layout.app')

@push('styles')
<!-- <link href="{{asset('datatable/bootstrap.min.css')}}" rel="stylesheet"> -->
<!-- <link href="{{asset('datatable/dataTables.bootstrap5.min.css')}}" rel="stylesheet"> -->
@endpush


@section('content')


<div class="card">
    <div class="card-body">
    <div class="d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-corner-up-left icon-lg ml-2 mr-n2 text-muted d-lg-none" id="backToChatList">
                        <polyline points="9 14 4 9 9 4"></polyline>
                        <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                    </svg>
                    <div>
                        <h5 class="text-muted">@lang('layout.LetterShow')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>

                </div>
            </div>

        <h4 class="text-center mb-3 mt-4">{{$letter->title}}</h4>
        <p class="text-muted text-center mb-4 pb-2">{{$letter->description}}</p>
        <div class="container">
            <div class="row">
                <div class="col-md-12 stretch-card grid-margin grid-margin-md-0">
                    <div class="card">
                        <div class="card-body">

                            <?php
                            $file = 'default_letter.png';
                            // dd($letter);
                            $path = "/uploads/litters";
                            if ($letter->file != null && $letter->file != '' && file_exists(public_path($path . '/' . $letter->file))) {
                                $file =  $letter->file;
                            }

                            // if ($letter && $letter->file != null) {
                            //     $file =  $letter->file;
                            // }
                            ?>

                            <h3 class="text-center font-weight-light">
                                <a href="{{url('/deispalyImage',$file)}}">
                                    <img src="{!!url('/uploads/litters/'.$file)!!}"  alt="" width="200" height="200">
                                </a>
                            </h3>
                            <p class="text-muted text-center mb-4 font-weight-light"></p>
                            <h6 class="text-muted text-center mb-4 font-weight-normal">{{$letter->ref_department}}</h6>


                            <table class="table " id="letter_table">
                                <thead>
                                    <tr>
                                        <th>@lang('layout.Number')</th>
                                        <th>@lang('layout.LetterNumber')</th>
                                        <th>@lang('layout.Type')</th>
                                        <th>@lang('layout.Date')</th>
                                        <th>@lang('layout.QamaryDate')</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{$letter->number}}</td>
                                        <td>{{$letter->litter_number}}</td>
                                        <td>{{__('layout.'.ucfirst($letter->type))}}</td>
                                        <td>{{convertDate($letter->date)}}</td>
                                        <td>{{$letter->hijri_date}}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- <button class="btn btn-primary d-block mx-auto mt-4">Star free trial</button> -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script>



</script>
@endpush