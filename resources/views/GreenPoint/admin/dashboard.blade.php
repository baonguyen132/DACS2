@extends('GreenPoint.admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Báo cáo tổng quan GREEN POINT</h4>
            <div class="small text-muted">Tuần hiện tại: {{ $weekKey }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('gp.admin.collections') }}" class="btn btn-gp btn-sm"><i class="bx bx-plus"></i> Ghi nhận thu gom pin</a>
            @if($user->isAdmin())
                <a href="{{ route('gp.admin.emulation') }}" class="btn btn-gp-class btn-sm"><i class="bx bx-lock"></i> Khóa sổ thi đua tuần</a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">Pin hôm nay</div>
                <div class="gp-stat-value text-success">{{ number_format($batteryToday) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">Pin tuần này</div>
                <div class="gp-stat-value text-success">{{ number_format($batteryWeek) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">Pin tháng này</div>
                <div class="gp-stat-value text-dark">{{ number_format($batteryMonth) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">GP đã cấp</div>
                <div class="gp-stat-value text-primary">{{ number_format($gpIssued) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">GP đã đổi</div>
                <div class="gp-stat-value text-warning">{{ number_format($gpSpent) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="gp-card">
                <div class="gp-stat-label">Chờ duyệt đổi</div>
                <div class="gp-stat-value text-danger">{{ $pendingRedemptions }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="gp-card mb-4">
                <h6 class="fw-bold mb-3">Thống kê pin theo từng loại</h6>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Loại pin</th><th class="text-end">Số lượng</th><th class="text-end">Tổng GP</th></tr>
                        </thead>
                        <tbody>
                            @forelse($batteryByType as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->battery_type }}</td>
                                    <td class="text-end">{{ number_format($row->total_qty) }} viên</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($row->total_pts) }} GP</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Chưa có dữ liệu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="gp-card">
                <h6 class="fw-bold mb-3">Học sinh tích cực nhất</h6>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Học sinh</th><th>Lớp</th><th class="text-end">Số pin</th><th class="text-end">GP</th></tr>
                        </thead>
                        <tbody>
                            @foreach($topStudents as $st)
                                <tr>
                                    <td class="fw-semibold">{{ $st->name }}</td>
                                    <td>{{ $st->class_name ?: '—' }}</td>
                                    <td class="text-end fw-bold text-success">{{ $st->total_batteries }}</td>
                                    <td class="text-end">{{ $st->point }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gp-card mb-4">
                <h6 class="fw-bold mb-3">Bảng xếp hạng lớp tuần {{ $weekKey }}</h6>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Lớp</th><th class="text-end">Green Class</th><th class="text-end">Thi đua dự kiến</th></tr>
                        </thead>
                        <tbody>
                            @foreach($topClasses as $cls)
                                <tr>
                                    <td class="fw-bold">Lớp {{ $cls->name }}</td>
                                    <td class="text-end fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</td>
                                    <td class="text-end"><span class="gp-badge gp-badge-blue">+{{ number_format(\App\Models\SchoolClass::emulationScoreFor($cls->current_week_points), 1) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="gp-card">
                <h6 class="fw-bold mb-3">Nhật ký thao tác gần đây</h6>
                <div class="d-flex flex-column gap-2 small">
                    @forelse($recentAudits as $log)
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <div>
                                <strong>{{ $log->actor_name }}</strong>
                                <span class="text-muted">· {{ $log->action }}</span>
                                @if($log->note)<div class="text-muted">{{ $log->note }}</div>@endif
                            </div>
                            <span class="text-muted text-nowrap">{{ $log->created_at->format('d/m H:i') }}</span>
                        </div>
                    @empty
                        <div class="text-muted">Chưa có nhật ký.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

