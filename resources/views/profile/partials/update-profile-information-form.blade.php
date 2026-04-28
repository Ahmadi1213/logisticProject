<section>

    <form action="{{ route('profile.update') }}" method="post" id="app">
        @csrf
        @method('patch')
    
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label">@lang('layout.Name')</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control">
                </div>
            </div>
    
            <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label">@lang('layout.Email')</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" autocomplete="off">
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
</section>