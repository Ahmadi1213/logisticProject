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
                    <a href="{{ route('letters.create') }}" class="btn btn-primary mb-1 mb-md-0">@lang('layout.AddNew')</a>
                </div>
            </div>
            <hr>

            <div class="row">
            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                    </div>
                    <div class="card-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>@lang('layout.Number')</th>
                                    <th>@lang('layout.Name')</th>
                                    <th>@lang('layout.Date')</th>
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

                <form action="{{route('admin.createBackup')}}" method="post">
                    @csrf
                    <div class="card mb-3">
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


            <form action="{{route('admin.uploadBackup')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card mb-3">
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


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">

            <div class="row">

            </div>

            <div class="row">


                <div class="col-md-9 mb-5 d-flex" style="gap: 20px;">


                    {{-- Use Dropdown bootstrap --}}

                </div>
                {{-- Use Dropdown bootstrap --}}
                {{-- search box div with button in left auto margin and right with flex start in this section of div class="col-md-12 that I have" --}}





            </div>




            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1> @lang('layout.BackupList') </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb {{ auth()->user()->direction == 'ltr' ? 'float-sm-right' : 'float-sm-left' }}" style="gap:10px;">

                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            {{--modal content complete with header  --}}
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <h5>
                                            <span class="text-dark" style="color: black !important"> @lang('layout.GiveReport')</span>
                                        </h5>

                                    </div>
                                    {{-- modal body --}}
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-5">
                                                {{-- input type radio with text label    --}}
                                                <div class="custom-control custom-radio">

                                                    <input type="radio" id="customRadio1" name="customRadio" class="custom-control-input">
                                                    <label class="custom-control-label" style="color: black !important" for="customRadio1"> @lang('layout.Excel')</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-5">
                                                <div class="custom-control custom-radio">

                                                    <input type="radio" id="customRadio2" name="customRadio" class="custom-control-input">
                                                    <label class="custom-control-label" style="color: black !important" for="customRadio2"> @lang('layout.Pdf')</label>
                                                </div>
                                            </div>
                                            {{--two input type date from date and to date in class col-md-6 --}}

                                            <div class="col-md-6 mb-3">
                                                {{-- input type date --}}
                                                <div class="input-group">
                                                    <label for=""> @lang('layout.FromDate') </label>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="color: black !important"><i class="fa fa-calendar"></i></span>
                                                    </div>
                                                    <input type="text" id="normal-example2" autocomplete="off" class="form-control" name="from_date" placeholder="">
                                                    <script type="text/javascript">
                                                        var dateFormat = 'shamsi'; // دریافت مقدار از هیلپر


                                                        $('#normal-example2').persianDatepicker({
                                                            format: 'YYYY/MM/DD',
                                                            initialValue: false,
                                                            autoClose: true,
                                                            // calendarType: 'persian'  // تنظیم تقویم به میلادی
                                                            calendarType: dateFormat === 'shamsi' ? 'persian' : 'gregorian',
                                                        });
                                                    </script>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                {{-- input type date --}}
                                                <div class="input-group">
                                                    <label for=""> @lang('layout.ToDate') </label>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="color: black !important"><i class="fa fa-calendar"></i></span>
                                                    </div>

                                                    <input type="text" id="normal-example1" autocomplete="off" class="form-control" name="from_date" placeholder="">
                                                    <script type="text/javascript">
                                                        var dateFormat = 'shamsi'; // دریافت مقدار از هیلپر


                                                        $('#normal-example1').persianDatepicker({
                                                            format: 'YYYY/MM/DD',
                                                            initialValue: false,
                                                            autoClose: true,
                                                            // calendarType: 'persian'  // تنظیم تقویم به میلادی
                                                            calendarType: dateFormat === 'shamsi' ? 'persian' : 'gregorian',
                                                        });
                                                    </script>
                                                </div>
                                                {{-- input type date --}}


                                            </div>
                                        </div>
                                        {{-- modal footer --}}
                                        <div class="modal-footer">

                                            <button type="submit" class="btn btn-primary"> @lang('layout.GiveReport') </button>
                                        </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                    </div>
                    <div class="card-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>@lang('layout.Number')</th>
                                    <th>@lang('layout.Name')</th>
                                    <th>@lang('layout.Date')</th>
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

                <form action="{{route('admin.createBackup')}}" method="post">
                    @csrf
                    <div class="card mb-3">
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


            <form action="{{route('admin.uploadBackup')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card mb-3">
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

        <!-- /.card -->
</div>
<!-- /.col -->
<!--    <div class="col-4 row d-flex justify-content-center">-->

<!--      <div class="col-md-10">-->
<!--          <lable> گرفتن بک اپ  </labe>-->
<!--      <input type="text" class="form-control">-->
<!--  </div>-->
<!--  <div class="col-md-10">-->
<!--      <input type="submit" class="btn btn-warning" value="گرفتن">-->
<!--  </div>-->

<!--</div>-->
</div>
<!-- /.row -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->



@endsection


@push('scripts')
<script>
    @if(session('success'))
    toastr.success("{{ session('success') }}", "");
    @endif
</script>
@endpush