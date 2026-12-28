@extends('GreenPoint.admin.layout')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3"><i class="bx bx-group text-primary me-1"></i> Cộng điểm Green Class tập thể lớp</h5>
                <form method="POST" action="{{ route('gp.admin.emulation.class') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Chọn lớp</label>
                        <select name="school_class_id" class="form-select form-select-sm rounded-3" required>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">Lớp {{ $cls->name }} (Hiện tại: {{ $cls->current_week_points }} đ)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Loại hoạt động</label>
                            <select name="source_type" class="form-select form-select-sm rounded-3" required>
                                <option value="event">Ngày hội thu gom pin (+20)</option>
                                <option value="propaganda">Hoạt động tuyên truyền (+10)</option>
                                <option value="weekly_challenge">Thử thách môi trường tuần (+10)</option>
                                <option value="adjustment">Điều chỉnh</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Điểm cộng</label>
                            <input type="number" name="points" class="form-control form-control-sm rounded-3" value="10" min="1" max="200" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mô tả / xác nhận</label>
                        <input type="text" name="description" class="form-control form-control-sm rounded-3" placeholder="Lớp hoàn thành thử thách tuần..." required>
                    </div>
                    <button class="btn btn-gp-class w-100">Cộng điểm Green Class</button>
                </form>
            </div>

            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3"><i class="bx bx-user-check text-success me-1"></i> Cộng GP hoạt động môi trường</h5>
                <form method="POST" action="{{ route('gp.admin.emulation.student') }}">
                    @csrf
                    <div class="mb-2">
                        <select name="user_id" class="form-select form-select-sm rounded-3" required>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}">{{ $st->name }} (Lớp {{ $st->class_name ?: '—' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8"><input type="text" name="title" class="form-control form-control-sm rounded-3" placeholder="Tên hoạt động..." required></div>
                        <div class="col-4"><input type="number" name="points" class="form-control form-control-sm rounded-3" value="10" min="1" max="100" required></div>
                    </div>
                    <button class="btn btn-gp w-100">Cộng GP cá nhân</button>
                </form>
            </div>

            @if($user->isAdmin())
                <div class="gp-card border-warning">
                    <h5 class="fw-bold mb-2"><i class="bx bx-lock-alt text-warning me-1"></i> Khóa sổ thi đua tuần {{ $weekKey }}</h5>
                    <p class="small text-muted mb-3">Lưu lịch sử điểm Green Class & điểm thi đua tuần, đồng thời đặt lại điểm tuần mới của tất cả các lớp về 0.</p>
                    <form method="POST" action="{{ route('gp.admin.emulation.lock') }}" onsubmit="return confirm('Xác nhận khóa sổ tuần {{ $weekKey }} và đặt lại điểm tuần về 0?')">
                        @csrf
                        <input type="hidden" name="week_key" value="{{ $weekKey }}">
                        <button class="btn btn-warning fw-bold w-100 rounded-3">Khóa sổ tuần & tổng hợp</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="col-lg-7">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3">Điểm Green Class tuần hiện tại ({{ $weekKey }})</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Lớp</th><th class="text-end">Điểm tuần</th><th class="text-end">Thi đua quy đổi</th></tr>
                        </thead>
                        <tbody>
                            @foreach($classes as $cls)
                                <tr>
                                    <td class="fw-bold">Lớp {{ $cls->name }}</td>
                                    <td class="text-end fw-bold" style="color:var(--gp-class);">{{ $cls->current_week_points }} đ</td>
                                    <td class="text-end"><span class="gp-badge gp-badge-blue">+{{ number_format(\App\Models\SchoolClass::emulationScoreFor($cls->current_week_points), 1) }} đ</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="gp-card">
                <h5 class="fw-bold mb-3">Lịch sử cộng điểm Green Class gần đây</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Lớp</th><th>Nguồn</th><th>Nội dung</th><th class="text-end">Điểm</th></tr>
                        </thead>
                        <tbody>
                            @forelse($classTransactions as $ctx)
                                <tr>
                                    <td class="fw-bold small">{{ $ctx->class_name }}</td>
                                    <td><span class="gp-badge gp-badge-blue">{{ $ctx->sourceLabel() }}</span></td>
                                    <td class="small">{{ $ctx->description }}</td>
                                    <td class="text-end fw-bold {{ $ctx->status === 'revoked' ? 'text-danger text-decoration-line-through' : 'text-primary' }}">
                                        +{{ $ctx->points }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Chưa có giao dịch.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

