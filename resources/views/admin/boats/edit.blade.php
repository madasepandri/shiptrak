@extends('admin.layout')

@section('title', 'Edit Kapal')

@section('content')
    <h1 class="page-title">Edit Kapal: {{ $boat->name }}</h1>

    <div class="card">
        <form action="{{ route('admin.boats.update', $boat) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="device_id">Device ID *</label>
                <input type="text" class="form-control" id="device_id" name="device_id"
                    value="{{ old('device_id', $boat->device_id) }}" required>
                @error('device_id')
                    <small style="color: var(--danger-color);">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Kapal *</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $boat->name) }}"
                    required>
                @error('name')
                    <small style="color: var(--danger-color);">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="owner">Pemilik *</label>
                <input type="text" class="form-control" id="owner" name="owner" value="{{ old('owner', $boat->owner) }}"
                    required>
                @error('owner')
                    <small style="color: var(--danger-color);">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="registration_number">Nomor Registrasi *</label>
                <input type="text" class="form-control" id="registration_number" name="registration_number"
                    value="{{ old('registration_number', $boat->registration_number) }}" required>
                @error('registration_number')
                    <small style="color: var(--danger-color);">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="is_active">Status</label>
                <select class="form-control" id="is_active" name="is_active">
                    <option value="1" {{ old('is_active', $boat->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active', $boat->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.boats.index') }}" class="btn"
                    style="background: var(--border-color); color: var(--text-primary);">Batal</a>
            </div>
        </form>
    </div>
@endsection