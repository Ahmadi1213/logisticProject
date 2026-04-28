@extends('layout.app')

@push('styles')
@endpush

@section('content')

<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">@lang('layout.RoleEdit')</h5>
            <small class="text-muted float-end">
                <button type="button" class="btn btn-xs btn-danger waves-effect waves-light" onclick="window.history.back();">@lang('layout.Back')</button>
            </small>
        </div>
        <div class="card-body">
            <form action="{{ route('roles.update', $role->id) }}" method="post" class="row g-5">
                @csrf
                @method('PUT')
                <div class="col-12 mb-3 fv-plugins-icon-container">
                    <div class="form-floating form-floating-outline">
                        <label for="nameInput">@lang('layout.Name')</label>
                        <input type="text" name="name" id="nameInput" class="form-control" value="{{ old('name', $role->name) }}" autofocus autocomplete="off" tabindex="1" />
                    </div>
                </div>
                <div class="col-12">
                    <h5>@lang('layout.RolePermissions')</h5>
                    <!-- Permission table -->
                    <div class="table-responsive">
                        <table class="table table-flush-spacing">
                            <tbody>
                                <tr>
                                    <td class="text-nowrap fw-medium">@lang('layout.AdministratorAccess')<i class="ri-information-line" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="@lang('layout.FullAccessMsg')" data-bs-original-title="@lang('layout.FullAccessMsg')"></i></td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="selectAll">
                                                <label class="form-check-label" for="selectAll">
                                                    @lang('layout.SelectAll')
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                @foreach ($groupedPermissions as $category => $permissions)
                                <tr>
                                    <td class="text-nowrap fw-medium">{{ __('menu.' . $category) }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            @foreach ($permissions as $permission)
                                            <div class="form-check form-check-primary me-4 me-lg-12" style="border:1px solid black; padding:5px; margin:5px; border-radius:4px">
                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permission[{{$permission['name']}}]" value="{{$permission['id']}}" 
                                                id="customCheckPrimary" 
                                                @if(in_array($permission['id'], $rolePermissions)) checked @endif>
                                                <label class="form-check-label" for="customCheckPrimary">
                                                    {{ __('permission.'.ucfirst(str_replace('-', ' ', substr($permission['name'], strpos($permission['name'], '-') + 1)))) }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Permission table -->
                </div>
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary me-3" tabindex="3">@lang('layout.Save')</button>
                    <a href="{{route('roles.index')}}" type="button" class="btn btn-outline-secondary btn-reset" tabindex="4">@lang('layout.Close')</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function() {
        // Handle the Select All checkbox
        $('#selectAll').on('change', function() {
            // Check or uncheck all permission checkboxes when "Select All" is toggled
            $('.permission-checkbox').prop('checked', $(this).prop('checked'));
        });

        // Ensure Select All checkbox is updated based on individual checkboxes
        $('.permission-checkbox').on('change', function() {
            // If all checkboxes are checked, check the "Select All" box
            if ($('.permission-checkbox:checked').length === $('.permission-checkbox').length) {
                $('#selectAll').prop('checked', true);
            } else {
                $('#selectAll').prop('checked', false);
            }
        });
    });
</script>

@endpush
