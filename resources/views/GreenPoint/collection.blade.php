@extends('GreenPoint.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <span class="gp-badge gp-badge-green mb-2"><i class="bx bxs-battery-charging"></i> Thu gom pin cũ</span>
            <h2 class="fw-bold mb-1">Giao nộp & Theo dõi pin xanh</h2>
            <p class="text-muted mb-0">Mỗi giao dịch hợp lệ được ghi nhận đồng thời vào <strong>Green Point cá nhân</strong> và <strong>Green Class tập thể lớp</strong>.</p>
        </div>
        @auth
            <div class="d-flex gap-2">
                <div class="gp-card py-2 px-3 text-center">
                    <div class="small text-muted">Pin đã xác nhận</div>
                    <div class="fw-bold fs-5 text-success">{{ number_format($summary['total_qty']) }} viên</div>
                </div>
                <div class="gp-card py-2 px-3 text-center">
                    <div class="small text-muted">GP từ pin</div>
                    <div class="fw-bold fs-5 text-success">+{{ number_format($summary['total_gp']) }} GP</div>
                </div>
            </div>
        @endauth
    </div>

    <div class="row g-4 mb-4">
        {{-- Bảng điểm khởi tạo --}}
        <div class="col-lg-6">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-table text-success me-1"></i> Bảng điểm thu gom pin (khởi tạo)</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Loại pin</th>
                                <th>Quy cách</th>
                                <th class="text-end">Green Point</th>
                                <th class="text-end">Green Class</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($batteries as $b)
                                <tr>
                                    <td class="fw-semibold">{{ $b->name_battery }}</td>
                                    <td class="small text-muted">{{ $b->shape }} · {{ $b->size }}</td>
                                    <td class="text-end"><span class="gp-badge gp-badge-green">+{{ (int) round($b->point) }} điểm/viên</span></td>
                                    <td class="text-end"><span class="gp-badge gp-badge-blue">+{{ (int) round($b->point) }} điểm/viên</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Chưa có loại pin nào được cấu hình.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Quy trình & nguyên tắc an toàn --}}
        <div class="col-lg-6">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-shield-alt-2 text-success me-1"></i> Quy trình & Nguyên tắc an toàn</h5>
                <ol class="small ps-3 mb-3 d-flex flex-column gap-2">
                    <li>Học sinh mang pin đã qua sử dụng đến điểm thu gom của trường.</li>
                    <li>Nhân viên tiếp nhận kiểm tra và phân loại sơ bộ an toàn.</li>
                    <li>Nhân viên nhập loại pin, số lượng và cấp <strong>mã giao dịch duy nhất</strong>.</li>
                    <li>Hệ thống tự động cộng điểm vào <strong>Green Point cá nhân</strong> và <strong>Green Class lớp</strong>.</li>
                </ol>
                <div class="p-3 rounded-3 small border border-warning" style="background:var(--gp-amber-soft);color:#78350f;">
                    <div class="fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Lưu ý bắt buộc:</div>
                    <ul class="mb-0 ps-3">
                        <li>Chỉ tính pin được nhân viên điểm tiếp nhận xác nhận.</li>
                        <li>Không tính pin tháo rời, pin rò rỉ hoặc không đảm bảo an toàn.</li>
                        <li>Tuyệt đối không tự tháo, mở hoặc thử nghiệm pin.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Lịch sử giao dịch thu gom pin --}}
    <div class="gp-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0"><i class="bx bx-list-check text-success me-1"></i> Lịch sử giao dịch thu gom pin của tôi</h5>
            @if(Auth::check() && Auth::user()->canAccessPortal())
                <a href="{{ route('gp.admin.collections') }}" class="btn btn-sm btn-gp">
                    <i class="bx bx-plus-circle me-1"></i> Ghi nhận giao dịch mới
                </a>
            @endif
        </div>

        @guest
            <div class="text-center py-5">
                <i class="bx bx-lock-alt fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-3">Vui lòng đăng nhập để theo dõi lịch sử giao dịch thu gom pin và điểm thưởng của bạn.</p>
                <a href="{{ route('login.get') }}" class="btn btn-gp">Đăng nhập</a>
            </div>
        @else
            @if($transactions->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bx bxs-battery fs-1 opacity-50"></i>
                    <p class="mt-2 mb-0">Bạn chưa có giao dịch thu gom pin nào. Hãy mang pin cũ đến điểm thu gom của trường nhé!</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Mã giao dịch</th>
                                <th>Thời gian</th>
                                <th>Loại pin</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Green Point</th>
                                <th class="text-end">Green Class</th>
                                <th>Người xác nhận</th>
                                <th class="text-center">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                <tr>
                                    <td class="fw-bold font-monospace small">{{ $tx->code }}</td>
                                    <td class="small text-muted">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $tx->battery_type }}</td>
                                    <td class="text-center fw-semibold">{{ $tx->quantity }}</td>
                                    <td class="text-end fw-bold text-success">+{{ $tx->points }} GP</td>
                                    <td class="text-end fw-bold" style="color:var(--gp-class);">+{{ $tx->class_points_awarded }} đ</td>
                                    <td class="small">{{ $tx->confirmer?->name ?? '—' }}</td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $tx->status === 'confirmed' ? 'gp-badge-green' : ($tx->status === 'pending' ? 'gp-badge-amber' : 'gp-badge-red') }}">
                                            {{ $tx->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $transactions->links() }}</div>
            @endif
        @endguest
    </div>
@endsection

