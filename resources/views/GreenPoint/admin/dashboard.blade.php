@extends('GreenPoint.admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <span class="gp-badge gp-badge-green mb-1"><i class="bx bxs-bolt"></i> Vận hành 9 tháng (36 tuần Học kỳ Xanh)</span>
            <h4 class="fw-bold mb-0">Báo cáo điều hành GREEN POINT</h4>
            <div class="small text-muted">Kỳ thi đua hiện tại: {{ $weekKey }} · Đã bàn giao 4 đợt pin (2.833 viên) cho đơn vị xử lý chất thải nguy hại</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('gp.admin.collections') }}" class="btn btn-gp btn-sm">
                <i class="bx bx-plus-circle me-1"></i> Tiếp nhận pin ({{ $pendingCollections }} chờ)
            </a>
            @if($user->isAdmin())
                <a href="{{ route('gp.admin.rewards') }}" class="btn btn-warning btn-sm fw-bold rounded-3">
                    <i class="bx bx-gift me-1"></i> Duyệt đổi quà ({{ $pendingRedemptions }})
                </a>
                <a href="{{ route('gp.admin.emulation') }}" class="btn btn-gp-class btn-sm">
                    <i class="bx bx-lock me-1"></i> Khóa sổ tuần
                </a>
            @endif
        </div>
    </div>

    {{-- 6 THẺ KPI ĐA SẮC MÀU --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-emerald h-100">
                <i class="bx bxs-battery-charging gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Pin hôm nay</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($batteryToday) }}</div>
                <div class="small opacity-85">Viên đã xác nhận</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-teal h-100">
                <i class="bx bx-calendar-week gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Pin tuần này</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($batteryWeek) }}</div>
                <div class="small opacity-85">Tuần {{ $weekKey }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-sky h-100">
                <i class="bx bx-layer gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Tổng hệ sinh thái</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($showcaseStats['batteries_collected']) }}</div>
                <div class="small opacity-85">{{ $showcaseStats['qualified_classes'] }}/{{ $showcaseStats['classes'] }} lớp đạt chuẩn</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-violet h-100">
                <i class="bx bxs-coin-stack gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Thành viên xanh</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($showcaseStats['total_users']) }}</div>
                <div class="small opacity-85">{{ number_format($showcaseStats['gp_issued']) }} GP lưu hành</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-amber h-100">
                <i class="bx bxs-gift gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">GP đã đổi quà</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($gpSpent) }}</div>
                <div class="small opacity-85">Đặc quyền thực tế</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-kpi gp-kpi-rose h-100">
                <i class="bx bxs-bell-ring gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Cần xử lý</div>
                <div class="fs-2 fw-bold my-1">{{ $pendingRedemptions + $pendingCollections }}</div>
                <div class="small opacity-85">{{ $pendingCollections }} pin · {{ $pendingRedemptions }} quà</div>
            </div>
        </div>
    </div>

    {{-- BIỂU ĐỒ CHART.JS 8 TUẦN & CƠ CẤU LOẠI PIN --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bx bx-line-chart text-success me-1"></i> Biểu đồ thu gom pin & GP cấp phát (12 tuần gần nhất / 5 tháng)</h6>
                    <span class="gp-badge gp-badge-green">Học kỳ Xanh</span>
                </div>
                <div style="height: 270px;">
                    <canvas id="weeklyTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="gp-card h-100">
                <h6 class="fw-bold mb-3"><i class="bx bxs-pie-chart-alt-2 text-primary me-1"></i> Cơ cấu pin theo chủng loại</h6>
                <div style="height: 210px;">
                    <canvas id="batteryTypeChart"></canvas>
                </div>
                <div class="mt-3 d-flex flex-column gap-1 small">
                    @foreach($batteryByType as $row)
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $row->battery_type }}</span>
                            <span class="text-muted">{{ number_format($row->total_qty) }} viên ({{ number_format($row->total_pts) }} GP)</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="gp-card mb-4">
                <h6 class="fw-bold mb-3"><i class="bx bxs-crown text-warning me-1"></i> Học sinh tích cực tiêu biểu</h6>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Học sinh</th><th>Lớp</th><th class="text-end">Số pin</th><th class="text-end">Số dư GP</th></tr>
                        </thead>
                        <tbody>
                            @foreach($topStudents as $st)
                                @php
                                    $stBg = method_exists($st, 'avatarColor') ? $st->avatarColor() : 'linear-gradient(135deg,#10b981,#047857)';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="gp-avatar gp-avatar-sm" style="background:{{ $stBg }};">{{ mb_strtoupper(mb_substr($st->name, 0, 1)) }}</span>
                                            <span class="fw-semibold">{{ $st->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="gp-badge gp-badge-blue">{{ $st->class_name ?: '—' }}</span></td>
                                    <td class="text-end fw-bold text-success">{{ number_format($st->total_batteries) }} viên</td>
                                    <td class="text-end fw-bold">{{ number_format($st->point) }} GP</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gp-card mb-4">
                <h6 class="fw-bold mb-3"><i class="bx bxs-trophy text-primary me-1"></i> Thi đua các lớp tuần {{ $weekKey }}</h6>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Lớp</th><th class="text-end">Green Class</th><th class="text-end">Thi đua dự kiến</th></tr>
                        </thead>
                        <tbody>
                            @foreach($topClasses as $cls)
                                @php $emu = \App\Models\SchoolClass::emulationScoreFor($cls->current_week_points); @endphp
                                <tr>
                                    <td class="fw-bold">Lớp {{ $cls->name }}</td>
                                    <td class="text-end fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</td>
                                    <td class="text-end">
                                        <span class="gp-badge {{ $emu >= 1 ? 'gp-badge-green' : ($emu > 0 ? 'gp-badge-blue' : 'gp-badge-gray') }}">
                                            +{{ number_format($emu, 1) }} đ
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="gp-card mt-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bx bx-shield-alt-2 text-success me-1"></i> Nhật ký vận hành & chống gian lận gần đây</h6>
            @if($user->isAdmin())
                <a href="{{ route('gp.admin.audit') }}" class="small fw-semibold text-success text-decoration-none">Xem toàn bộ →</a>
            @endif
        </div>
        <div class="row g-2 small">
            @forelse($recentAudits as $log)
                <div class="col-md-6">
                    <div class="p-2 px-3 rounded-3 border d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <strong>{{ $log->actor_name }}</strong>
                            <span class="gp-badge gp-badge-gray ms-1">{{ $log->action }}</span>
                            @if($log->note)<div class="text-muted text-truncate mt-1">{{ $log->note }}</div>@endif
                        </div>
                        <span class="text-muted text-nowrap">{{ $log->created_at->format('d/m H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted">Chưa có nhật ký.</div>
            @endforelse
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const trendData = @json($weeklyTrend);
    const typeData = @json($batteryByType);

    new Chart(document.getElementById('weeklyTrendChart'), {
        type: 'bar',
        data: {
            labels: trendData.map(x => x.label),
            datasets: [
                {
                    label: 'Số viên pin thu gom',
                    data: trendData.map(x => x.batteries),
                    backgroundColor: 'rgba(16, 185, 129, 0.82)',
                    borderRadius: 8,
                    order: 2
                },
                {
                    type: 'line',
                    label: 'Tổng GP cấp phát',
                    data: trendData.map(x => x.gp),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.15)',
                    borderWidth: 3,
                    tension: 0.35,
                    pointRadius: 4,
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('batteryTypeChart'), {
        type: 'doughnut',
        data: {
            labels: typeData.map(x => x.battery_type),
            datasets: [{
                data: typeData.map(x => Number(x.total_qty)),
                backgroundColor: ['#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6', '#f43f5e'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
        }
    });
</script>
@endsection
