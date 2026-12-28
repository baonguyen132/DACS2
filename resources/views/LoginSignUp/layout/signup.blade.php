@extends('LoginSignUp.format')

@section('content')
<div class="gp-auth-shell">
    <div class="gp-auth-card">
        <div class="row g-0">
            <div class="col-lg-4 gp-auth-brand">
                <div class="position-relative" style="z-index:1;">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-4">
                        <span class="gp-brand-icon" style="background:rgba(255,255,255,.2);box-shadow:none;">
                            <i class="bx bx-leaf"></i>
                        </span>
                        <span class="fw-bold fs-4">GREEN POINT</span>
                    </a>
                    <h3 class="fw-bold mb-3">Tham gia ngay!</h3>
                    <p class="small opacity-85">
                        Tạo tài khoản để bắt đầu hành trình thu gom pin cũ, học kiến thức xanh và đổi đặc quyền thực tế tại trường.
                    </p>
                </div>
                <div class="position-relative small opacity-85" style="z-index:1;">
                    <i class="bx bx-shield-quarter me-1"></i> Thông tin được bảo mật và quản lý bởi Đoàn trường.
                </div>
            </div>

            <div class="col-lg-8 p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="fw-bold mb-0">Đăng ký tài khoản</h3>
                        <p class="text-muted small mb-0">Điền thông tin cá nhân của bạn bên dưới.</p>
                    </div>
                    <a href="{{ route('login.get') }}" class="btn btn-sm btn-gp-outline">Đăng nhập</a>
                </div>

                <form method="POST" action="">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ</label>
                            <input type="text" name="firstname" id="fn" placeholder="Nguyễn" class="form-control rounded-3" required value="{{ old('firstname') }}">
                            @error('firstname') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tên</label>
                            <input type="text" name="lastname" id="ln" placeholder="Minh Khôi" class="form-control rounded-3" required value="{{ old('lastname') }}">
                            @error('lastname') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" id="emails" name="emails" class="form-control rounded-3" placeholder="example@gmail.com" required value="{{ old('emails') }}">
                            @error('emails') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mật khẩu</label>
                            <input type="password" id="password" name="password" class="form-control rounded-3" placeholder="Nhập mật khẩu" required>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nhập lại mật khẩu</label>
                            <input type="password" name="password_same" class="form-control rounded-3" placeholder="Xác nhận mật khẩu" required>
                            @error('password_same') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ngày sinh</label>
                            <input type="date" name="date" id="date" class="form-control rounded-3" required value="{{ old('date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold d-block">Giới tính</label>
                            <div class="d-flex gap-4 pt-2">
                                <div class="form-check">
                                    <input type="radio" name="gender" value="male" class="form-check-input" required id="male" @if('male' == old('gender')) checked @endif>
                                    <label class="form-check-label small" for="male">Nam</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" name="gender" value="female" class="form-check-input" required id="female" @if('female' == old('gender')) checked @endif>
                                    <label class="form-check-label small" for="female">Nữ</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">CCCD / Mã định danh (12 số)</label>
                            <input type="tel" id="cid" name="cid" class="form-control rounded-3" placeholder="0xxxxxxxxxxx" pattern="0[0-9]{11}" required value="{{ old('cid') }}">
                            @error('cid') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại (10 số)</label>
                            <input type="tel" id="phone" name="phone" class="form-control rounded-3" placeholder="0xxxxxxxxx" pattern="0[0-9]{9}" required value="{{ old('phone') }}">
                            @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Địa chỉ</label>
                            <input type="text" id="address" name="address" class="form-control rounded-3" placeholder="Nhập địa chỉ" required value="{{ old('address') }}">
                            @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gp w-100 py-2 fs-6 mt-4">
                        <i class="bx bx-user-plus me-1"></i> Tạo tài khoản
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
