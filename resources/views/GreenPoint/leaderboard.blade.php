@extends('GreenPoint.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <span class="gp-badge gp-badge-blue mb-2"><i class="bx bx-trophy"></i> Xếp hạng tuần {{ $weekKey }}</span>
            <h2 class="fw-bold mb-1">Bảng xếp hạng Green Class & Green Point</h2>
            <p class="text-muted mb-0">Điểm tập thể lớp được tính độc lập từ thứ Hai đến Chủ nhật (tối đa +2 điểm thi đua/tuần).</p>
        </div>
        <div class="btn-group bg-white p-1 rounded-3 border shadow-sm">
            <a href="{{ route('leaderboard.index', ['tab' => 'class']) }}" class="btn btn-sm rounded-2 fw-semibold {{ $tab !== 'student' ? 'btn-gp-class' : 'btn-light border-0' }}">
                <i class="bx bx-group me-1"></i> Tập thể lớp (Green Class)
            </a>
            <a href="{{ route('leaderboard.index', ['tab' => 'student']) }}" class="btn btn-sm rounded-2 fw-semibold {{ $tab === 'student' ? 'btn-gp' : 'btn-light border-0' }}">
                <i class="bx bx-user me-1"></i> Cá nhân (Green Point)
            </a>
        </div>
    </div>

    @if($tab !== 'student')
        {{-- Quy đổi điểm thi đua --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3">
                    <div class="small text-muted">Dưới 50 điểm</div>
                    <div class="fs-4 fw-bold text-secondary">0 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3">
                    <div class="small text-muted">50 – 99 điểm</div>
                    <div class="fs-4 fw-bold" style="color:var(--gp-class);">+0,5 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3">
                    <div class="small text-muted">100 – 199 điểm</div>
                    <div class="fs-4 fw-bold" style="color:var(--gp-class);">+1,0 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3">
                    <div class="small text-muted">Từ 200 điểm trở lên</div>
                    <div class="fs-4 fw-bold text-success">+2,0 điểm</div>
                </div>
            </div>
        </div>

        <div class="gp-card mb-4">
            <h5 class="fw-bold mb-3"><i class="bx bx-bar-chart-alt-2 text-primary me-1"></i> Bảng điểm Green Class tuần hiện tại ({{ $weekKey }})</h5>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Lớp</th>
                            <th>GVCN</th>
                            <th style="min-width:200px;">Tiến độ mốc 200 điểm</th>
                            <th class="text-end">Điểm tuần</th>
                            <th class="text-end">Thi đua dự kiến</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $idx => $cls)
                            @php
                                $pct = min(100, ($cls->current_week_points / 200) * 100);
                                $emu = \App\Models\SchoolClass::emulationScoreFor($cls->current_week_points);
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                                </td>
                                <td class="fw-bold">Lớp {{ $cls->name }}</td>
                                <td class="small text-muted">{{ $cls->teacher?->name ?? 'Chưa phân công' }}</td>
                                <td>
                                    <div class="gp-progress">
                                        <div class="gp-progress-bar gp-progress-bar-blue" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</td>
                                <td class="text-end">
                                    <span class="gp-badge {{ $emu >= 1 ? 'gp-badge-green' : ($emu > 0 ? 'gp-badge-blue' : 'gp-badge-gray') }}">
                                        +{{ number_format($emu, 1) }} điểm
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($recentWeeks->isNotEmpty())
            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0"><i class="bx bx-archive text-secondary me-1"></i> Lịch sử các tuần đã khóa sổ</h5>
                    <form method="GET" action="{{ route('leaderboard.index') }}" class="d-flex gap-2">
                        <input type="hidden" name="tab" value="class">
                        <select name="week" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            @foreach($recentWeeks as $wk)
                                <option value="{{ $wk }}" {{ $selectedWeek === $wk ? 'selected' : '' }}>Tuần {{ $wk }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Lớp</th>
                                <th class="text-end">Tổng điểm Green Class</th>
                                <th class="text-end">Điểm thi đua cộng</th>
                                <th class="text-center">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weekSummaries as $sum)
                                <tr>
                                    <td class="fw-bold">Lớp {{ $sum->class_name }}</td>
                                    <td class="text-end fw-semibold">{{ $sum->total_points }} điểm</td>
                                    <td class="text-end fw-bold text-success">+{{ number_format($sum->emulation_score, 1) }}</td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $sum->status === 'approved' ? 'gp-badge-green' : 'gp-badge-amber' }}">
                                            {{ $sum->status === 'approved' ? 'Đã duyệt' : 'Đã khóa sổ' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        <div class="gp-card">
            <h5 class="fw-bold mb-3"><i class="bx bx-award text-success me-1"></i> Top học sinh tích cực thu gom pin</h5>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Học sinh</th>
                            <th>Lớp</th>
                            <th class="text-end">Pin đã thu gom</th>
                            <th class="text-end">Điểm Green Point</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $idx => $st)
                            <tr>
                                <td class="fw-bold">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $st->name }}</div>
                                    @if($st->student_code)<div class="small text-muted">{{ $st->student_code }}</div>@endif
                                </td>
                                <td><span class="gp-badge gp-badge-gray">{{ $st->class_name ?: '—' }}</span></td>
                                <td class="text-end fw-bold text-success">{{ number_format($st->total_batteries) }} viên</td>
                                <td class="text-end fw-bold">{{ number_format($st->point) }} GP</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

