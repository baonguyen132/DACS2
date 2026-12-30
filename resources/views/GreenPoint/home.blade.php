@extends('GreenPoint.layout')

@section('content')
    @php
        $maxMonthlyBat = max(1, collect($monthlyTrend)->max('batteries') ?: 1);
    @endphp

    {{-- HERO HỆ SINH THÁI TRƯỜNG HỌC XANH 3D --}}
    <section class="gp-eco-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="gp-badge gp-badge-green px-3 py-2">
                        <span class="gp-live-dot me-1"></span> Hệ sinh thái vận hành {{ $stats['months_active'] }} tháng ({{ $stats['weeks_active'] }} tuần)
                    </span>
                    <span class="gp-badge gp-badge-blue px-3 py-2">
                        <i class="bx bx-check-shield"></i> Đã bàn giao {{ $stats['handover_batches'] }} đợt xử lý an toàn
                    </span>
                </div>

                @auth
                    @php
                        $rank = $user->greenRank();
                        $rankPct = min(100, (int) round((($user->total_batteries ?? 0) / max(1, $rank['next'])) * 100));
                    @endphp
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="gp-avatar gp-avatar-lg" style="background:{{ $user->avatarColor() }};">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div>
                            <div class="mb-1">
                                <span class="gp-rank-badge {{ $rank['class'] }}">
                                    <i class="bx {{ $rank['icon'] }}"></i> {{ $rank['name'] }}
                                </span>
                            </div>
                            <h1 class="mb-0" style="font-weight:800;font-size:1.95rem;color:var(--gp-forest);">
                                Chào {{ $user->name }}!
                            </h1>
                            <div class="small text-muted fw-semibold">
                                {{ $user->roleLabel() }}
                                @if($user->class_name) · Lớp <strong>{{ $user->class_name }}</strong> @endif
                                @if($user->student_code) · Mã HS: <strong>{{ $user->student_code }}</strong> @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-4 bg-white border mb-3 shadow-sm">
                        <div class="row align-items-center g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted fw-semibold">Số dư Green Point khả dụng</div>
                                <div class="fs-2 fw-bold text-success lh-1 my-1">{{ number_format($user->point) }} <span class="fs-6">GP</span></div>
                                <div class="small text-muted">
                                    Pin: <strong>+{{ $user->battery_points }}</strong> · Quiz: <strong>+{{ $user->quiz_points }}</strong> · HĐ: <strong>+{{ $user->activity_points }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6 border-start-sm">
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span>Đã nộp {{ number_format($user->total_batteries) }} viên pin</span>
                                    <span class="text-success">Mốc {{ $rank['next'] }}</span>
                                </div>
                                <div class="gp-progress mb-2">
                                    <div class="gp-progress-bar" style="width:{{ $rankPct }}%;"></div>
                                </div>
                                <div class="small text-muted">
                                    Green Class lớp {{ $user->class_name ?? '—' }}:
                                    <strong class="text-primary">{{ $userClass ? $userClass->current_week_points : 0 }} đ</strong>
                                    ({{ $affordableRewardsCount }} đặc quyền đủ điểm đổi)
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <h1 class="display-5 mb-3" style="font-weight:800;line-height:1.14;color:var(--gp-forest);">
                        Hệ sinh thái <span class="text-success">Pin Xanh</span>,<br>Đặc quyền thật học đường.
                    </h1>
                    <p class="fs-6 text-muted mb-4" style="max-width:560px;">
                        Nền tảng thu hồi pin cũ an toàn, thử thách trí tuệ môi trường <strong>GREEN QUIZ</strong> hằng tuần và thi đua tập thể <strong>Green Class</strong> với hơn <strong>{{ number_format($stats['total_users']) }} thành viên</strong> đồng hành suốt năm học.
                    </p>
                @endauth

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('collection.index') }}" class="btn btn-gp px-4 py-2">
                        <i class="bx bxs-battery-charging me-1"></i> Thu gom pin
                    </a>
                    <a href="{{ route('quiz.index') }}" class="btn btn-warning text-dark fw-bold rounded-3 px-4 py-2 shadow-sm">
                        <i class="bx bx-brain me-1"></i> Thử thách GREEN QUIZ
                    </a>
                    <a href="{{ route('rewards.index') }}" class="btn btn-gp-outline px-4 py-2">
                        <i class="bx bx-gift me-1"></i> Kho đặc quyền
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="gp-3d-stage flex-column">
                    <span class="gp-float-chip gp-float-chip-1">
                        <i class="bx bxs-tree text-success fs-5"></i>
                        <span>Tương đương <strong>+{{ number_format($stats['trees_equivalent']) }} cây xanh</strong></span>
                    </span>

                    <div id="gpHero3DCanvas" class="gp-webgl-canvas" style="width:100%;height:390px;overflow:hidden;" title="Kéo chuột hoặc chạm để xoay đảo sinh thái 3D">
                        <img src="{{ asset('asset/image/3d/eco-island.jpg') }}" alt="Hệ sinh thái Trường học Xanh 3D" class="gp-3d-island" style="max-width:340px;max-height:340px;object-fit:contain;">
                    </div>

                    <span class="gp-3d-hint">
                        <i class="bx bx-cube-alt text-success"></i> Kéo chuột để xoay Đảo Trường Học Xanh 3D (Three.js)
                    </span>

                    <span class="gp-float-chip gp-float-chip-2">
                        <i class="bx bxs-droplet text-info fs-5"></i>
                        <span>Bảo vệ <strong>{{ number_format($stats['water_saved_m3']) }}m³</strong> nước sạch</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 THỐNG KÊ HỆ SINH THÁI TOÀN TRƯỜNG (LUÔN HIỂN THỊ SỐ LIỆU DÀI HẠN ẤN TƯỢNG) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="gp-eco-stat-card">
                <span class="gp-eco-stat-bar" style="background:linear-gradient(180deg,#22c55e,#059669);"></span>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Tổng pin đã thu hồi</span>
                    <span class="gp-icon-box gp-icon-green" style="width:40px;height:40px;font-size:1.25rem;"><i class="bx bxs-battery-charging"></i></span>
                </div>
                <div class="fs-2 fw-bold text-success lh-1 mb-1">{{ number_format($stats['batteries_collected']) }}</div>
                <div class="small text-muted">
                    <strong class="text-dark">{{ number_format($stats['weight_kg'], 1) }} kg</strong> pin đã tách khỏi rác sinh hoạt
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-eco-stat-card">
                <span class="gp-eco-stat-bar" style="background:linear-gradient(180deg,#38bdf8,#2563eb);"></span>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Thành viên tham gia</span>
                    <span class="gp-icon-box gp-icon-blue" style="width:40px;height:40px;font-size:1.25rem;"><i class="bx bxs-user-check"></i></span>
                </div>
                <div class="fs-2 fw-bold text-primary lh-1 mb-1">{{ number_format($stats['total_users']) }}</div>
                <div class="small text-muted">
                    <strong class="text-dark">{{ number_format($stats['students']) }}</strong> học sinh & GVCN toàn trường
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-eco-stat-card">
                <span class="gp-eco-stat-bar" style="background:linear-gradient(180deg,#fbbf24,#ea580c);"></span>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Lớp đạt chuẩn thi đua</span>
                    <span class="gp-icon-box gp-icon-amber" style="width:40px;height:40px;font-size:1.25rem;"><i class="bx bxs-trophy"></i></span>
                </div>
                <div class="fs-2 fw-bold text-warning lh-1 mb-1">{{ $stats['qualified_classes'] }}<span class="fs-5 text-muted">/{{ $stats['classes'] }}</span></div>
                <div class="small text-muted">
                    <strong class="text-success">{{ $stats['qualified_rate'] }}%</strong> tập thể lớp đạt mốc cộng điểm tuần
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-eco-stat-card">
                <span class="gp-eco-stat-bar" style="background:linear-gradient(180deg,#a78bfa,#7c3aed);"></span>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Đặc quyền & Lượt Quiz</span>
                    <span class="gp-icon-box gp-icon-violet" style="width:40px;height:40px;font-size:1.25rem;"><i class="bx bxs-gift"></i></span>
                </div>
                <div class="fs-2 fw-bold lh-1 mb-1" style="color:var(--gp-violet);">{{ number_format($stats['redemptions_done']) }}</div>
                <div class="small text-muted">
                    đặc quyền đã trao · <strong class="text-dark">{{ number_format($stats['quiz_turns']) }}</strong> lượt Quiz
                </div>
            </div>
        </div>
    </div>

    {{-- 4 PHÂN KHU 3D MINH HỌA SINH ĐỘNG --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('collection.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-green">
                <div class="gp-feature-art" style="height:148px;overflow:hidden;">
                    <span class="gp-badge gp-badge-green gp-feature-badge">+2 đến +5 GP</span>
                    <img src="{{ asset('asset/image/3d/battery-recycle.svg') }}" alt="3D Thu gom pin" width="126" height="126" style="width:126px;height:126px;object-fit:contain;">
                </div>
                <h5 class="fw-bold mb-0 mt-1">Trạm Thu gom Pin</h5>
                <p class="small text-muted mb-0">Nộp pin AA, AAA, cúc áo, pin điện thoại — ghi điểm kép cho cá nhân & tập thể lớp.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('quiz.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-amber">
                <div class="gp-feature-art" style="height:148px;overflow:hidden;">
                    <span class="gp-badge gp-badge-amber gp-feature-badge">Tối đa +20 GP</span>
                    <img src="{{ asset('asset/image/3d/green-quiz.jpg') }}" alt="3D Green Quiz" width="126" height="126" style="width:126px;height:126px;object-fit:contain;">
                </div>
                <h5 class="fw-bold mb-0 mt-1">GREEN QUIZ</h5>
                <p class="small text-muted mb-0">Thử thách 10 câu kiến thức an toàn pin & hệ sinh thái mỗi tuần.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('rewards.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-red">
                <div class="gp-feature-art" style="height:148px;overflow:hidden;">
                    <span class="gp-badge gp-badge-violet gp-feature-badge">20 – 150 GP</span>
                    <img src="{{ asset('asset/image/3d/green-rewards.jpg') }}" alt="3D Đặc quyền xanh" width="126" height="126" style="width:126px;height:126px;object-fit:contain;">
                </div>
                <h5 class="fw-bold mb-0 mt-1">Đặc quyền Xanh</h5>
                <p class="small text-muted mb-0">Đổi điểm GP nhận sách thư viện, giấy chứng nhận, dã ngoại sinh thái...</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('leaderboard.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-blue">
                <div class="gp-feature-art" style="height:148px;overflow:hidden;">
                    <span class="gp-badge gp-badge-blue gp-feature-badge">+2,0 đ thi đua</span>
                    <img src="{{ asset('asset/image/3d/eco-island.jpg') }}" alt="3D Thi đua lớp" width="126" height="126" style="width:126px;height:126px;object-fit:contain;">
                </div>
                <h5 class="fw-bold mb-0 mt-1">Bảng vàng Thi đua</h5>
                <p class="small text-muted mb-0">Xếp hạng {{ $stats['classes'] }} chi đoàn Green Class và vinh danh Đại sứ Môi trường.</p>
            </a>
        </div>
    </div>

    {{-- TÁC ĐỘNG SINH THÁI TOÀN TRƯỜNG --}}
    <section class="gp-forest-banner mb-4">
        <div class="row g-3 align-items-center position-relative" style="z-index:1;">
            <div class="col-lg-5">
                <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-1 mb-2">
                    <i class="bx bx-world me-1"></i> Dấu ấn Sinh thái Xanh
                </span>
                <h4 class="fw-bold mb-1">Mỗi viên pin thu hồi – Một mầm sống được giữ gìn</h4>
                <p class="small opacity-90 mb-0">
                    Một viên pin tiểu bị chôn lấp có thể làm ô nhiễm 1m³ đất và 400 lít nước trong 50 năm. Đây là thành quả chung của toàn trường:
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-2 text-center">
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);">
                            <div class="fs-4 fw-bold text-warning">{{ number_format($stats['soil_saved_m3']) }}m³</div>
                            <div class="small opacity-90">Đất sạch an toàn</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);">
                            <div class="fs-4 fw-bold text-info">{{ number_format($stats['water_saved_m3']) }}m³</div>
                            <div class="small opacity-90">Nước ngầm bảo vệ</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);">
                            <div class="fs-4 fw-bold text-light">{{ number_format($stats['weight_kg'], 0) }} kg</div>
                            <div class="small opacity-90">Kim loại thu hồi</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);">
                            <div class="fs-4 fw-bold" style="color:#86efac;">{{ number_format($stats['gp_issued']) }}</div>
                            <div class="small opacity-90">Tổng GP đã trao</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BIỂU ĐỒ 9 THÁNG VẬN HÀNH & CƠ CẤU CHỦNG LOẠI PIN --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div>
                        <span class="gp-badge gp-badge-green mb-1"><i class="bx bx-trending-up"></i> Thống kê xuyên suốt {{ $stats['months_active'] }} tháng</span>
                        <h5 class="fw-bold mb-0">Biểu đồ sản lượng pin thu hồi theo tháng</h5>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success fs-5">{{ number_format($stats['batteries_collected']) }} viên</div>
                        <div class="text-muted" style="font-size:.75rem;">Trung bình ~2.450 viên / tháng</div>
                    </div>
                </div>

                <div class="gp-bar-chart mt-3">
                    @foreach($monthlyTrend as $mt)
                        @php
                            $hPct = max(16, (int) round(($mt['batteries'] / $maxMonthlyBat) * 100));
                        @endphp
                        <div class="gp-bar-col" title="{{ $mt['label'] }}: {{ number_format($mt['batteries']) }} viên pin ({{ number_format($mt['gp']) }} GP)">
                            <div class="fw-bold text-success mb-1" style="font-size:.7rem;">{{ number_format($mt['batteries']) }}</div>
                            <div class="gp-bar-fill" style="height: {{ $hPct }}%;"></div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between gap-1 pt-2">
                    @foreach($monthlyTrend as $mt)
                        <div class="flex-fill text-center text-muted fw-semibold text-truncate" style="font-size:.73rem;">
                            {{ $mt['short'] }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 p-3 rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:linear-gradient(90deg,#ecfdf5,#e0f2fe);">
                    <div class="small text-dark">
                        <i class="bx bxs-leaf text-success me-1"></i>
                        Toàn bộ pin thu gom đã được phân loại và bàn giao định kỳ cho <strong>Đơn vị xử lý chất thải nguy hại</strong>.
                    </div>
                    <a href="{{ route('leaderboard.index') }}" class="btn btn-sm btn-gp py-1 px-3">Xem xếp hạng</a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bxs-pie-chart-alt-2 text-success me-1"></i> Thống kê theo loại pin</h5>
                <div class="d-flex flex-column gap-3">
                    @foreach($batteryBreakdown as $bd)
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold small d-flex align-items-center gap-2">
                                    <i class="bx {{ $bd['icon'] }} fs-5" style="color:{{ $bd['color'] }};"></i>
                                    {{ $bd['name'] }}
                                </span>
                                <span class="small">
                                    <strong class="text-dark">{{ number_format($bd['qty']) }}</strong>
                                    <span class="text-muted">({{ $bd['pct'] }}%)</span>
                                </span>
                            </div>
                            <div class="gp-progress" style="height:9px;">
                                <div style="height:100%;width:{{ min(100, $bd['pct'] * 1.8) }}%;background:{{ $bd['color'] }};border-radius:999px;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-3 border-top small text-muted">
                    <i class="bx bx-shield-quarter text-success me-1"></i>
                    Pin rò rỉ hoặc biến dạng được tách riêng vào thùng cách ly an toàn, không tính điểm để bảo vệ học sinh.
                </div>
            </div>
        </div>
    </div>

    {{-- BẢNG XẾP HẠNG LỚP, TOP HỌC SINH & HOẠT ĐỘNG TRỰC TIẾP --}}
    <div class="row g-4 mb-2">
        <div class="col-lg-4">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-trophy text-warning me-1"></i> Bảng xếp hạng Lớp</h5>
                    <a href="{{ route('leaderboard.index') }}" class="small fw-bold text-primary text-decoration-none">Tất cả →</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach($topClasses->take(6) as $idx => $cls)
                        @php
                            $pts = (int) ($cls->current_week_points ?? 0);
                            $pct = min(100, ($pts / 200) * 100);
                            $emu = \App\Models\SchoolClass::emulationScoreFor($pts);
                        @endphp
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="fw-bold small">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else <span class="text-muted">#{{ $idx + 1 }}</span> @endif
                                    <span class="ms-1">Lớp {{ $cls->name }}</span>
                                </div>
                                <div>
                                    <span class="fw-bold small" style="color:var(--gp-class);">{{ $pts }} đ</span>
                                    <span class="gp-badge {{ $emu >= 1 ? 'gp-badge-green' : ($emu > 0 ? 'gp-badge-blue' : 'gp-badge-gray') }} ms-1">+{{ number_format($emu, 1) }}</span>
                                </div>
                            </div>
                            <div class="gp-progress" style="height:8px;">
                                <div class="gp-progress-bar {{ $idx === 0 ? 'gp-progress-bar-amber' : 'gp-progress-bar-blue' }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-crown text-warning me-1"></i> Đại sứ Pin Xanh</h5>
                    <a href="{{ route('leaderboard.index', ['tab' => 'student']) }}" class="small fw-bold text-success text-decoration-none">Top 20 →</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @php
                        $ambAvatars = [
                            'linear-gradient(135deg,#f59e0b,#ea580c)',
                            'linear-gradient(135deg,#10b981,#047857)',
                            'linear-gradient(135deg,#0ea5e9,#2563eb)',
                            'linear-gradient(135deg,#8b5cf6,#6d28d9)',
                            'linear-gradient(135deg,#ec4899,#e11d48)',
                            'linear-gradient(135deg,#14b8a6,#0284c7)',
                        ];
                    @endphp
                    @foreach($topStudents->take(6) as $idx => $st)
                        @php
                            $avatarBg = method_exists($st, 'avatarColor') ? $st->avatarColor() : $ambAvatars[$idx % 6];
                        @endphp
                        <div class="p-2 px-3 rounded-4 border d-flex align-items-center gap-2">
                            <div class="fw-bold small" style="width:22px;">
                                @if($idx === 0) 👑 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                            </div>
                            <span class="gp-avatar gp-avatar-sm" style="background:{{ $avatarBg }};">
                                {{ mb_strtoupper(mb_substr($st->name, 0, 1)) }}
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold small text-truncate">{{ $st->name }}</div>
                                <div class="text-muted" style="font-size:.72rem;">Lớp {{ $st->class_name }} · {{ $st->student_code ?? '' }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success small">{{ number_format($st->total_batteries) }} pin</div>
                                <div class="text-muted" style="font-size:.7rem;">{{ number_format($st->point) }} GP</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><span class="gp-live-dot me-2"></span>Nhịp sống Xanh</h5>
                    <span class="gp-badge gp-badge-green">Trực tiếp</span>
                </div>
                <div class="d-flex flex-column gap-1">
                    @php
                        $fbAvatars = [
                            'linear-gradient(135deg,#10b981,#047857)',
                            'linear-gradient(135deg,#0ea5e9,#2563eb)',
                            'linear-gradient(135deg,#f59e0b,#ea580c)',
                            'linear-gradient(135deg,#8b5cf6,#6d28d9)',
                            'linear-gradient(135deg,#ec4899,#e11d48)',
                            'linear-gradient(135deg,#14b8a6,#0284c7)',
                        ];
                    @endphp
                    @if($liveFeed->isNotEmpty())
                        @foreach($liveFeed->take(6) as $item)
                            @php
                                $fUser = $item->user;
                                $badgeCls = match($item->source_type) {
                                    'battery' => 'gp-badge-green',
                                    'quiz' => 'gp-badge-amber',
                                    'reward' => 'gp-badge-red',
                                    default => 'gp-badge-blue',
                                };
                            @endphp
                            <div class="gp-feed-item">
                                <span class="gp-avatar gp-avatar-sm" style="background:{{ $fUser ? $fUser->avatarColor() : $fbAvatars[$loop->index % 6] }};">
                                    {{ mb_strtoupper(mb_substr($fUser?->name ?? 'G', 0, 1)) }}
                                </span>
                                <div class="gp-feed-text">
                                    <div class="small text-truncate">
                                        <strong>{{ $fUser?->name ?? 'Học sinh' }}</strong>
                                        @if($item->class_name) <span class="text-muted">({{ $item->class_name }})</span> @endif
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size:.75rem;">{{ $item->description }}</div>
                                </div>
                                <span class="gp-badge {{ $badgeCls }} ms-1" style="flex-shrink:0;">
                                    {{ $item->points >= 0 ? '+' : '' }}{{ $item->points }} GP
                                </span>
                            </div>
                        @endforeach
                    @else
                        @foreach($fallbackFeed as $fbIdx => $fb)
                            @php
                                $fbBadge = match($fb->source_type ?? 'battery') {
                                    'quiz' => 'gp-badge-amber',
                                    'reward' => 'gp-badge-red',
                                    'activity' => 'gp-badge-blue',
                                    default => 'gp-badge-green',
                                };
                            @endphp
                            <div class="gp-feed-item">
                                <span class="gp-avatar gp-avatar-sm" style="background:{{ $fbAvatars[$fbIdx % 6] }};">
                                    {{ mb_strtoupper(mb_substr($fb->name, 0, 1)) }}
                                </span>
                                <div class="gp-feed-text">
                                    <div class="small text-truncate">
                                        <strong>{{ $fb->name }}</strong>
                                        <span class="text-muted">({{ $fb->class_name }})</span>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size:.75rem;">{{ $fb->description }} · {{ $fb->time }}</div>
                                </div>
                                <span class="gp-badge {{ $fbBadge }} ms-1" style="flex-shrink:0;">
                                    {{ $fb->points >= 0 ? '+' : '' }}{{ $fb->points }} GP
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script type="module">
    import { initHeroEcoIsland } from "{{ asset('asset/javascript/greenpoint-3d.js') }}?v={{ @filemtime(public_path('asset/javascript/greenpoint-3d.js')) ?: '4.0' }}";
    initHeroEcoIsland('gpHero3DCanvas');
</script>
@endsection
