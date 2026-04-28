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
                        <h5 class="text-muted">@lang('layout.LetterEdit')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('letters.update', $letter->id)}}" method="post" enctype="multipart/form-data" id="app">
                @csrf
                @method('PUT') <!-- Important for update request -->
                <input type="hidden" name="path" value="uploads/litters">
                
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Number')</label>
                            <input type="text" name="number" value="{{ old('number', $letter->number) }}" class="form-control @error('number')is-invalid @enderror" placeholder="@lang('layout.Number')">
                        </div>
                        @error('number')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.LetterNumber')</label>
                            <input type="text" name="litter_number" class="form-control @error('litter_number')is-invalid @enderror" placeholder="@lang('layout.LetterNumber')" value="{{ old('litter_number', $letter->litter_number) }}" autocomplete="off">
                        </div>
                        @error('litter_number')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Type')</label>
                            <select name="type" class="form-control">
                                <option value="in" {{ old('type', $letter->type) == 'in' ? 'selected' : '' }}>@lang('layout.In')</option>
                                <option value="out" {{ old('type', $letter->type) == 'out' ? 'selected' : '' }}>@lang('layout.Out')</option>
                            </select>
                        </div>
                        @error('type')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Title')</label>
                            <input type="text" name="title" class="form-control @error('title')is-invalid @enderror" placeholder="@lang('layout.Title')" value="{{ old('title', $letter->title) }}">
                        </div>
                        @error('title')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Description')</label>
                            <textarea name="description" class="form-control @error('description')is-invalid @enderror" placeholder="@lang('layout.Description')">{{ old('description', $letter->description) }}</textarea>
                        </div>
                        @error('description')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.ReferenceDepartment')</label>
                            <v-select :options="referenceDepartment" label="name" v-model="selected_reference_epartment"></v-select>
                            <input type="hidden" name="reference_department_id" :value="(selected_reference_epartment==null)?null:selected_reference_epartment.id">
                        </div>
                        @error('reference_department_id')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Date')</label>
                            <input name="date" class="form-control date @error('date')is-invalid @enderror" value="{{ old('date', $letter->date) }}" autocomplete="off">
                        </div>
                        @error('date')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.QamaryDate')</label>
                            <input name="hijri_date" class="form-control  @error('date')is-invalid @enderror" value="{{ old('hijri_date',$letter->hijri_date) }}" autocomplete="off">
                        </div>
                        @error('hijri_date')
                        <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.File')</label>
                            <?php
                                $file = null;
                                if($letter && $letter->file!=null)
                                {
                                    $file =  $letter->file;
                                }
                            ?>

                            <div class="fileinput fileinput-new" data-provides="fileinput" style="border: 1px solid #d6caca;">
                                <div class="fileinput-new thumbnail" style="width: 60px; height: 60px;">
                                    <img src="{!!url('/uploads/litters/'.$file)!!}" alt=""> 

                                    <!-- <img src="{!! asset('storage/uploads/litters/' . $file) !!}" alt=""> -->
                                    <!-- <img src="{{ asset('storage/uploads/litters/' . $file) }}" alt=""> -->


                                    <!-- <img src="{!!url('/uploads/'.$file)!!}" alt=""/> -->

                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 100px; max-height: 75px;"></div>
                                <div>
                                    <span class="btn default btn-file">
                                        <span class="fileinput-new">@lang('layout.SelectFile')</span>
                                        <span class="fileinput-exists">@lang('layout.Change')</span>
                                        <input type="file" name="file">
                                        <input type="hidden" name="file1" value="{{(!$letter)?null:$letter->file}}">
                                    </span>
                                    <a href="javascript:;" class="btn default fileinput-exists" data-dismiss="fileinput">@lang('layout.Remove')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{ route('letters.index') }}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    Vue.component('v-select', VueSelect.VueSelect);

    var referenceDepartment = {!! $referenceDepartment !!};
    var selected_reference_epartment = {!!$selected_reference_epartment!!};
    new Vue({
        el: '#app',
        data: {
            selected_reference_epartment: selected_reference_epartment, // Pre-select the reference department
            referenceDepartment: referenceDepartment,
        }
    });
</script>
@endpush
