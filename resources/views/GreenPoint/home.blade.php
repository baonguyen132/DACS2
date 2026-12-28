@extends('GreenPoint.layout')

@section('content')
    @auth
        {{-- TRANG CHỦ CÁ NHÂN HỌC SINH --}}
        <section class="gp-hero mb-4">
            <div class="row g-4 align-items-center position-relative" style="z-index:1;">
                <div class="col-lg-7">
                    <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2 mb-3">
                        <i class="bx bx-leaf me-1"></i> GREEN POINT · Tuần {{ $weekKey }}
                    </span>
                    <h1 class="fw-800 mb-2" style="font-weight:800;">Xin chào, {{ $user->name }}!</h1>
                    <p class="mb-3 opacity-90">
                        {{ $user->roleLabel() }}
                        @if($user->class_name) · Lớp <strong>{{ $user->class_name }}</strong> @endif
                        @if($user->student_code) · Mã HS: <strong>{{ $user->student_code }}</strong> @endif
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('collection.index') }}" class="btn btn-light text-success fw-bold rounded-3 px-3">
                            <i class="bx bxs-battery-charging me-1"></i> Thu gom pin
                        </a>
                        <a href="{{ route('quiz.index') }}" class="btn btn-warning text-dark fw-bold rounded-3 px-3">
                            <i class="bx bx-brain me-1"></i> Chơi GREEN QUIZ
                        </a>
                        <a href="{{ route('rewards.index') }}" class="btn btn-outline-light fw-bold rounded-3 px-3">
                            <i class="bx bx-gift me-1"></i> Đổi đặc quyền
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="gp-hero-balance text-center text-lg-start">
                        <div class="small text-uppercase fw-semibold opacity-75">Điểm cá nhân hiện có (Green Point)</div>
                        <div class="display-4 fw-bold my-1">{{ number_format($user->point) }} <span class="fs-4 opacity-75">GP</span></div>
                        <div class="small opacity-90">
                            <i class="bx bx-shield-check me-1"></i>
                            Công thức: <strong>GP = P ({{ $user->battery_points }}) + Q ({{ $user->quiz_points }}) + A ({{ $user->activity_points }}) − R ({{ $user->spent_points }})</strong>
                        </div>
                        <div class="mt-2 pt-2 border-top border-white border-opacity-25 small opacity-85">
                            Điểm cá nhân được bảo lưu qua các tuần · Dùng để đổi đặc quyền thực tế.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- THÀNH TÍCH CỦA TÔI --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="gp-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="gp-stat-label">Pin đã thu gom</span>
                        <span class="gp-icon-box gp-icon-green" style="width:38px;height:38px;font-size:1.2rem;"><i class="bx bxs-battery-charging"></i></span>
                    </div>
                    <div class="gp-stat-value text-success">{{ number_format($user->total_batteries) }}</div>
                    <div class="small text-muted">Đã được nhân viên xác nhận</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="gp-stat-label">GREEN QUIZ tuần</span>
                        <span class="gp-icon-box gp-icon-amber" style="width:38px;height:38px;font-size:1.2rem;"><i class="bx bx-brain"></i></span>
                    </div>
                    <div class="gp-stat-value text-warning">
                        @if($weeklyQuizAttempt)
                            {{ $weeklyQuizAttempt->score }}/{{ $activeQuiz ? $activeQuiz->maxScore() : 20 }}
                        @else
                            0/20
                        @endif
                    </div>
                    <div class="small text-muted">
                        {{ $weeklyQuizAttempt ? 'Đã hoàn thành lượt tuần này' : 'Chưa làm bài tuần này' }}
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="gp-stat-label">Green Class lớp {{ $user->class_name ?? '—' }}</span>
                        <span class="gp-icon-box gp-icon-blue" style="width:38px;height:38px;font-size:1.2rem;"><i class="bx bx-group"></i></span>
                    </div>
                    <div class="gp-stat-value" style="color:var(--gp-class);">{{ $userClass ? $userClass->current_week_points : 0 }}</div>
                    <div class="small text-muted">
                        @if($userClass)
                            Dự kiến +{{ number_format(\App\Models\SchoolClass::emulationScoreFor($userClass->current_week_points), 1) }} đ thi đua
                        @else
                            Hệ thống thi đua độc lập
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="gp-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="gp-stat-label">Đặc quyền có thể đổi</span>
                        <span class="gp-icon-box gp-icon-red" style="width:38px;height:38px;font-size:1.2rem;"><i class="bx bx-gift"></i></span>
                    </div>
                    <div class="gp-stat-value text-dark">{{ $affordableRewardsCount }}</div>
                    <div class="small text-muted">Đủ điểm đổi ngay lúc này</div>
                </div>
            </div>
        </div>
    @else
        {{-- TRANG GIỚI THIỆU KHÁCH --}}
        <section class="gp-hero mb-4">
            <div class="row g-4 align-items-center position-relative" style="z-index:1;">
                <div class="col-lg-7">
                    <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2 mb-3">
                        <i class="bx bx-leaf me-1"></i> GREEN POINT – Phiên bản 1.0
                    </span>
                    <h1 class="display-5 mb-3" style="font-weight:800;line-height:1.15;">
                        Tích pin xanh,<br>nhận đặc quyền thật.
                    </h1>
                    <p class="fs-6 opacity-90 mb-4">
                        Hệ thống tích điểm và đổi quyền lợi thực tế dành cho học sinh – kết hợp thu gom pin cũ đúng quy định,
                        trò chơi kiến thức GREEN QUIZ hằng tuần và thi đua tập thể lớp Green Class.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('login.get') }}" class="btn btn-light text-success fw-bold rounded-3 px-4 py-2">
                            <i class="bx bx-log-in me-1"></i> Đăng nhập ngay
                        </a>
                        <a href="{{ route('leaderboard.index') }}" class="btn btn-outline-light fw-bold rounded-3 px-4 py-2">
                            <i class="bx bx-trophy me-1"></i> Xem bảng xếp hạng
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold">{{ number_format($stats['batteries_collected']) }}</div>
                                <div class="small opacity-85">Pin đã xác nhận</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold">{{ $stats['classes'] }}</div>
                                <div class="small opacity-85">Lớp tham gia</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold">{{ $stats['students'] }}</div>
                                <div class="small opacity-85">Học sinh xanh</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gp-hero-balance text-center">
                                <div class="fs-2 fw-bold">{{ $stats['rewards'] }}</div>
                                <div class="small opacity-85">Đặc quyền thực tế</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endauth

    {{-- 4 MENU CHÍNH THEO ĐẶC TẢ --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('collection.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-green">
                <div class="gp-icon-box gp-icon-green"><i class="bx bxs-battery-charging"></i></div>
                <h5 class="fw-bold mb-0">Thu gom pin</h5>
                <p class="small text-muted mb-0">Giao nộp và theo dõi pin cũ được xác nhận, nhận điểm kép cho cá nhân & lớp.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('quiz.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-amber">
                <div class="gp-icon-box gp-icon-amber"><i class="bx bx-brain"></i></div>
                <h5 class="fw-bold mb-0">GREEN QUIZ</h5>
                <p class="small text-muted mb-0">Thử thách kiến thức tuần gồm 10 câu. Tối đa +20 GP/tuần, 1 lượt tính điểm.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('rewards.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-red">
                <div class="gp-icon-box gp-icon-red"><i class="bx bx-gift"></i></div>
                <h5 class="fw-bold mb-0">Đổi thưởng</h5>
                <p class="small text-muted mb-0">Dùng Green Point cá nhân đổi các đặc quyền thực tế trong trường học.</p>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('leaderboard.index') }}" class="gp-card gp-card-hover gp-action-card gp-action-accent-blue">
                <div class="gp-icon-box gp-icon-blue"><i class="bx bx-trophy"></i></div>
                <h5 class="fw-bold mb-0">Xếp hạng</h5>
                <p class="small text-muted mb-0">Bảng thi đua tập thể lớp Green Class hằng tuần & cá nhân tích cực.</p>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- CỘT TRÁI: NHIỆM VỤ TUẦN / LỊCH SỬ / HAI HỆ THỐNG ĐIỂM --}}
        <div class="col-lg-7">
            @auth
                <div class="gp-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="bx bx-history text-success me-1"></i> Lịch sử cộng / trừ điểm gần đây</h5>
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
                                        <th>Loại</th>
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
            @else
                <div class="gp-card mb-4">
                    <h5 class="fw-bold mb-3"><i class="bx bx-layer text-success me-1"></i> Hai hệ thống điểm độc lập</h5>
                    <div class="table-responsive">
                        <table class="gp-table">
                            <thead>
                                <tr>
                                    <th>Hệ thống</th>
                                    <th>Mục đích</th>
                                    <th class="text-center">Dùng đổi thưởng?</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="gp-badge gp-badge-green">Green Point cá nhân</span></td>
                                    <td>Thu gom pin, chơi GREEN QUIZ, hoạt động xanh, đổi quyền lợi</td>
                                    <td class="text-center"><strong class="text-success">Có</strong></td>
                                </tr>
                                <tr>
                                    <td><span class="gp-badge gp-badge-blue">Green Class (Lớp)</span></td>
                                    <td>Thi đua tập thể lớp, xét cộng điểm thi đua hằng tuần (tối đa +2đ)</td>
                                    <td class="text-center"><strong class="text-danger">Không</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 p-3 rounded-3 small" style="background:var(--gp-primary-soft);color:var(--gp-forest);">
                        <i class="bx bx-info-circle me-1"></i>
                        <strong>Quy tắc quan trọng:</strong> Một giao dịch thu gom pin được ghi nhận đồng thời vào điểm cá nhân và điểm tập thể lớp. Điểm Green Class không thể chuyển vào tài khoản cá nhân và ngược lại.
                    </div>
                </div>
            @endauth

            {{-- NHIỆM VỤ & HOẠT ĐỘNG TUẦN --}}
            <div class="gp-card">
                <h5 class="fw-bold mb-3"><i class="bx bx-task text-success me-1"></i> Nhiệm vụ & hoạt động tuần đang diễn ra</h5>
                <div class="d-flex flex-column gap-3">
                    @if($activeQuiz)
                        <div class="p-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <span class="gp-badge gp-badge-amber mb-1">GREEN QUIZ</span>
                                <div class="fw-bold">{{ $activeQuiz->title }}</div>
                                <div class="small text-muted">{{ $activeQuiz->question_count }} câu · {{ $activeQuiz->duration_minutes }} phút · Tối đa +{{ $activeQuiz->maxScore() }} GP</div>
                            </div>
                            <a href="{{ route('quiz.index') }}" class="btn btn-sm btn-gp">
                                {{ $weeklyQuizAttempt ? 'Xem kết quả' : 'Tham gia' }}
                            </a>
                        </div>
                    @endif

                    @foreach($activities as $act)
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <span class="gp-badge {{ $act->scope === 'class' ? 'gp-badge-blue' : 'gp-badge-green' }} mb-1">{{ $act->scopeLabel() }}</span>
                                <div class="fw-bold">{{ $act->title }}</div>
                                <div class="small text-muted">{{ $act->description }}</div>
                            </div>
                            <div class="text-end">
                                @if($act->points > 0)
                                    <div class="fw-bold text-success">+{{ $act->points }} GP</div>
                                @endif
                                @if($act->class_points > 0)
                                    <div class="small fw-semibold" style="color:var(--gp-class);">+{{ $act->class_points }} Green Class</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: BẢNG XẾP HẠNG LỚP & ĐẶC QUYỀN NỔI BẬT --}}
        <div class="col-lg-5">
            <div class="gp-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bx-trophy text-primary me-1"></i> Dẫn đầu Green Class tuần</h5>
                    <a href="{{ route('leaderboard.index') }}" class="small fw-semibold text-primary text-decoration-none">Chi tiết →</a>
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
                                    <span class="me-2 text-muted">#{{ $idx + 1 }}</span> Lớp {{ $cls->name }}
                                </div>
                                <div>
                                    <span class="fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</span>
                                    <span class="gp-badge gp-badge-blue ms-1">+{{ number_format($emu, 1) }}</span>
                                </div>
                            </div>
                            <div class="gp-progress">
                                <div class="gp-progress-bar gp-progress-bar-blue" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bx bx-gift text-danger me-1"></i> Đặc quyền xanh nổi bật</h5>
                    <a href="{{ route('rewards.index') }}" class="small fw-semibold text-success text-decoration-none">Xem tất cả →</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @foreach($featuredRewards as $rw)
                        <div class="p-2 px-3 rounded-3 border d-flex align-items-center gap-3">
                            <span class="gp-icon-box gp-icon-green" style="width:40px;height:40px;font-size:1.25rem;">
                                <i class="bx {{ $rw->icon }}"></i>
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $rw->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">Còn {{ $rw->remaining }}/{{ $rw->quantity }} · {{ $rw->condition_text }}</div>
                            </div>
                            <span class="gp-badge gp-badge-green">{{ $rw->points_required }} GP</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

