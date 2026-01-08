@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="admin-dashboard">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Dashboard Admin</h1>
            <div class="refresh-indicator">
                <div class="refresh-dot"></div>
                <span>Auto-refresh aktif • Update terakhir: <span id="last-refresh">-</span></span>
            </div>
        </div>

        <div class="stats-grid">
            <a href="{{ route('admin.boats.index') }}" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #0ea5e9, #06b6d4);">
                    🚢
                </div>
                <div class="stat-content">
                    <div class="stat-value" id="stat-total">{{ $totalBoats }}</div>
                    <div class="stat-label">Total Kapal</div>
                </div>
            </a>

            <a href="{{ route('admin.boats.index') }}" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #22c55e, #10b981);">
                    ✅
                </div>
                <div class="stat-content">
                    <div class="stat-value" id="stat-active">{{ $activeBoats }}</div>
                    <div class="stat-label">Kapal Aktif</div>
                </div>
            </a>

            <a href="{{ route('admin.boats.warnings') }}" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #f97316);">
                    ⚠️
                </div>
                <div class="stat-content">
                    <div class="stat-value" id="stat-warning">{{ $warningBoats }}</div>
                    <div class="stat-label">Peringatan</div>
                </div>
            </a>

            <a href="{{ route('admin.boats.dangers') }}" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    🚨
                </div>
                <div class="stat-content">
                    <div class="stat-value" id="stat-danger">{{ $dangerBoats }}</div>
                    <div class="stat-label">Bahaya</div>
                </div>
            </a>
        </div>

        <div class="card">
            <h2>Status Kapal Terkini</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kapal</th>
                            <th>Posisi Terakhir</th>
                            <th>Kecepatan</th>
                            <th>Status</th>
                            <th>Waktu Update</th>
                        </tr>
                    </thead>
                    <tbody id="boats-table-body">
                        @forelse($boats as $boat)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.boats.show', $boat) }}"
                                        style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        {{ $boat->name }}
                                    </a>
                                </td>
                                <td>
                                    @if($boat->latestPosition)
                                        {{ number_format($boat->latestPosition->latitude, 4) }}°,
                                        {{ number_format($boat->latestPosition->longitude, 4) }}°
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
                                    @if($boat->severity == 2)
                                        <span class="badge badge-danger">🚨 Bahaya</span>
                                    @elseif($boat->severity == 1)
                                        <span class="badge badge-warning">⚠️ Peringatan</span>
                                    @else
                                        <span class="badge badge-success">✅ Aman</span>
                                    @endif
                                </td>
                                <td>
                                    @if($boat->latestPosition)
                                        {{ $boat->latestPosition->recorded_at->diffForHumans() }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem;">
                                    <span class="text-muted">Belum ada data kapal aktif</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .stat-card {
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(14, 165, 233, 0.2);
        }

        .refresh-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .refresh-dot {
            width: 8px;
            height: 8px;
            background: var(--success-color);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .updating {
            opacity: 0.7;
            transition: opacity 0.2s;
        }
    </style>

    <script>
        // Auto-refresh every 2 seconds
        const REFRESH_INTERVAL = 2000;

        function fetchDashboardData() {
            fetch('{{ route("admin.dashboard.data") }}')
                .then(response => response.json())
                .then(data => {
                    updateDashboard(data);
                    updateLastRefreshTime();
                })
                .catch(error => {
                    console.error('Error fetching dashboard data:', error);
                });
        }

        function updateDashboard(data) {
            // Update stat cards
            document.getElementById('stat-total').textContent = data.totalBoats;
            document.getElementById('stat-active').textContent = data.activeBoats;
            document.getElementById('stat-warning').textContent = data.warningBoats;
            document.getElementById('stat-danger').textContent = data.dangerBoats;

            // Update table
            const tbody = document.getElementById('boats-table-body');
            if (data.boats.length === 0) {
                tbody.innerHTML = `
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem;">
                                    <span class="text-muted">Belum ada data kapal aktif</span>
                                </td>
                            </tr>
                        `;
            } else {
                tbody.innerHTML = data.boats.map(boat => `
                            <tr>
                                <td>
                                    <a href="/admin/boats/${boat.id}" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        ${boat.name}
                                    </a>
                                </td>
                                <td>${boat.position || '<span class="text-muted">-</span>'}</td>
                                <td>${boat.speed || '<span class="text-muted">-</span>'}</td>
                                <td>${boat.statusBadge}</td>
                                <td>${boat.lastUpdate || '<span class="text-muted">-</span>'}</td>
                            </tr>
                        `).join('');
            }
        }

        function updateLastRefreshTime() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('last-refresh').textContent = timeStr;
        }

        // Start auto-refresh
        document.addEventListener('DOMContentLoaded', function () {
            updateLastRefreshTime();
            setInterval(fetchDashboardData, REFRESH_INTERVAL);
        });
    </script>
@endsection