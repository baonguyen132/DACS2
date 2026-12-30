<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GREEN POINT – Tích pin xanh, nhận đặc quyền thật' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/greenpoint.css') }}?v={{ @filemtime(public_path('asset/css/greenpoint.css')) ?: '4.0' }}">
    <script type="importmap">
        {
            "imports": {
                "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
                "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
            }
        }
    </script>
    @yield('head')
</head>
<body class="gp-body">
    <div class="gp-ribbon">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="gp-live-dot"></span>
                <span>Hệ sinh thái <strong>GREEN POINT</strong> · Hơn <strong>18.400+ viên pin</strong> thu hồi & <strong>31/36 chi đoàn</strong> đạt chuẩn Thi đua Xanh!</span>
            </div>
            <div class="d-none d-md-flex align-items-center gap-3 opacity-90">
                <span><i class="bx bxs-battery-charging me-1"></i>Trạm thu gom: Sảnh A & Thư viện</span>
                <span>·</span>
                <span><i class="bx bx-shield-quarter me-1"></i>Đoàn trường quản lý</span>
            </div>
        </div>
    </div>

    <nav class="gp-navbar navbar navbar-expand-lg py-2">
        <div class="container-fluid px-lg-4" style="max-width:1400px;">
            <a class="gp-brand" href="{{ route('home') }}">
                <span class="gp-brand-icon"><i class="bx bx-leaf"></i></span>
                <span>
                    GREEN POINT
                    <small>Tích pin xanh · Đặc quyền thật</small>
                </span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#gpNavbar">
                <i class="bx bx-menu fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="gpNavbar">
                <div class="navbar-nav mx-auto gap-1 py-2 py-lg-0">
                    <a class="gp-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bx bx-home-alt"></i> Trang chủ
                    </a>
                    <a class="gp-nav-link {{ request()->routeIs('collection.*') ? 'active' : '' }}" href="{{ route('collection.index') }}">
                        <i class="bx bxs-battery-charging"></i> Thu gom pin
                    </a>
                    <a class="gp-nav-link {{ request()->routeIs('quiz.*') ? 'active' : '' }}" href="{{ route('quiz.index') }}">
                        <i class="bx bx-brain"></i> GREEN QUIZ
                    </a>
                    <a class="gp-nav-link {{ request()->routeIs('rewards.*') ? 'active' : '' }}" href="{{ route('rewards.index') }}">
                        <i class="bx bx-gift"></i> Đổi thưởng
                    </a>
                    <a class="gp-nav-link {{ request()->routeIs('leaderboard.*') ? 'active' : '' }}" href="{{ route('leaderboard.index') }}">
                        <i class="bx bx-trophy"></i> Xếp hạng
                    </a>
                    <a class="gp-nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                        <i class="bx bx-message-rounded-dots"></i> Cộng đồng
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap flex-lg-nowrap flex-shrink-0">
                    @auth
                        @php $navUser = Auth::user(); @endphp
                        @if($navUser->canAccessPortal())
                            <a href="{{ route('gp.admin.dashboard') }}" class="btn btn-sm btn-outline-success rounded-pill fw-semibold px-3 text-nowrap flex-shrink-0">
                                <i class="bx bx-shield-quarter"></i> Quản trị
                            </a>
                        @endif
                        <a href="{{ route('rewards.index') }}" class="gp-point-pill" title="Điểm Green Point cá nhân hiện có">
                            <i class="bx bxs-coin-stack"></i> {{ number_format($navUser->point) }} GP
                        </a>
                        <div class="dropdown flex-shrink-0">
                            <button class="btn btn-sm btn-light border rounded-pill dropdown-toggle fw-semibold px-2 pe-3 d-inline-flex align-items-center gap-2 text-nowrap" data-bs-toggle="dropdown">
                                <span class="gp-avatar" style="width:26px;height:26px;font-size:.75rem;border-radius:8px;background:{{ $navUser->avatarColor() }};">
                                    {{ mb_strtoupper(mb_substr($navUser->name, 0, 1)) }}
                                </span>
                                <span style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $navUser->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-1">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold small">{{ $navUser->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">
                                        {{ $navUser->roleLabel() }}
                                        @if($navUser->class_name) · Lớp {{ $navUser->class_name }} @endif
                                    </div>
                                    @if($navUser->student_code)
                                        <div class="text-success fw-semibold" style="font-size:.75rem;">Mã: {{ $navUser->student_code }}</div>
                                    @endif
                                </li>
                                <li><a class="dropdown-item rounded-3 py-2" href="{{ route('home') }}"><i class="bx bx-user me-2 text-success"></i>Trang cá nhân</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="{{ route('collection.index') }}"><i class="bx bx-history me-2 text-primary"></i>Lịch sử thu gom pin</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="{{ route('rewards.index') }}"><i class="bx bx-gift me-2 text-danger"></i>Đặc quyền của tôi</a></li>
                                @if($navUser->canAccessPortal())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-3 py-2 text-success fw-semibold" href="{{ route('gp.admin.dashboard') }}"><i class="bx bx-cog me-2"></i>Bảng điều khiển quản lý</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item rounded-3 py-2 text-danger" href="{{ route('login.logout') }}"><i class="bx bx-log-out me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login.get') }}" class="btn btn-gp-outline btn-sm px-3">Đăng nhập</a>
                        <a href="{{ route('signup.index') }}" class="btn btn-gp btn-sm px-3">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="gp-main py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bx bxs-check-circle fs-4"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bx bxs-error-circle fs-4"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bx bxs-info-circle fs-4"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="gp-footer">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="gp-brand-icon" style="width:36px;height:36px;font-size:1.15rem;"><i class="bx bx-leaf"></i></span>
                        <span class="fw-bold text-white fs-5">GREEN POINT</span>
                        <span class="gp-badge gp-badge-green ms-1">Học kỳ Xanh · v1.0</span>
                    </div>
                    <p class="small text-secondary mb-0">
                        Tích pin xanh – Nhận đặc quyền thật. Hệ thống tích điểm và thi đua môi trường học đường do Đoàn trường quản lý. Không quy đổi thành tiền mặt.
                    </p>
                </div>
                <div class="col-md-6 text-md-end small">
                    <div class="d-flex flex-wrap gap-3 justify-content-md-end mb-2">
                        <a href="{{ route('collection.index') }}">Thu gom pin</a>
                        <a href="{{ route('quiz.index') }}">GREEN QUIZ</a>
                        <a href="{{ route('rewards.index') }}">Đổi thưởng</a>
                        <a href="{{ route('leaderboard.index') }}">Xếp hạng</a>
                        <a href="{{ route('blog.index') }}">Cộng đồng</a>
                    </div>
                    <div class="text-secondary">© {{ date('Y') }} GREEN POINT – Trường học xanh, Hành động xanh.</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
