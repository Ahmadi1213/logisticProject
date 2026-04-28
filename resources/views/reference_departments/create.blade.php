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
                        <h5 class="text-muted">@lang('layout.ReferenceDepartmentCreate')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('reference_departments.store')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                            <input type="text" name="name" class="form-control @error('name')is-invalid @enderror" placeholder="@lang('layout.Name')" value="{{ old('name') }}" autocomplete="off">
                        </div>
                        @error('name')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                    <!-- <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Number')</label>
                            <input type="text" name="number" class="form-control @error('number')is-invalid @enderror" placeholder="@lang('layout.Number')" value="{{ old('number') }}" autocomplete="off">
                        </div>
                        @error('number')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div> -->
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Address')</label>
                            <input type="text" name="address" class="form-control @error('address')is-invalid @enderror" placeholder="@lang('layout.Address')" value="{{ old('address') }}" autocomplete="off">
                        </div>
                        @error('address')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control @error('description')is-invalid @enderror" placeholder="@lang('layout.Description')">{{ old('description') }}</textarea>
                        </div>
                        @error('description')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{ route('reference_departments.index') }}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Additional JS if required -->
@endpush
