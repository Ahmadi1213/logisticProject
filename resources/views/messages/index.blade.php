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
                        <h5 class="text-muted">@lang('layout.MessageList')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <a href="{{ route('messages.create') }}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.AddNew')</a>
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                <table class="table table-striped" id="message_table">
                    <thead>
                        <tr>
                            <th>@lang('layout.No')</th>
                            <th>@lang('layout.Type')</th>
                            <th>@lang('layout.Content')</th>
                            <th>@lang('layout.Author')</th>
                            <th>@lang('layout.Source')</th>
                            <th>@lang('layout.Translation')</th>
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
            url: '{{(App::isLocale("fa")) ? url("datatable/lang/fa/datatables.json") : url("datatable/lang/en/datatables.json")}}'
        }
    });

    $(document).ready(function() {
        if ($.fn.dataTable.isDataTable('#message_table')) {
            $('#message_table').DataTable().destroy();
        }

        var table = $('#message_table').DataTable({
            ajax: "{{ route('messages.index') }}",
            responsive: true,
            serverSide: true,
            scrollCollapse: true,
            paging: true,
            sort: true,
            order: [["0", "DESC"]],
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
                    data: 'id',
                    name: 'messages.id'
                },
                {
                    data: 'type',
                    name: 'messages.type'
                },
                {
                    data: 'content',
                    name: 'messages.content'
                },
                {
                    data: 'author',
                    name: 'messages.author'
                },
                {
                    data: 'source',
                    name: 'messages.source'
                },
                {
                    data: 'translation',
                    name: 'messages.translation',
                    render: function(data) {
                        // Provide a fallback if the translation is not available
                        return data ? data : '@lang("layout.NoTranslation")';
                    }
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
