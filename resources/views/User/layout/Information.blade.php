@extends('GreenPoint.layout')

@section('content')
@php
    $initials = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="row g-4">
    <div class="col-lg-4">
        <div class="gp-card text-center">
            <div class="gp-avatar gp-avatar-lg mx-auto mb-3">{{ $initials }}</div>
            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
            <p class="text-muted small mb-2">
                {{ $user->roleLabel() }}
                @if($user->class_name) · Lớp <strong>{{ $user->class_name }}</strong> @endif
            </p>
            @if($user->student_code)
                <span class="gp-badge gp-badge-green mb-3">Mã HS: {{ $user->student_code }}</span>
            @endif

            <div class="p-3 rounded-4 mt-2 mb-3" style="background:var(--gp-primary-soft);">
                <div class="small text-muted fw-semibold">Điểm Green Point hiện có</div>
                <div class="fs-2 fw-bold text-success">{{ number_format($user->point) }} GP</div>
            </div>

            <div class="row g-2 small">
                <div class="col-6">
                    <div class="p-2 rounded-3 bg-light">
                        <div class="text-muted">Pin đã nộp</div>
                        <div class="fw-bold text-dark fs-6">{{ number_format($user->total_batteries ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded-3 bg-light">
                        <div class="text-muted">Điểm Quiz</div>
                        <div class="fw-bold text-warning fs-6">{{ number_format($user->quiz_points ?? 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="gp-card">
            <h5 class="fw-bold mb-4"><i class="bx bx-user-circle text-success me-1"></i> Cập nhật thông tin cá nhân</h5>
            <form action="{{ route('information.update') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label for="fname" class="form-label small fw-semibold">Họ và tên</label>
                        <input type="text" name="fname" required value="{{ $user->name }}" id="fname" class="form-control rounded-3 py-2">
                    </div>
                    <div class="col-md-6">
                        <label for="dob" class="form-label small fw-semibold">Ngày sinh</label>
                        <input type="date" name="dob" required value="{{ $user->dob }}" class="form-control rounded-3 py-2" id="dob">
                    </div>
                    <div class="col-md-6">
                        <label for="pob" class="form-label small fw-semibold">Nơi sinh</label>
                        <input type="text" name="pob" required value="{{ $user->pob }}" class="form-control rounded-3 py-2" id="pob">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold d-block">Giới tính</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender_information" @if($user->gender == 'Male') checked @endif value="Male" required id="male">
                                <label class="form-check-label" for="male">Nam</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender_information" @if($user->gender == 'Female') checked @endif value="Female" required id="female">
                                <label class="form-check-label" for="female">Nữ</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label small fw-semibold">Địa chỉ</label>
                        <input type="text" name="address" required value="{{ $user->address }}" class="form-control rounded-3 py-2" id="address">
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-gp px-4"><i class="bx bx-save me-1"></i> Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
