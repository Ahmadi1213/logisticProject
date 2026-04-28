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
                        <h5 class="text-muted">@lang('layout.MessageEdit')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{ route('messages.update', $message->id) }}" method="post">
                @csrf
                @method('PUT') <!-- This is to set the HTTP method to PUT for the update action -->
                
                <div class="row">
                    <!-- Type Field -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Type')</label>
                            <select name="type" class="form-control @error('type')is-invalid @enderror">
                                <option value="">@lang('layout.SelectType')</option>
                                <option value="hadith" {{ old('type', $message->type) == 'hadith' ? 'selected' : '' }}>@lang('layout.Hadith')</option>
                                <option value="poetry" {{ old('type', $message->type) == 'poetry' ? 'selected' : '' }}>@lang('layout.Poetry')</option>
                                <option value="quote" {{ old('type', $message->type) == 'quote' ? 'selected' : '' }}>@lang('layout.Quote')</option>
                                <option value="other" {{ old('type', $message->type) == 'other' ? 'selected' : '' }}>@lang('layout.Other')</option>
                            </select>
                        </div>
                        @error('type')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Content Field -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Content')</label>
                            <textarea name="content" class="form-control @error('content')is-invalid @enderror" placeholder="@lang('layout.Content')">{{ old('content', $message->content) }}</textarea>
                        </div>
                        @error('content')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                </div>

                <div class="row">
                    <!-- Author Field -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Author')</label>
                            <input type="text" name="author" class="form-control @error('author')is-invalid @enderror" placeholder="@lang('layout.Author')" value="{{ old('author', $message->author) }}">
                        </div>
                        @error('author')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->

                    <!-- Source Field -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Source')</label>
                            <input type="text" name="source" class="form-control @error('source')is-invalid @enderror" placeholder="@lang('layout.Source')" value="{{ old('source', $message->source) }}">
                        </div>
                        @error('source')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                </div>

                <div class="row">
                    <!-- Translation Field -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Translation')</label>
                            <textarea name="translation" class="form-control @error('translation')is-invalid @enderror" placeholder="@lang('layout.Translation')">{{ old('translation', $message->translation) }}</textarea>
                        </div>
                        @error('translation')
                            <div class="error mt-2 text-danger">{{ $message }}</div>
                        @enderror
                    </div><!-- Col -->
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{ route('messages.index') }}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Add any necessary scripts here -->
@endpush
