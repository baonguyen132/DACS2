@extends('GreenPoint.layout')

@section('content')
    @php
        $maxMonthlyBat = max(1, collect($monthlyTrend)->max('batteries') ?: 1);
    @endphp

    @auth
        @php
            $rank = $user->greenRank();
            $rankPct = min(100, (int) round((($user->total_batteries ?? 0) / max(1, $rank['next'])) * 100));
        @endphp
        {{-- TRANG CHỦ CÁ NHÂN HỌC SINH --}}
        <section class="gp-hero mb-4">
            <div class="row g-4 align-items-center position-relative" style="z-index:1;">
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2">
                            <i class="bx bx-leaf me-1"></i> Tháng thứ {{ $stats['months_active'] }} (Tuần {{ $stats['weeks_active'] }}) · {{ $weekKey }}
                        </span>
                        <span class="gp-rank-badge {{ $rank['class'] }}">
                            <i class="bx {{ $rank['icon'] }}"></i> {{ $rank['name'] }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="gp-avatar gp-avatar-lg border border-2 border-white" style="background:{{ $user->avatarColor() }};">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div>
                            <h1 class="mb-1" style="font-weight:800;font-size:1.95rem;">Xin chào, {{ $user->name }}!</h1>
                            <div class="opacity-90 small">
                                {{ $user->roleLabel() }}
                                @if($user->class_name) · Lớp <strong>{{ $user->class_name }}</strong> @endif
                                @if($user->student_code) · Mã HS: <strong>{{ $user->student_code }}</strong> @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" style="max-width:440px;">
                        <div class="d-flex justify-content-between small opacity-90 mb-1">
                            <span>Tiến độ danh hiệu tiếp theo</span>
                            <strong>{{ $user->total_batteries }}/{{ $rank['next'] }} viên pin</strong>
                        </div>
                        <div class="gp-progress" style="background:rgba(255,255,255,.22);height:9px;">
                            <div class="gp-progress-bar gp-progress-bar-amber" style="width:{{ $rankPct }}%;"></div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('collection.index') }}" class="btn btn-light text-success fw-bold rounded-3 px-3 shadow-sm">
                            <i class="bx bxs-battery-charging me-1"></i> Thu gom pin
                        </a>
                        <a href="{{ route('quiz.index') }}" class="btn btn-warning text-dark fw-bold rounded-3 px-3 shadow-sm">
                            <i class="bx bx-brain me-1"></i> Chơi GREEN QUIZ
                        </a>
                        <a href="{{ route('rewards.index') }}" class="btn btn-outline-light fw-bold rounded-3 px-3">
                            <i class="bx bx-gift me-1"></i> Đổi đặc quyền
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="gp-hero-balance text-center text-lg-start">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-uppercase fw-bold opacity-85">Số dư Green Point khả dụng</span>
                            <span class="badge bg-warning text-dark rounded-pill"><i class="bx bxs-bolt"></i> Bảo lưu</span>
                        </div>
                        <div class="display-4 fw-bold my-2">{{ number_format($user->point) }} <span class="fs-4 opacity-85">GP</span></div>
                        <div class="d-flex flex-wrap gap-2 my-2 small">
                            <span class="badge bg-white bg-opacity-25 rounded-pill px-2 py-1">+{{ $user->battery_points }} Pin</span>
                            <span class="badge bg-white bg-opacity-25 rounded-pill px-2 py-1">+{{ $user->quiz_points }} Quiz</span>
                            <span class="badge bg-white bg-opacity-25 rounded-pill px-2 py-1">+{{ $user->activity_points }} Hoạt động</span>
                            <span class="badge bg-danger bg-opacity-75 rounded-pill px-2 py-1">−{{ $user->spent_points }} Đã đổi</span>
                        </div>
                        <div class="mt-2 pt-2 border-top border-white border-opacity-25 small opacity-90">
                            <i class="bx bx-check-shield me-1"></i> Dùng để đổi đặc quyền thực tế tại trường · Không quy đổi tiền mặt.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4 THẺ KPI ĐA SẮC MÀU --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="gp-kpi gp-kpi-emerald h-100">
                    <i class="bx bxs-battery-charging gp-kpi-watermark"></i>
                    <div class="small text-uppercase fw-bold opacity-85">Pin đã thu gom</div>
                    <div class="display-6 fw-bold my-1">{{ number_format($user->total_batteries) }} <span class="fs-6 fw-normal">viên</span></div>
                    <div class="small opacity-90">Bảo vệ ~{{ number_format($user->total_batteries) }}m³ đất sạch</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-kpi gp-kpi-amber h-100">
                    <i class="bx bx-brain gp-kpi-watermark"></i>
                    <div class="small text-uppercase fw-bold opacity-85">GREEN QUIZ tuần này</div>
                    <div class="display-6 fw-bold my-1">
                        @if($weeklyQuizAttempt)
                            {{ $weeklyQuizAttempt->score }}/{{ $activeQuiz ? $activeQuiz->maxScore() : 20 }}
                        @else
                            Chưa thi
                        @endif
                    </div>
                    <div class="small opacity-90">Tổng tích lũy: +{{ number_format($user->quiz_points) }} GP</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-kpi gp-kpi-sky h-100">
                    <i class="bx bx-group gp-kpi-watermark"></i>
                    <div class="small text-uppercase fw-bold opacity-85">Green Class lớp {{ $user->class_name ?? '—' }}</div>
                    <div class="display-6 fw-bold my-1">{{ $userClass ? $userClass->current_week_points : 0 }} <span class="fs-6 fw-normal">đ</span></div>
                    <div class="small opacity-90">
                        @if($userClass)
                            Thi đua dự kiến: +{{ number_format(\App\Models\SchoolClass::emulationScoreFor($userClass->current_week_points), 1) }} đ
                        @else
                            Xét thi đua mỗi tuần
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-kpi gp-kpi-rose h-100">
                    <i class="bx bx-gift gp-kpi-watermark"></i>
                    <div class="small text-uppercase fw-bold opacity-85">Đặc quyền đủ điểm</div>
                    <div class="display-6 fw-bold my-1">{{ $affordableRewardsCount }} <span class="fs-6 fw-normal">mục</span></div>
                    <div class="small opacity-90">Đổi ngay tại quầy Đoàn trường</div>
                </div>
            </div>
        </div>
    @else
        {{-- TRANG GIỚI THIỆU KHÁCH – SÔI ĐỘNG SAU 5 THÁNG VẬN HÀNH --}}
        <section class="gp-hero mb-4">
            <div class="row g-4 align-items-center position-relative" style="z-index:1;">
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2">
                            <i class="bx bxs-flame text-danger me-1"></i> {{ $stats['months_active'] }} tháng · {{ $stats['weeks_active'] }} tuần liên tục
                        </span>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                            <i class="bx bx-trophy me-1"></i> {{ $stats['classes'] }} chi đoàn tranh tài
                        </span>
                    </div>
                    <h1 class="display-5 mb-3" style="font-weight:800;line-height:1.15;">
                        Tích pin xanh,<br>nhận đặc quyền thật!
                    </h1>
                    <p class="fs-6 opacity-90 mb-4">
                        Trải qua <strong>5 tháng Học kỳ Xanh</strong>, học sinh toàn trường đã chung tay thu hồi hàng nghìn viên pin cũ qua {{ $stats['handover_batches'] }} đợt bàn giao xử lý an toàn,
                        chinh phục <strong>GREEN QUIZ</strong> hằng tuần và đổi hàng chục đặc quyền học đường ý nghĩa.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('login.get') }}" class="btn btn-warning text-dark fw-bold rounded-3 px-4 py-2 shadow">
                            <i class="bx bx-log-in me-1"></i> Đăng nhập tham gia
                        </a>
                        <a href="{{ route('leaderboard.index') }}" class="btn btn-light text-success fw-bold rounded-3 px-4 py-2 shadow-sm">
                            <i class="bx bx-trophy me-1"></i> Xem bảng vinh danh
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold text-warning">{{ number_format($stats['batteries_collected']) }}</div>
                                <div class="small opacity-90">Viên pin thu hồi</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold text-info">{{ number_format($stats['soil_saved_m3']) }}m³</div>
                                <div class="small opacity-90">Đất sạch được bảo vệ</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold">{{ number_format($stats['quiz_turns']) }}</div>
                                <div class="small opacity-90">Lượt thi GREEN QUIZ</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold text-light">{{ number_format($stats['redemptions_done']) }}</div>
                                <div class="small opacity-90">Đặc quyền đã trao</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endauth

    {{-- 4 MENU CHÍNH ĐA SẮC MÀU --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('collection.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-green">
                <div class="gp-icon-box gp-icon-green"><i class="bx bxs-battery-charging"></i></div>
                <h5 class="fw-bold mb-0">Thu gom pin</h5>
                <p class="small text-muted mb-0">Giao nộp pin cũ tại trạm, cộng điểm đồng thời cho cá nhân & tập thể lớp.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('quiz.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-amber">
                <div class="gp-icon-box gp-icon-amber"><i class="bx bx-brain"></i></div>
                <h5 class="fw-bold mb-0">GREEN QUIZ</h5>
                <p class="small text-muted mb-0">10 câu hỏi môi trường mỗi tuần. Tối đa +20 GP/tuần, xem giải thích ngay.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('rewards.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-red">
                <div class="gp-icon-box gp-icon-red"><i class="bx bx-gift"></i></div>
                <h5 class="fw-bold mb-0">Đổi đặc quyền</h5>
                <p class="small text-muted mb-0">Đổi điểm GP lấy sách mới, giấy chứng nhận, giao lưu BCH Đoàn trường...</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('leaderboard.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-blue">
                <div class="gp-icon-box gp-icon-blue"><i class="bx bx-trophy"></i></div>
                <h5 class="fw-bold mb-0">Bảng xếp hạng</h5>
                <p class="small text-muted mb-0">Đua top Green Class giữa 12 lớp và bảng vàng Chiến binh Xanh toàn trường.</p>
            </a>
        </div>
    </div>

    {{-- BIỂU ĐỒ 5 THÁNG HOẠT ĐỘNG & LUỒNG HOẠT ĐỘNG TRỰC TIẾP --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div>
                        <span class="gp-badge gp-badge-green mb-1"><i class="bx bx-trending-up"></i> Hành trình 5 tháng Học kỳ Xanh</span>
                        <h5 class="fw-bold mb-0">Sản lượng pin thu gom qua 5 tháng</h5>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success fs-5">{{ number_format($stats['batteries_collected']) }} viên</div>
                        <div class="text-muted" style="font-size:.75rem;">Đã bàn giao {{ $stats['handover_batches'] }} đợt xử lý an toàn</div>
                    </div>
                </div>

                <div class="gp-bar-chart mt-3">
                    @foreach($monthlyTrend as $mt)
                        @php
                            $hPct = max(16, (int) round(($mt['batteries'] / $maxMonthlyBat) * 100));
                        @endphp
                        <div class="gp-bar-col" title="{{ $mt['label'] }}: {{ number_format($mt['batteries']) }} viên pin ({{ number_format($mt['gp']) }} GP)">
                            <div class="fw-bold text-success mb-1" style="font-size:.76rem;">{{ number_format($mt['batteries']) }}</div>
                            <div class="gp-bar-fill" style="max-width:56px;height: {{ $hPct }}%;"></div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between gap-2 pt-2">
                    @foreach($monthlyTrend as $mt)
                        <div class="flex-fill text-center text-muted fw-semibold text-truncate" style="font-size:.76rem;">
                            {{ $mt['label'] }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 p-3 rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:linear-gradient(90deg,#ecfdf5,#e0f2fe);">
                    <div class="small text-dark">
                        <i class="bx bxs-sparkles text-warning me-1"></i>
                        Duy trì bền bỉ suốt <strong>5 tháng ({{ $stats['weeks_active'] }} tuần)</strong> với <strong>{{ $stats['students'] }} học sinh</strong> nòng cốt!
                    </div>
                    <a href="{{ route('collection.index') }}" class="btn btn-sm btn-gp py-1 px-3">Góp pin ngay</a>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="gp-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <span class="gp-live-dot me-2"></span>Hoạt động vừa diễn ra
                    </h5>
                    <span class="gp-badge gp-badge-violet">Trực tiếp</span>
                </div>

                <div class="d-flex flex-column gap-1">
                    @forelse($liveFeed as $item)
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
                            <span class="gp-avatar gp-avatar-sm" style="background:{{ $fUser ? $fUser->avatarColor() : 'linear-gradient(135deg,#10b981,#047857)' }};">
                                {{ mb_strtoupper(mb_substr($fUser?->name ?? 'G', 0, 1)) }}
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="small">
                                    <strong>{{ $fUser?->name ?? 'Học sinh' }}</strong>
                                    @if($item->class_name)
                                        <span class="text-muted">({{ $item->class_name }})</span>
                                    @endif
                                </div>
                                <div class="text-muted text-truncate" style="font-size:.78rem;">{{ $item->description }}</div>
                                <div class="text-muted" style="font-size:.7rem;">
                                    {{ ($item->confirmed_at ?? $item->created_at)?->diffForHumans() }}
                                </div>
                            </div>
                            <span class="gp-badge {{ $badgeCls }}">
                                {{ $item->points >= 0 ? '+' : '' }}{{ $item->points }} GP
                            </span>
                        </div>
                    @empty
                        <div class="text-muted small py-3 text-center">Chưa có hoạt động mới.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- KHU VỰC CHI TIẾT: SỔ ĐIỂM / NHIỆM VỤ & BẢNG XẾP HẠNG --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            @auth
                <div class="gp-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bx bx-history text-success me-1"></i> Sổ điểm cá nhân gần đây</h5>
                        <a href="{{ route('collection.index') }}" class="small fw-semibold text-success text-decoration-none">Xem tất cả →</a>
                    </div>
                    @if($recentTransactions->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-receipt fs-1 opacity-50"></i>
                            <p class="small mb-0 mt-1">Chưa có giao dịch điểm nào. Hãy mang pin cũ đến điểm thu gom hoặc thử sức GREEN QUIZ!</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="gp-table">
                                <thead>
                                    <tr>
                                        <th>Hoạt động</th>
                                        <th>Nguồn</th>
                                        <th class="text-end">Green Point</th>
                                        <th class="text-end">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $tx)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $tx->description }}</div>
                                                <div class="small text-muted">{{ $tx->code }} · {{ $tx->created_at->format('d/m/Y H:i') }}</div>
                                            </td>
                                            <td><span class="gp-badge gp-badge-gray">{{ $tx->sourceLabel() }}</span></td>
                                            <td class="text-end fw-bold {{ $tx->points >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ $tx->points >= 0 ? '+' : '' }}{{ $tx->points }} GP
                                            </td>
                                            <td class="text-end">
                                                <span class="gp-badge {{ $tx->status === 'confirmed' ? 'gp-badge-green' : ($tx->status === 'pending' ? 'gp-badge-amber' : 'gp-badge-red') }}">
                                                    {{ $tx->statusLabel() }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endauth

            {{-- NHIỆM VỤ & SỰ KIỆN MÔI TRƯỜNG --}}
            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-calendar-star text-warning me-1"></i> Sự kiện & Thử thách tuần đang mở</h5>
                    <span class="gp-badge gp-badge-amber">Tuần {{ $weekKey }}</span>
                </div>
                <div class="d-flex flex-column gap-3">
                    @if($activeQuiz)
                        <div class="p-3 rounded-4 border-0 d-flex justify-content-between align-items-center gap-3 flex-wrap" style="background:linear-gradient(135deg,#fffbeb,#fef3c7);">
                            <div>
                                <span class="gp-badge gp-badge-amber mb-1"><i class="bx bxs-zap"></i> GREEN QUIZ TUẦN NÀY</span>
                                <div class="fw-bold text-dark">{{ $activeQuiz->title }}</div>
                                <div class="small text-muted">{{ $activeQuiz->question_count }} câu trắc nghiệm · {{ $activeQuiz->duration_minutes }} phút · Tối đa +{{ $activeQuiz->maxScore() }} GP</div>
                            </div>
                            <a href="{{ route('quiz.index') }}" class="btn btn-sm btn-warning fw-bold rounded-3 px-3">
                                {{ $weeklyQuizAttempt ? 'Xem đáp án' : 'Vào thi ngay' }}
                            </a>
                        </div>
                    @endif

                    @foreach($activities as $act)
                        <div class="p-3 rounded-4 border d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div style="max-width:460px;">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="gp-badge {{ $act->scope === 'class' ? 'gp-badge-blue' : 'gp-badge-green' }}">{{ $act->scopeLabel() }}</span>
                                    @if($act->activity_date)
                                        <span class="small text-muted"><i class="bx bx-calendar"></i> {{ $act->activity_date->format('d/m/Y') }}</span>
                                    @endif
                                </div>
                                <div class="fw-bold">{{ $act->title }}</div>
                                <div class="small text-muted">{{ $act->description }}</div>
                            </div>
                            <div class="text-end">
                                @if($act->points > 0)
                                    <div class="gp-badge gp-badge-green mb-1">+{{ $act->points }} GP</div>
                                @endif
                                @if($act->class_points > 0)
                                    <div><span class="gp-badge gp-badge-blue">+{{ $act->class_points }} Green Class</span></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: ĐUA TOP GREEN CLASS, CHIẾN BINH TIÊU BIỂU & ĐẶC QUYỀN --}}
        <div class="col-lg-5">
            <div class="gp-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-trophy text-warning me-1"></i> Đua Top Green Class tuần {{ $stats['weeks_active'] }}</h5>
                    <a href="{{ route('leaderboard.index') }}" class="small fw-semibold text-primary text-decoration-none">12 lớp →</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach($topClasses as $idx => $cls)
                        @php
                            $pct = min(100, ($cls->current_week_points / 200) * 100);
                            $emu = \App\Models\SchoolClass::emulationScoreFor($cls->current_week_points);
                        @endphp
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="fw-bold">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else <span class="text-muted small">#{{ $idx + 1 }}</span> @endif
                                    <span class="ms-1">Lớp {{ $cls->name }}</span>
                                </div>
                                <div>
                                    <span class="fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</span>
                                    <span class="gp-badge {{ $emu >= 1 ? 'gp-badge-green' : ($emu > 0 ? 'gp-badge-blue' : 'gp-badge-gray') }} ms-1">+{{ number_format($emu, 1) }}</span>
                                </div>
                            </div>
                            <div class="gp-progress">
                                <div class="gp-progress-bar {{ $idx === 0 ? 'gp-progress-bar-amber' : 'gp-progress-bar-blue' }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="gp-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-crown text-warning me-1"></i> Chiến binh Xanh tiêu biểu</h5>
                    <a href="{{ route('leaderboard.index', ['tab' => 'student']) }}" class="small fw-semibold text-success text-decoration-none">Bảng vàng →</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @foreach($topStudents as $idx => $st)
                        <div class="p-2 px-3 rounded-4 border d-flex align-items-center gap-3">
                            <div class="fw-bold" style="width:24px;">
                                @if($idx === 0) 👑 @elseif($idx === 1) 🥈 @elseif($idx === 2) 🥉 @else #{{ $idx + 1 }} @endif
                            </div>
                            <span class="gp-avatar gp-avatar-sm" style="background:{{ $st->avatarColor() }};">
                                {{ mb_strtoupper(mb_substr($st->name, 0, 1)) }}
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold small text-truncate">{{ $st->name }}</div>
                                <div class="text-muted" style="font-size:.73rem;">Lớp {{ $st->class_name }} · {{ $st->greenRank()['name'] }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success small">{{ $st->total_batteries }} pin</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $st->point }} GP</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bxs-gift text-danger me-1"></i> Đặc quyền được săn đón</h5>
                    <a href="{{ route('rewards.index') }}" class="small fw-semibold text-success text-decoration-none">Đổi ngay →</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @foreach($featuredRewards as $idx => $rw)
                        @php
                            $iconThemes = ['gp-icon-blue', 'gp-icon-green', 'gp-icon-amber', 'gp-icon-violet'];
                        @endphp
                        <div class="p-2 px-3 rounded-4 border d-flex align-items-center gap-3">
                            <span class="gp-icon-box {{ $iconThemes[$idx % 4] }}" style="width:42px;height:42px;font-size:1.25rem;">
                                <i class="bx {{ $rw->icon }}"></i>
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $rw->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">Đã đổi {{ $rw->quantity - $rw->remaining }} · Còn {{ $rw->remaining }} suất</div>
                            </div>
                            <span class="gp-badge gp-badge-amber">{{ $rw->points_required }} GP</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
