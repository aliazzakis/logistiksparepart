@extends('layouts.app')

@section('title', 'Driver Dashboard')

@section('content')
<style>
.driver-header { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%); border-radius: 1rem; padding: 2rem; margin-bottom: 1.5rem; position: relative; overflow: hidden; }
.driver-header::before { content: ''; position: absolute; top: -50%; right: -20%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
.driver-header::after { content: ''; position: absolute; bottom: -30%; left: -10%; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%; }
.driver-greeting { font-size: 1.75rem; font-weight: 700; color: white; margin-bottom: 0.5rem; position: relative; z-index: 1; }
.driver-subtitle { color: rgba(255,255,255,0.8); font-size: 1rem; position: relative; z-index: 1; }
.driver-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 1.5rem; position: relative; z-index: 1; }
.driver-stat { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 0.75rem; padding: 1rem; text-align: center; }
.driver-stat-value { font-size: 1.75rem; font-weight: 700; color: white; }
.driver-stat-label { font-size: 0.8rem; color: rgba(255,255,255,0.8); margin-top: 0.25rem; }
.job-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 1rem; padding: 1.25rem; margin-bottom: 1rem; transition: all 0.3s ease; position: relative; overflow: hidden; }
.job-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); border-color: var(--primary); }
.job-card.urgent { border-left: 4px solid #f59e0b; }
.job-card.active { border-left: 4px solid #06b6d4; }
.job-code { font-size: 1.1rem; font-weight: 700; color: var(--primary); }
.job-date { font-size: 0.85rem; color: var(--text-secondary); }
.job-route { background: var(--bg-dark); border-radius: 0.5rem; padding: 0.75rem; margin: 0.75rem 0; }
.job-customers { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem; }
.job-customer-badge { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 0.35rem 0.75rem; border-radius: 2rem; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.35rem; }
.job-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
.section-title { font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
.section-title i { color: var(--primary); }
.empty-state { text-align: center; padding: 3rem; color: var(--text-secondary); }
.empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.5; }
.history-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--bg-card); border-radius: 0.75rem; margin-bottom: 0.5rem; border: 1px solid var(--border-color); }
.history-icon { width: 45px; height: 45px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem; }
.history-info { flex: 1; }
.history-code { font-weight: 600; color: var(--text-primary); }
.history-meta { font-size: 0.8rem; color: var(--text-secondary); }
.history-distance { text-align: right; }
.history-km { font-weight: 600; color: var(--primary); font-size: 1.1rem; }
@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
.pulse { animation: pulse 2s infinite; }
</style>

<!-- Driver Header -->
<div class="driver-header">
    <div class="driver-greeting">
        <i class="fas fa-truck me-2"></i> Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 17 ? 'Siang' : 'Malam') }}, {{ $user->name }}!
    </div>
    <div class="driver-subtitle">
        @if($stats['active_count'] > 0)
            <span class="pulse">🔴</span> Kamu punya <strong>{{ $stats['active_count'] }} pengiriman</strong> yang harus diselesaikan
        @else
            ✅ Tidak ada pengiriman aktif saat ini
        @endif
    </div>
    
    <div class="driver-stats">
        <div class="driver-stat">
            <div class="driver-stat-value">{{ $stats['active_count'] }}</div>
            <div class="driver-stat-label"><i class="fas fa-clock"></i> Aktif</div>
        </div>
        <div class="driver-stat">
            <div class="driver-stat-value">{{ $stats['this_month'] }}</div>
            <div class="driver-stat-label"><i class="fas fa-calendar"></i> Bulan Ini</div>
        </div>
        <div class="driver-stat">
            <div class="driver-stat-value">{{ $stats['total_completed'] }}</div>
            <div class="driver-stat-label"><i class="fas fa-check-circle"></i> Total Selesai</div>
        </div>
        <div class="driver-stat">
            <div class="driver-stat-value">{{ number_format($stats['total_distance'], 0) }}</div>
            <div class="driver-stat-label"><i class="fas fa-road"></i> Total KM</div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Active Jobs -->
    <div class="col-7">
        <div class="section-title"><i class="fas fa-tasks"></i> Pengiriman Aktif</div>
        
        @forelse($activeJobs as $job)
            @php 
                $customers = $job->items->pluck('customer')->unique('id');
                $isUrgent = $job->status === 'pending';
            @endphp
            <div class="job-card {{ $isUrgent ? 'urgent' : 'active' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="job-code">{{ $job->kode }}</div>
                        <div class="job-date"><i class="fas fa-calendar me-1"></i> {{ $job->tanggal->format('d M Y') }}</div>
                    </div>
                    <span class="badge badge-{{ $job->status_badge }}" style="font-size: 0.85rem;">
                        {{ $job->status === 'pending' ? '⏳ Menunggu' : '🚛 Dalam Perjalanan' }}
                    </span>
                </div>
                
                <div class="job-route">
                    <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.5rem;">
                        <i class="fas fa-warehouse me-1"></i> Dari: <strong>{{ $job->depot->nama }}</strong>
                    </div>
                    <div style="font-size: 0.85rem;">
                        <i class="fas fa-road me-1 text-info"></i> {{ $job->total_jarak }} km · {{ floor($job->estimasi_waktu / 60) }} jam {{ $job->estimasi_waktu % 60 }} menit
                    </div>
                </div>
                
                <div style="font-size: 0.9rem; color: var(--text-secondary);">Tujuan:</div>
                <div class="job-customers">
                    @foreach($customers as $customer)
                        <span class="job-customer-badge"><i class="fas fa-user"></i> {{ $customer->nama }}</span>
                    @endforeach
                </div>
                
                <div class="job-actions">
                    <a href="{{ route('deliveries.show', $job) }}" class="btn btn-primary"><i class="fas fa-eye me-1"></i> Lihat Detail</a>
                    @if($job->status === 'pending')
                        <form action="{{ route('deliveries.status', $job) }}" method="POST" style="display: inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="in_progress">
                            <button type="submit" class="btn btn-info"><i class="fas fa-play me-1"></i> Mulai Kirim</button>
                        </form>
                    @else
                        <form action="{{ route('deliveries.status', $job) }}" method="POST" style="display: inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i> Selesai</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-coffee"></i>
                <div>Tidak ada pengiriman aktif</div>
                <small>Santai dulu, bos! ☕</small>
            </div>
        @endforelse
    </div>
    
    <!-- History -->
    <div class="col-5">
        <div class="section-title"><i class="fas fa-history"></i> Riwayat Selesai</div>
        
        @forelse($completedJobs as $job)
            @php $customerCount = $job->items->pluck('customer_id')->unique()->count(); @endphp
            <div class="history-item">
                <div class="history-icon"><i class="fas fa-check"></i></div>
                <div class="history-info">
                    <div class="history-code">{{ $job->kode }}</div>
                    <div class="history-meta">
                        <i class="fas fa-calendar me-1"></i> {{ $job->updated_at->format('d M Y') }} · 
                        <i class="fas fa-users me-1"></i> {{ $customerCount }} customer
                    </div>
                </div>
                <div class="history-distance">
                    <div class="history-km">{{ $job->total_jarak }} km</div>
                    <a href="{{ route('deliveries.show', $job) }}" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-truck-loading"></i>
                <div>Belum ada riwayat</div>
            </div>
        @endforelse
        
        @if($completedJobs->count() >= 10)
            <div class="text-center mt-2">
                <a href="{{ route('deliveries.index', ['status' => 'delivered']) }}" class="btn btn-secondary btn-sm">Lihat Semua Riwayat</a>
            </div>
        @endif
    </div>
</div>
@endsection
