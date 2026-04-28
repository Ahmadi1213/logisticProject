@extends('layout.app')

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
                <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>

                </div>
            </div>
            <hr>

            <div class="row">
                <div class="col-8">
                <div class="card mb-3">
                    <!-- <div class="card-header"></div> -->
                    <div class="card-body">

                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>@lang('layout.Number')</th>
                                    <th>@lang('layout.Name')</th>
                                    <th>@lang('layout.Date')</th>
                                    <td>@lang('layout.Size')</td>
                                    <!-- <th>@lang('layout.Hour')</th> -->
                                    <th>@lang('layout.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $count = 0; @endphp
                                @foreach($backups as $backup)
                                <tr>
                                    <td>{{ ++$count }}</td>
                                    <td>{{ $backup['name'] }}</td>
                                    <td>
                                        <!-- {{ \Carbon\Carbon::createFromTimestamp($backup['last_modified'])->format('Y-m-d') }} -->
                                        {{convertDate($backup['last_modified'])}}
                                    </td>
                                    <td>{{$backup['size']}}</td>
                                    <!-- <td>{{ \Carbon\Carbon::createFromTimestamp($backup['last_modified'])->format('H:i:s') }}</td> -->
                                    <td>
                                        <a href="{{ route('admin.backupdownload', ['file' => $backup['name']]) }}" title="@lang('layout.Download')" class="btn btn-primary">
                                            <i class="fa fa-download fa-md"></i>
                                            @lang('layout.Download')
                                        </a>
    
    
                                        <form action="{{ route('admin.backuprestore', ['file' => basename($backup['path'])]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-warning" onclick="return confirm('آیا مطمین هستید می‌خواهید این بک‌آپ را بازیابی کنید؟')">
                                                <i class="fa fa-rotate-left fa-md"></i> @lang('layout.Restore')
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.backupdelete', ['file' => basename($backup['path'])]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('@lang('layout.SureDelete')')">
                                                <i class="fa fa-trash fa-md"></i> @lang('layout.Delete')
                                            </button>
                                        </form>
                                    </td>
    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
                <div class="col-4">
                    <div class="card mb-3">
                        <form action="{{route('admin.createBackup')}}" method="post">
                            @csrf
                            <div class="card-header">
                                {{-- <h3 class="card-title">Data Table With Full Features</h3> --}}
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <lable> @lang('layout.GiveBackup') </labe>
                                    <input type="text" name="backup_name" class="form-control" placeholder="{{ $currentDateTime }}">
                                    <div class="mt-3">
                                        <input type="submit" class="btn btn-success" value="@lang('layout.GiveBackup')">
                                    </div>
                            </div>


                            <!-- /.card-body -->
                        </form>

                    </div>
                    <div class="card mb-3">
                        <form action="{{route('admin.uploadBackup')}}" method="post" enctype="multipart/form-data">
                            @csrf
                                <div class="card-header">
                                    {{-- <h3 class="card-title">Data Table With Full Features</h3> --}}
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <lable> @lang('layout.BackupUpload') </labe>
                                        <input type="file" name="backup_name" class="form-control" placeholder="{{ $currentDateTime }}">
                                        <div class="mt-3">
                                            <input type="submit" class="btn btn-primary" value="@lang('layout.Upload')">
                                        </div>
                                </div>


                                <!-- /.card-body -->
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @endsection


    @push('scripts')
    <script>
        @if(session('success'))
        toastr.success("{{ session('success') }}", "");
        @endif
    </script>
    @endpush