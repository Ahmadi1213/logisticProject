<section>

    <form action="{{ route('password.update') }}" method="post" id="app">
        @csrf
        @method('put')

        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label">@lang('layout.CurrentPassword')</label>
                    <input type="password" name="current_password" class="form-control">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label">@lang('layout.NewPassword')</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label class="control-label">@lang('layout.ConfirmPassword')</label>
                    <input type="password" name="password_confirmation" class="form-control">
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