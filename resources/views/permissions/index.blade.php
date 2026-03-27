@extends('layouts.admin')

@section('header', 'Permission Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-shield-alt mr-2"></i>Role Permissions</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width:30%">Role</th>
                            <th>Assigned Permissions</th>
                            <th style="width:120px" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                        <tr>
                            <td>
                                <span class="badge badge-{{ $role->slug === 'admin' ? 'danger' : 'success' }} mr-2">
                                    {{ $role->name }}
                                </span>
                            </td>
                            <td>
                                @if($role->permissions->count() > 0)
                                    @foreach($role->permissions as $perm)
                                        <span class="badge badge-secondary mr-1 mb-1">{{ $perm->name }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">No permissions assigned</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('permissions.edit', $role->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit mr-1"></i> Manage
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
