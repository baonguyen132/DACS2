@extends('LoginSignUp.format')

@section('content')
<div class="gp-auth-shell">
    <div class="gp-auth-card">
        <div class="row g-0">
            <div class="col-lg-5 gp-auth-brand">
                <div class="position-relative" style="z-index:1;">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-4">
                        <span class="gp-brand-icon" style="background:rgba(255,255,255,.2);box-shadow:none;">
                            <i class="bx bx-leaf"></i>
                        </span>
                        <span class="fw-bold fs-4">GREEN POINT</span>
                    </a>
                    <h2 class="fw-bold mb-3" style="line-height:1.25;">Tích pin xanh,<br>nhận đặc quyền thật.</h2>
                    <p class="opacity-85 small mb-4">
                        Đăng nhập để theo dõi số điểm Green Point, tham gia thử thách kiến thức GREEN QUIZ hằng tuần và đóng góp cho thi đua tập thể lớp Green Class.
                    </p>
                </div>
                <div class="position-relative small opacity-90 d-flex flex-column gap-2" style="z-index:1;">
                    <div><i class="bx bxs-check-circle me-2"></i>Thu gom pin được xác nhận minh bạch</div>
                    <div><i class="bx bxs-check-circle me-2"></i>GREEN QUIZ tối đa +20 GP/tuần</div>
                    <div><i class="bx bxs-check-circle me-2"></i>Đổi đặc quyền thực tế tại trường</div>
                </div>
            </div>

            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                <div class="mb-4">
                    <h3 class="fw-bold mb-1">Chào mừng trở lại!</h3>
                    <p class="text-muted small mb-0">Đăng nhập bằng tài khoản học sinh, GVCN, nhân viên hoặc Đoàn trường.</p>
                </div>

                @if(Session::has('result'))
                    <div class="alert alert-danger border-0 rounded-3 small py-2 mb-3">
                        <i class="bx bx-error-circle me-1"></i> {{ Session::get('result') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bx bx-envelope text-success"></i></span>
                            <input type="email" name="gmail" value="{{ old('gmail') }}" required placeholder="vd: hocsinh@greenpoint.edu.vn" class="form-control border-start-0 rounded-end-3 py-2" autocomplete="email">
                        </div>
                        @error('gmail')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bx bx-lock-alt text-success"></i></span>
                            <input type="password" name="passwords" required placeholder="Nhập mật khẩu" class="form-control border-start-0 rounded-end-3 py-2" autocomplete="current-password">
                        </div>
                        @error('passwords')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <a href="{{ route('home') }}" class="text-muted text-decoration-none"><i class="bx bx-arrow-back me-1"></i>Về trang chủ</a>
                        <a href="#" class="text-success fw-semibold text-decoration-none">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" name="submitLoginAdmin" class="btn btn-gp w-100 py-2 fs-6 mb-3">
                        <i class="bx bx-log-in me-1"></i> Đăng nhập
                    </button>

                    <div class="text-center text-muted small mb-3">hoặc</div>

                    <a href="{{ route('login.socialite.gmail') }}" class="btn btn-outline-secondary w-100 py-2 rounded-3 fw-semibold d-flex align-items-center justify-content-center gap-2 mb-4">
                        <i class="bx bxl-google fs-5 text-danger"></i> Đăng nhập với Google
                    </a>

                    <p class="text-center small text-muted mb-0">
                        Chưa có tài khoản?
                        <a href="{{ route('signup.index') }}" class="text-success fw-bold text-decoration-none">Đăng ký ngay</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
