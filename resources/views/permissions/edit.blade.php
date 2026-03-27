@extends('layouts.admin')

@section('header', 'Manage Permissions — ' . $role->name)

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-primary">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-shield-alt mr-2"></i>Assign Permissions to <strong>{{ $role->name }}</strong></h3>
            </div>

            <form action="{{ route('permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="text-muted mb-0 small">Check the modules you want this role to access.</p>
                        <div>
                            <button type="button" id="selectAll" class="btn btn-sm btn-outline-secondary mr-1">
                                <i class="fas fa-check-square mr-1"></i>Select All
                            </button>
                            <button type="button" id="clearAll" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-square mr-1"></i>Clear All
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        @foreach($permissions as $permission)
                        <div class="col-md-4 col-6 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input
                                    type="checkbox"
                                    class="custom-control-input perm-checkbox"
                                    id="perm_{{ $permission->id }}"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                    {{ $role->slug === 'admin' ? 'checked disabled' : '' }}
                                >
                                <label class="custom-control-label font-weight-normal" for="perm_{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($role->slug === 'admin')
                    <div class="alert alert-warning mt-2 mb-0 py-2 small">
                        <i class="fas fa-info-circle mr-1"></i>
                        Admin role has all permissions by default and cannot be modified.
                    </div>
                    <!-- Hidden fields to submit all permissions for admin even though they are disabled -->
                    @foreach($permissions as $permission)
                        <input type="hidden" name="permissions[]" value="{{ $permission->id }}">
                    @endforeach
                    @endif

                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Roles
                    </a>
                    <button type="submit" class="btn btn-primary px-4" {{ $role->slug === 'admin' ? 'disabled' : '' }}>
                        <i class="fas fa-save mr-1"></i> Save Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('selectAll').addEventListener('click', function () {
        document.querySelectorAll('.perm-checkbox:not([disabled])').forEach(cb => cb.checked = true);
    });
    document.getElementById('clearAll').addEventListener('click', function () {
        document.querySelectorAll('.perm-checkbox:not([disabled])').forEach(cb => cb.checked = false);
    });
</script>
@endsection
