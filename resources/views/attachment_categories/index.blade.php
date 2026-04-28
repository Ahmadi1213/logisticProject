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
                        <!-- <p class="text-muted tx-13">@lang('layout.AttachmentCategoryList')</p> -->
                        <h5 class="text-muted">@lang('layout.AttachmentCategoryList')</h5>

                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">


                    <!-- <a href="#" class="d-none d-sm-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-plus icon-lg text-muted" data-toggle="tooltip" title="" data-original-title="Add to contacts">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="8.5" cy="7" r="4"></circle>
                                            <line x1="20" y1="8" x2="20" y2="14"></line>
                                            <line x1="23" y1="11" x2="17" y2="11"></line>
                                        </svg>
                                    </a> -->

                    <a href="{{route('attachment_categories.create')}}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.AddNew')</a>
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                <table class="table table-striped" id="country_table">
                    <thead>
                        <tr>
                            <th>@lang('layout.No')</th>
                            <th>@lang('layout.Name')</th>
                            <th>@lang('layout.Description')</th>
                            <th>@lang('layout.Action')</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')





<script>
    $.extend(true, $.fn.dataTable.defaults, {
        "language": {
            url: '{{(App::isLocale("fa"))?url("datatable/lang/fa/datatables.json"):url("datatable/lang/en/datatables.json")}}'
        }
    });



    $(document).ready(function() {



        if ($.fn.dataTable.isDataTable('#country_table')) {
            $('#country_table').DataTable().destroy();
        }

        var table = $('#country_table').DataTable({
            ajax: "{{route('attachment_categories.index')}}",
            // processing: true,
            responsive: true,
            serverSide: true,
            scrollCollapse: true,
            paging: true,


            // pageLength: '',
            sort: true,
            order: [
                ["0", "DESC"]
            ],
            autoWidth: false,

            buttons: [{
                extend: 'excel',
                text: '',
                key: {
                    key: 'x',
                    altkey: true
                }
            }],

            columns: [{
                    data: 'id',
                    name: 'attachment_categories.id'
                },
                {
                    data: 'name',
                    name: 'attachment_categories.name'
                },
                {
                    data: 'description',
                    name: 'attachment_categories.description'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });

    });



    @session("success")
    // toastr.success("{{$value}}", "@lang('layout.Success')");
    toastr.success("{{$value}}", "");
    @endsession
</script>

@endpush