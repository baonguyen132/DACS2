@extends('LoginSignUp.format')

@section('content')
<div class="gp-auth-shell">
    <div class="container" style="max-width:720px;">
        <div class="text-center mb-4">
            <span class="gp-brand-icon mb-3" style="width:56px;height:56px;font-size:1.8rem;"><i class="bx bx-leaf"></i></span>
            <h2 class="fw-bold mb-1">Chọn không gian làm việc</h2>
            <p class="text-muted mb-0">Bạn muốn truy cập trang học sinh hay bảng điều khiển quản lý GREEN POINT?</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <a href="{{ route('home') }}" class="gp-card gp-card-hover gp-action-accent-green text-decoration-none text-dark text-center d-flex flex-column align-items-center py-5 h-100">
                    <span class="gp-icon-box gp-icon-green mb-3" style="width:68px;height:68px;font-size:2rem;border-radius:18px;">
                        <i class="bx bx-home-alt"></i>
                    </span>
                    <h4 class="fw-bold mb-2">Trang học sinh</h4>
                    <p class="small text-muted mb-0">Xem điểm Green Point, thu gom pin, chơi GREEN QUIZ và đổi đặc quyền xanh.</p>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('gp.admin.dashboard') }}" class="gp-card gp-card-hover gp-action-accent-blue text-decoration-none text-dark text-center d-flex flex-column align-items-center py-5 h-100">
                    <span class="gp-icon-box gp-icon-blue mb-3" style="width:68px;height:68px;font-size:2rem;border-radius:18px;">
                        <i class="bx bx-shield-quarter"></i>
                    </span>
                    <h4 class="fw-bold mb-2">Quản trị GREEN POINT</h4>
                    <p class="small text-muted mb-0">Tiếp nhận pin, duyệt đổi thưởng, quản lý câu hỏi và thi đua lớp Green Class.</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
