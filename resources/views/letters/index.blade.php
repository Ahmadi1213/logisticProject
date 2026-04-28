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
                        <h5 class="text-muted">@lang('layout.LetterList')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    @can('letter-create')
                    <a href="{{ route('letters.create') }}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.AddNew')</a>
                    @endcan
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                <table class="table table-striped" id="letter_table">
                    <thead>
                        <tr>
                            <th>@lang('layout.Number')</th>
                            <th>@lang('layout.LetterNumber')</th>
                            <th>@lang('layout.Title')</th>
                            <th>@lang('layout.Description')</th>
                            <th>@lang('layout.Type')</th>
                            <!-- <th>@lang('layout.Status')</th> -->
                            <th>@lang('layout.Date')</th>
                            <th>@lang('layout.QamaryDate')</th>
                            <th>@lang('layout.ReferenceD')</th>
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
        if ($.fn.dataTable.isDataTable('#letter_table')) {
            $('#letter_table').DataTable().destroy();
        }

        var table = $('#letter_table').DataTable({
            ajax: "{{ route('letters.index') }}",  // Updated to the Letter route
            responsive: true,
            serverSide: true,
            scrollCollapse: true,
            paging: true,
            sort: true,
            order: [
                ["0", "ASC"]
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
            columns: [
                {
                    data: 'number',
                    name: 'letters.number'
                },
                {
                    data: 'litter_number',
                    name: 'letters.litter_number'
                },
                {
                    data: 'title',
                    name: 'letters.title'
                },
                {
                    data: 'description',
                    name: 'letters.description'
                },
                {
                    data: 'type',
                    name: 'letters.type'
                },
               
                // {
                //     data: 'status',
                //     name: 'letters.status'
                // },
                {
                    data: 'date',
                    name: 'letters.date'
                },
                {
                    data: 'hijri_date',
                    name: 'letters.hijri_date'
                },
                
                {
                    data: 'ref_department',
                    name: 'reference_departments.name'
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

   

    @if(session('success'))
        toastr.success("{{ session('success') }}", "");
        {{ session()->forget('success') }} // حذف پیام بعد از نمایش
    @endif

</script>





@endpush
