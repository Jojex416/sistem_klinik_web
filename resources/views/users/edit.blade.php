@extends('layouts.app')
@section('title', 'Edit User')
@section('content')

<div class="card" style="max-width:600px">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit User</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select">
                    <option value="admin"    {{ $user->role == 'admin'    ? 'selected' : '' }}>Admin</option>
                    <option value="dokter"   {{ $user->role == 'dokter'   ? 'selected' : '' }}>Dokter</option>
                    <option value="apoteker" {{ $user->role == 'apoteker' ? 'selected' : '' }}>Apoteker</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password Baru
                    <small class="text-muted fw-normal">(kosongkan jika tidak ingin ganti)</small>
                </label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection