@extends('GreenPoint.layout')

@section('content')
    <div class="gp-eco-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="gp-badge gp-badge-green px-3 py-2 mb-3">
                    <i class="bx bxs-trophy me-1"></i> Bảng vàng Hệ sinh thái · Tuần {{ $weekKey }}
                </span>
                <h1 class="fw-bold mb-2" style="color:var(--gp-forest);">Thi đua Green Class & Đại sứ Pin Xanh</h1>
                <p class="text-muted mb-3">
                    Ghi nhận đóng góp của <strong>{{ number_format($stats['total_users']) }} thành viên</strong> với <strong>{{ number_format($stats['batteries_collected']) }} viên pin</strong> đã thu hồi và <strong>{{ $stats['qualified_classes'] }}/{{ $stats['classes'] }} lớp đạt chuẩn</strong> cộng điểm thi đua tuần!
                </p>
                <div class="btn-group bg-white p-1 rounded-4 border shadow-sm">
                    <a href="{{ route('leaderboard.index', ['tab' => 'class']) }}" class="btn btn-sm rounded-3 fw-bold px-3 {{ $tab !== 'student' ? 'btn-gp-class' : 'btn-light border-0' }}">
                        <i class="bx bx-group me-1"></i> Tập thể lớp (Green Class)
                    </a>
                    <a href="{{ route('leaderboard.index', ['tab' => 'student']) }}" class="btn btn-sm rounded-3 fw-bold px-3 {{ $tab === 'student' ? 'btn-gp' : 'btn-light border-0' }}">
                        <i class="bx bx-crown me-1"></i> Cá nhân (Green Point)
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <img src="{{ asset('asset/image/3d/green-rewards.jpg') }}" alt="3D Vinh danh Thi đua" class="gp-3d-island" width="210" height="210" style="width:210px;height:210px;object-fit:contain;">
            </div>
        </div>
    </div>

    @if($tab !== 'student')
        {{-- BỤC VINH DANH TOP 3 TẬP THỂ LỚP --}}
        @if($classes->count() >= 3)
            <div class="row g-3 align-items-end mb-4">
                <div class="col-md-4 order-2 order-md-1">
                    @php
                        $c2 = $classes[1];
                        $c2Teacher = isset($c2->teacher) ? $c2->teacher?->name : ($c2->teacher_name ?? null);
                    @endphp
                    <div class="gp-podium gp-podium-2">
                        <div class="fs-2 mb-1">🥈</div>
                        <span class="gp-badge gp-badge-gray mb-2">Á quân Tuần</span>
                        <h4 class="fw-bold mb-1">Lớp {{ $c2->name }}</h4>
                        <div class="small text-muted mb-2">{{ $c2Teacher ?: 'Chi đoàn ' . $c2->name }}</div>
                        <div class="fs-3 fw-bold text-primary">{{ $c2->current_week_points }} đ</div>
                        <span class="gp-badge gp-badge-blue mt-1">+{{ number_format(\App\Models\SchoolClass::emulationScoreFor((int) $c2->current_week_points), 1) }} điểm thi đua</span>
                    </div>
                </div>
                <div class="col-md-4 order-1 order-md-2">
                    @php
                        $c1 = $classes[0];
                        $c1Teacher = isset($c1->teacher) ? $c1->teacher?->name : ($c1->teacher_name ?? null);
                    @endphp
                    <div class="gp-podium gp-podium-1 py-4">
                        <div class="gp-podium-crown mb-1">👑</div>
                        <div><span class="gp-badge gp-badge-amber mb-2">Quán quân Tuần {{ $weekKey }}</span></div>
                        <h3 class="fw-bold mb-1">Lớp {{ $c1->name }}</h3>
                        <div class="small text-muted mb-2">{{ $c1Teacher ?: 'Chi đoàn ' . $c1->name }}</div>
                        <div class="display-6 fw-bold text-warning">{{ $c1->current_week_points }} đ</div>
                        <span class="gp-badge gp-badge-green mt-2 fs-6">+{{ number_format(\App\Models\SchoolClass::emulationScoreFor((int) $c1->current_week_points), 1) }} điểm thi đua</span>
                    </div>
                </div>
                <div class="col-md-4 order-3">
                    @php
                        $c3 = $classes[2];
                        $c3Teacher = isset($c3->teacher) ? $c3->teacher?->name : ($c3->teacher_name ?? null);
                    @endphp
                    <div class="gp-podium gp-podium-3">
                        <div class="fs-2 mb-1">🥉</div>
                        <span class="gp-badge gp-badge-amber mb-2">Hạng Ba Tuần</span>
                        <h4 class="fw-bold mb-1">Lớp {{ $c3->name }}</h4>
                        <div class="small text-muted mb-2">{{ $c3Teacher ?: 'Chi đoàn ' . $c3->name }}</div>
                        <div class="fs-3 fw-bold" style="color:#c2410c;">{{ $c3->current_week_points }} đ</div>
                        <span class="gp-badge gp-badge-blue mt-1">+{{ number_format(\App\Models\SchoolClass::emulationScoreFor((int) $c3->current_week_points), 1) }} điểm thi đua</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Mốc quy đổi điểm thi đua --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3">
                    <div class="small text-muted">Dưới 50 điểm</div>
                    <div class="fs-4 fw-bold text-secondary">0 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3 border-info">
                    <div class="small text-muted">50 – 99 điểm</div>
                    <div class="fs-4 fw-bold" style="color:var(--gp-class);">+0,5 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3 border-primary">
                    <div class="small text-muted">100 – 199 điểm</div>
                    <div class="fs-4 fw-bold text-primary">+1,0 điểm</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="gp-card text-center py-3 border-success" style="background:#f0fdf4;">
                    <div class="small text-success fw-semibold">Từ 200 điểm trở lên</div>
                    <div class="fs-4 fw-bold text-success">+2,0 điểm</div>
                </div>
            </div>
        </div>

        <div class="gp-card mb-4">
            <h5 class="fw-bold mb-3"><i class="bx bx-bar-chart-alt-2 text-primary me-1"></i> Bảng xếp hạng các chi đoàn tuần hiện tại ({{ $weekKey }})</h5>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Lớp</th>
                            <th>GVCN / Phụ trách</th>
                            <th style="min-width:220px;">Tiến độ chinh phục mốc 200 điểm</th>
                            <th class="text-end">Điểm tuần</th>
                            <th class="text-end">Đạt chuẩn thi đua</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $idx => $cls)
                            @php
                                $pts = (int) $cls->current_week_points;
                                $pct = min(100, ($pts / 200) * 100);
                                $emu = \App\Models\SchoolClass::emulationScoreFor($pts);
                                $tName = isset($cls->teacher) ? $cls->teacher?->name : ($cls->teacher_name ?? null);
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                                </td>
                                <td class="fw-bold">Lớp {{ $cls->name }}</td>
                                <td class="small text-muted">{{ $tName ?: 'BCH Chi đoàn ' . $cls->name }}</td>
                                <td>
                                    <div class="gp-progress">
                                        <div class="gp-progress-bar {{ $emu >= 2 ? 'gp-progress-bar-amber' : 'gp-progress-bar-blue' }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold" style="color:var(--gp-class);">{{ $pts }} đ</td>
                                <td class="text-end">
                                    <span class="gp-badge {{ $emu >= 1 ? 'gp-badge-green' : ($emu > 0 ? 'gp-badge-blue' : 'gp-badge-gray') }}">
                                        {{ $emu > 0 ? 'Đạt (+' . number_format($emu, 1) . ' đ)' : 'Chưa đạt (0 đ)' }}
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
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bx bx-archive text-success me-1"></i> Lịch sử thi đua {{ $recentWeeks->count() }} tuần đã khóa sổ</h5>
                        <div class="small text-muted">Sổ lưu trữ minh bạch của Đoàn trường qua từng tuần học</div>
                    </div>
                    <form method="GET" action="{{ route('leaderboard.index') }}" class="d-flex gap-2">
                        <input type="hidden" name="tab" value="class">
                        <select name="week" class="form-select form-select-sm rounded-3 fw-semibold" onchange="this.form.submit()">
                            @foreach($recentWeeks as $wk)
                                <option value="{{ $wk }}" {{ $selectedWeek === $wk ? 'selected' : '' }}>Sổ tuần {{ $wk }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Hạng</th>
                                <th>Lớp</th>
                                <th class="text-end">Tổng điểm Green Class</th>
                                <th class="text-end">Điểm thi đua cộng</th>
                                <th class="text-center">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weekSummaries as $sIdx => $sum)
                                <tr>
                                    <td class="fw-bold">#{{ $sIdx + 1 }}</td>
                                    <td class="fw-bold">Lớp {{ $sum->class_name }}</td>
                                    <td class="text-end fw-semibold">{{ $sum->total_points }} điểm</td>
                                    <td class="text-end fw-bold text-success">+{{ number_format($sum->emulation_score, 1) }}</td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $sum->status === 'approved' ? 'gp-badge-green' : 'gp-badge-amber' }}">
                                            {{ $sum->status === 'approved' ? 'Đoàn trường đã duyệt' : 'Đã khóa sổ' }}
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
        {{-- BỤC VINH DANH TOP 3 CÁ NHÂN --}}
        @if($students->count() >= 3)
            @php
                $s1 = $students[0];
                $s2 = $students[1];
                $s3 = $students[2];
                $bg1 = method_exists($s1, 'avatarColor') ? $s1->avatarColor() : 'linear-gradient(135deg,#10b981,#047857)';
                $bg2 = method_exists($s2, 'avatarColor') ? $s2->avatarColor() : 'linear-gradient(135deg,#0ea5e9,#2563eb)';
                $bg3 = method_exists($s3, 'avatarColor') ? $s3->avatarColor() : 'linear-gradient(135deg,#f59e0b,#ea580c)';
                $rk1 = method_exists($s1, 'greenRank') ? $s1->greenRank() : ['name' => 'Đại sứ Môi trường', 'class' => 'gp-rank-purple', 'icon' => 'bx-crown'];
            @endphp
            <div class="row g-3 align-items-end mb-4">
                <div class="col-md-4 order-2 order-md-1">
                    <div class="gp-podium gp-podium-2">
                        <div class="fs-3 mb-2">🥈</div>
                        <span class="gp-avatar mx-auto mb-2" style="background:{{ $bg2 }};">{{ mb_strtoupper(mb_substr($s2->name, 0, 1)) }}</span>
                        <h5 class="fw-bold mb-0">{{ $s2->name }}</h5>
                        <div class="small text-muted mb-2">Lớp {{ $s2->class_name }} · {{ $s2->student_code ?? '' }}</div>
                        <div class="fs-4 fw-bold text-success">{{ number_format($s2->total_batteries) }} viên pin</div>
                        <div class="small fw-semibold text-muted">{{ number_format($s2->point) }} GP hiện có</div>
                    </div>
                </div>
                <div class="col-md-4 order-1 order-md-2">
                    <div class="gp-podium gp-podium-1 py-4">
                        <div class="gp-podium-crown mb-1">👑</div>
                        <span class="gp-avatar gp-avatar-lg mx-auto mb-2 border border-2 border-white" style="background:{{ $bg1 }};">{{ mb_strtoupper(mb_substr($s1->name, 0, 1)) }}</span>
                        <h4 class="fw-bold mb-0">{{ $s1->name }}</h4>
                        <div class="small text-muted mb-2">Lớp {{ $s1->class_name }} · {{ $s1->student_code ?? '' }}</div>
                        <span class="gp-rank-badge {{ $rk1['class'] }} mb-2"><i class="bx {{ $rk1['icon'] }}"></i> {{ $rk1['name'] }}</span>
                        <div class="fs-2 fw-bold text-success">{{ number_format($s1->total_batteries) }} viên pin</div>
                        <div class="small fw-bold text-dark">{{ number_format($s1->point) }} GP hiện có</div>
                    </div>
                </div>
                <div class="col-md-4 order-3">
                    <div class="gp-podium gp-podium-3">
                        <div class="fs-3 mb-2">🥉</div>
                        <span class="gp-avatar mx-auto mb-2" style="background:{{ $bg3 }};">{{ mb_strtoupper(mb_substr($s3->name, 0, 1)) }}</span>
                        <h5 class="fw-bold mb-0">{{ $s3->name }}</h5>
                        <div class="small text-muted mb-2">Lớp {{ $s3->class_name }} · {{ $s3->student_code ?? '' }}</div>
                        <div class="fs-4 fw-bold text-success">{{ number_format($s3->total_batteries) }} viên pin</div>
                        <div class="small fw-semibold text-muted">{{ number_format($s3->point) }} GP hiện có</div>
                    </div>
                </div>
            </div>
        @endif

        <div class="gp-card">
            <h5 class="fw-bold mb-3"><i class="bx bx-award text-success me-1"></i> Bảng vàng Đại sứ & Chiến binh Pin Xanh tiêu biểu</h5>
            <div class="table-responsive">
                <table class="gp-table">
                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Học sinh</th>
                            <th>Lớp</th>
                            <th>Danh hiệu</th>
                            <th class="text-end">Pin đã nộp</th>
                            <th class="text-end">Điểm Quiz</th>
                            <th class="text-end">Số dư GP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $idx => $st)
                            @php
                                $stBg = method_exists($st, 'avatarColor') ? $st->avatarColor() : 'linear-gradient(135deg,#10b981,#047857)';
                                $stRank = method_exists($st, 'greenRank')
                                    ? $st->greenRank()
                                    : ($st->total_batteries >= 200
                                        ? ['name' => 'Đại sứ Môi trường', 'class' => 'gp-rank-purple', 'icon' => 'bx-crown']
                                        : ['name' => 'Thủ lĩnh Xanh', 'class' => 'gp-rank-amber', 'icon' => 'bx-medal']);
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="gp-avatar gp-avatar-sm" style="background:{{ $stBg }};">
                                            {{ mb_strtoupper(mb_substr($st->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold">{{ $st->name }}</div>
                                            @if(!empty($st->student_code))<div class="small text-muted">{{ $st->student_code }}</div>@endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="gp-badge gp-badge-blue">Lớp {{ $st->class_name ?: '—' }}</span></td>
                                <td><span class="gp-rank-badge {{ $stRank['class'] }}" style="font-size:.7rem;padding:3px 10px;"><i class="bx {{ $stRank['icon'] }}"></i> {{ $stRank['name'] }}</span></td>
                                <td class="text-end fw-bold text-success">{{ number_format($st->total_batteries) }} viên</td>
                                <td class="text-end text-warning fw-semibold">{{ number_format($st->quiz_points ?? 0) }} GP</td>
                                <td class="text-end fw-bold">{{ number_format($st->point) }} GP</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
