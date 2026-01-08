@extends('admin.layout')

@section('title', 'Detail Kapal')

@section('content')
    <div class="d-flex justify-between align-center mb-3">
        <h1 class="page-title">Detail Kapal: {{ $boat->name }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.boats.edit', $boat) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.boats.index') }}" class="btn"
                style="background: var(--border-color); color: var(--text-primary);">Kembali</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card">
            <h2>Informasi Kapal</h2>
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">Device ID</td>
                    <td style="padding: 0.5rem 0;"><code>{{ $boat->device_id }}</code></td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">Nama Kapal</td>
                    <td style="padding: 0.5rem 0;">{{ $boat->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">Pemilik</td>
                    <td style="padding: 0.5rem 0;">{{ $boat->owner }}</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">No. Registrasi</td>
                    <td style="padding: 0.5rem 0;">{{ $boat->registration_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">Status</td>
                    <td style="padding: 0.5rem 0;">
                        @if($boat->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0; color: var(--text-secondary);">Dibuat</td>
                    <td style="padding: 0.5rem 0;">{{ $boat->created_at->format('d M Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Posisi Terbaru (10 Data Terakhir)</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Kecepatan</th>
                        <th>Heading</th>
                        <th>Satelit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($boat->positions()->latest('recorded_at')->limit(10)->get() as $position)
                        <tr>
                            <td>{{ $position->recorded_at->format('d M Y H:i:s') }}</td>
                            <td>{{ number_format($position->latitude, 6) }}°</td>
                            <td>{{ number_format($position->longitude, 6) }}°</td>
                            <td>{{ number_format($position->speed, 1) }} kn</td>
                            <td>{{ number_format($position->heading, 0) }}°</td>
                            <td>{{ $position->satellites }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">
                                <span class="text-muted">Belum ada data posisi</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Data Kemiringan Terbaru (10 Data Terakhir)</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Roll</th>
                        <th>Pitch</th>
                        <th>Yaw</th>
                        <th>Acc X</th>
                        <th>Acc Y</th>
                        <th>Acc Z</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($boat->tilts()->latest('recorded_at')->limit(10)->get() as $tilt)
                        <tr>
                            <td>{{ $tilt->recorded_at->format('d M Y H:i:s') }}</td>
                            <td>{{ number_format($tilt->roll, 2) }}°</td>
                            <td>{{ number_format($tilt->pitch, 2) }}°</td>
                            <td>{{ number_format($tilt->yaw, 2) }}°</td>
                            <td>{{ number_format($tilt->acc_x, 3) }}</td>
                            <td>{{ number_format($tilt->acc_y, 3) }}</td>
                            <td>{{ number_format($tilt->acc_z, 3) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem;">
                                <span class="text-muted">Belum ada data kemiringan</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection