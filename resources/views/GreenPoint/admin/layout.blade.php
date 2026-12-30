<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị – GREEN POINT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/greenpoint.css') }}?v={{ @filemtime(public_path('asset/css/greenpoint.css')) ?: '4.0' }}">
</head>
<body class="gp-body">
    <div class="gp-admin-shell">
        <aside class="gp-admin-sidebar">
            <a href="{{ route('gp.admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none px-2 mb-4">
                <span class="gp-brand-icon" style="width:40px;height:40px;font-size:1.25rem;"><i class="bx bx-leaf"></i></span>
                <div>
                    <div class="fw-bold lh-1">GREEN POINT</div>
                    <small class="text-white-50" style="font-size:.7rem;">Bảng điều khiển quản lý</small>
                </div>
            </a>

            <div class="px-2 mb-2 text-uppercase text-white-50 fw-bold" style="font-size:.68rem;letter-spacing:.08em;">Quản lý</div>
            <nav class="flex-grow-1">
                <a href="{{ route('gp.admin.dashboard') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.dashboard') ? 'active' : '' }}">
                    <i class="bx bx-bar-chart-square"></i> Tổng quan & Báo cáo
                </a>
                <a href="{{ route('gp.admin.collections') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.collections*') ? 'active' : '' }}">
                    <i class="bx bxs-battery-charging"></i> Thu gom pin
                </a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('gp.admin.quiz') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.quiz*') ? 'active' : '' }}">
                        <i class="bx bx-brain"></i> GREEN QUIZ
                    </a>
                    <a href="{{ route('gp.admin.rewards') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.rewards*') ? 'active' : '' }}">
                        <i class="bx bx-gift"></i> Đổi thưởng
                    </a>
                @endif
                @if(Auth::user()->isAdmin() || Auth::user()->isTeacher())
                    <a href="{{ route('gp.admin.emulation') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.emulation*') ? 'active' : '' }}">
                        <i class="bx bx-trophy"></i> Thi đua Green Class
                    </a>
                @endif
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('gp.admin.audit') }}" class="gp-admin-nav-link {{ request()->routeIs('gp.admin.audit') ? 'active' : '' }}">
                        <i class="bx bx-shield-alt-2"></i> Nhật ký chống gian lận
                    </a>
                @endif

                <div class="px-2 mt-4 mb-2 text-uppercase text-white-50 fw-bold" style="font-size:.68rem;letter-spacing:.08em;">Điều hướng</div>
                <a href="{{ route('home') }}" class="gp-admin-nav-link">
                    <i class="bx bx-home-alt"></i> Trang học sinh
                </a>
                <a href="{{ route('admin.index') }}" class="gp-admin-nav-link">
                    <i class="bx bx-grid-alt"></i> Admin cũ
                </a>
            </nav>

            <div class="border-top border-white border-opacity-10 pt-3 mt-3 px-2">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="gp-avatar" style="width:36px;height:36px;font-size:.9rem;border-radius:10px;">
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="small fw-semibold text-white text-truncate">{{ Auth::user()->name }}</div>
                        <div class="text-white-50" style="font-size:.7rem;">{{ Auth::user()->roleLabel() }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.logout') }}" class="btn btn-sm btn-outline-light w-100 rounded-3 opacity-75">
                    <i class="bx bx-log-out me-1"></i> Đăng xuất
                </a>
            </div>
        </aside>

        <main class="gp-admin-main">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bx bxs-check-circle fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bx bxs-error-circle fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
