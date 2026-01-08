@extends('admin.layout')

@section('title', 'Kapal Bahaya')

@section('content')
    <div class="d-flex justify-between align-center mb-3">
        <div>
            <h1 class="page-title">🚨 Kapal dengan Status Bahaya</h1>
            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">
                <span
                    style="display: inline-block; width: 8px; height: 8px; background: var(--danger-color); border-radius: 50%; animation: pulse 2s infinite;"></span>
                Auto-refresh setiap 2 detik
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn"
            style="background: var(--border-color); color: var(--text-primary);">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kapal</th>
                        <th>Posisi</th>
                        <th>Roll</th>
                        <th>Pitch</th>
                        <th>Kecepatan</th>
                        <th>Waktu Kejadian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($boats as $boat)
                        <tr style="background: rgba(239, 68, 68, 0.05);">
                            <td>
                                <strong>{{ $boat->name }}</strong><br>
                                <small class="text-muted">{{ $boat->registration_number }}</small>
                            </td>
                            <td>
                                @if($boat->latestPosition)
                                    {{ number_format($boat->latestPosition->latitude, 4) }}°<br>
                                    {{ number_format($boat->latestPosition->longitude, 4) }}°
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($boat->latestTilt)
                                    <span class="badge badge-danger">{{ number_format($boat->latestTilt->roll, 1) }}°</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($boat->latestTilt)
                                    <span class="badge badge-danger">{{ number_format($boat->latestTilt->pitch, 1) }}°</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($boat->latestPosition)
                                    {{ number_format($boat->latestPosition->speed, 1) }} kn
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($boat->latestTilt)
                                    {{ $boat->latestTilt->recorded_at->format('d M Y H:i:s') }}<br>
                                    <small class="text-muted">{{ $boat->latestTilt->recorded_at->diffForHumans() }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.boats.show', $boat) }}" class="btn btn-sm btn-danger">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem;">
                                <span class="text-muted">✅ Tidak ada kapal dengan status bahaya</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Auto-refresh page every 2 seconds
        setTimeout(function () {
            location.reload();
        }, 2000);
    </script>
@endsection