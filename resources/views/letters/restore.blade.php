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
                        <h5 class="text-muted">@lang('layout.??')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    @can('fileBackup-download')
                    <a href="{{ route('lett.download') }}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.Download')</a>
                    @endcan
                </div>
            </div>
            <hr>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('lett.restore') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @can('fileBackup-upload')
                <div class="form-group">
                    <label for="zip_file" style="font-size: 22px; font-weight:bold; color:red">@lang('layout.SelectZIPFileToRestore'):</label>
                    <input type="file" class="form-control-file" id="zip_file" name="zip_file" required>
                </div>
                
                @can('fileBackup-restore')
                <button type="submit" class="btn btn-primary">@lang('layout.Restore')</button>
                @endcan
                @endcan
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>


</script>

@endpush