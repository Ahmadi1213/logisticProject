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
                    <div>
                        <h5 class="text-muted">@lang('layout.ReferenceDepartmentList')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <a href="{{ route('reference_departments.create') }}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.AddNew')</a>
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                <table class="table table-striped" id="reference_department_table">
                    <thead>
                        <tr>
                            <th>@lang('layout.No')</th>
                            <th>@lang('layout.Name')</th>
                            <!-- <th>@lang('layout.Number')</th> -->
                            <th>@lang('layout.Address')</th>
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
            url: '{{ (App::isLocale("fa")) ? url("datatable/lang/fa/datatables.json") : url("datatable/lang/en/datatables.json") }}'
        }
    });

    $(document).ready(function() {
        if ($.fn.dataTable.isDataTable('#reference_department_table')) {
            $('#reference_department_table').DataTable().destroy();
        }

        var table = $('#reference_department_table').DataTable({
            ajax: "{{ route('reference_departments.index') }}",
            responsive: true,
            serverSide: true,
            scrollCollapse: true,
            paging: true,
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
                    name: 'reference_departments.id'
                },
                {
                    data: 'name',
                    name: 'reference_departments.name'
                },
                // {
                //     data: 'number',
                //     name: 'reference_departments.number'
                // },
                {
                    data: 'address',
                    name: 'reference_departments.address'
                },
                {
                    data: 'description',
                    name: 'reference_departments.description'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });

    @session("success")
    toastr.success("{{$value}}", "");
    @endsession
</script>
@endpush
