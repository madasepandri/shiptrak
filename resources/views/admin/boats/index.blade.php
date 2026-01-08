@extends('admin.layout')

@section('title', 'Kelola Kapal')

@section('content')
    <div class="d-flex justify-between align-center mb-3">
        <h1 class="page-title">Kelola Kapal</h1>
        <a href="{{ route('admin.boats.create') }}" class="btn btn-primary">
            ➕ Tambah Kapal Baru
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Device ID</th>
                        <th>Nama Kapal</th>
                        <th>Pemilik</th>
                        <th>No. Registrasi</th>
                        <th>Status</th>
                        <th>Posisi Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($boats as $boat)
                        <tr>
                            <td><code>{{ $boat->device_id }}</code></td>
                            <td>{{ $boat->name }}</td>
                            <td>{{ $boat->owner }}</td>
                            <td>{{ $boat->registration_number }}</td>
                            <td>
                                @if($boat->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($boat->latestPosition)
                                    {{ $boat->latestPosition->recorded_at->diffForHumans() }}
                                @else
                                    <span class="text-muted">Belum ada data</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.boats.edit', $boat) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.boats.destroy', $boat) }}" method="POST"
                                        style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus kapal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem;">
                                <span class="text-muted">Belum ada data kapal</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($boats->hasPages())
            <div style="margin-top: 1rem;">
                {{ $boats->links() }}
            </div>
        @endif
    </div>
@endsection