@extends('GreenPoint.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <span class="gp-badge gp-badge-green mb-2"><i class="bx bx-gift"></i> GREEN REWARDS – Đặc quyền xanh</span>
            <h2 class="fw-bold mb-1">Đổi điểm nhận đặc quyền thực tế</h2>
            <p class="text-muted mb-0">
                Điểm chỉ bị trừ <strong>khi Đoàn trường phê duyệt</strong>. Không quy đổi thành tiền mặt.
            </p>
        </div>
        @auth
            <div class="gp-card py-2 px-4 d-flex align-items-center gap-3">
                <div>
                    <div class="small text-muted">Số dư khả dụng</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($user->point) }} GP</div>
                </div>
                <i class="bx bxs-coin-stack fs-1 text-success opacity-75"></i>
            </div>
        @endauth
    </div>

    <div class="row g-3 mb-5">
        @foreach($rewards as $rw)
            @php
                $canAfford = Auth::check() && Auth::user()->point >= $rw->points_required;
                $available = $rw->isAvailable();
            @endphp
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="gp-card gp-card-hover h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="gp-icon-box {{ $available ? 'gp-icon-green' : 'gp-icon-red' }}">
                            <i class="bx {{ $rw->icon }}"></i>
                        </span>
                        <span class="gp-badge gp-badge-green fs-6">{{ $rw->points_required }} GP</span>
                    </div>
                    <h6 class="fw-bold mb-2">{{ $rw->name }}</h6>
                    <p class="small text-muted flex-grow-1 mb-3">{{ $rw->description }}</p>

                    <div class="small border-top pt-2 mb-3 text-muted d-flex flex-column gap-1">
                        <div><i class="bx bx-package me-1"></i> Còn lại: <strong class="text-dark">{{ $rw->remaining }}/{{ $rw->quantity }}</strong></div>
                        <div><i class="bx bx-check-circle me-1"></i> Điều kiện: {{ $rw->condition_text ?: 'Theo quy định' }}</div>
                        @if($rw->manager_name)
                            <div><i class="bx bx-user-check me-1"></i> Phụ trách: {{ $rw->manager_name }}</div>
                        @endif
                    </div>

                    @auth
                        @if(!$available)
                            <button class="btn btn-light border w-100 rounded-3" disabled>Tạm hết suất</button>
                        @elseif(!$canAfford)
                            <button class="btn btn-light border w-100 rounded-3 text-muted" disabled>
                                Cần thêm {{ $rw->points_required - Auth::user()->point }} GP
                            </button>
                        @else
                            <button class="btn btn-gp w-100" data-bs-toggle="modal" data-bs-target="#redeemModal{{ $rw->id }}">
                                Gửi yêu cầu đổi
                            </button>

                            <div class="modal fade" id="redeemModal{{ $rw->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" action="{{ route('rewards.request', $rw->id) }}" class="modal-content border-0 rounded-4 shadow">
                                        @csrf
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Xác nhận đổi đặc quyền</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="p-3 rounded-3 mb-3" style="background:var(--gp-primary-soft);">
                                                <div class="fw-bold text-success">{{ $rw->name }}</div>
                                                <div class="small text-muted mt-1">Số điểm yêu cầu: <strong class="text-dark">{{ $rw->points_required }} GP</strong> · Số dư hiện tại: <strong class="text-dark">{{ Auth::user()->point }} GP</strong></div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Ghi chú cho người phụ trách (không bắt buộc)</label>
                                                <textarea name="note" rows="2" class="form-control rounded-3" placeholder="Ví dụ: Em mong muốn nhận vào chiều thứ 5..."></textarea>
                                            </div>
                                            <div class="small text-muted">
                                                <i class="bx bx-info-circle me-1"></i> Điểm sẽ <strong>chưa bị trừ</strong> khi bạn gửi yêu cầu. Nếu bị từ chối hoặc bạn hủy trước khi duyệt, điểm không bị mất.
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Đóng</button>
                                            <button type="submit" class="btn btn-gp">Gửi yêu cầu</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login.get') }}" class="btn btn-gp-outline w-100">Đăng nhập để đổi</a>
                    @endauth
                </div>
            </div>
        @endforeach
    </div>

    {{-- Lịch sử đổi thưởng --}}
    @auth
        <div class="gp-card">
            <h5 class="fw-bold mb-3"><i class="bx bx-history text-success me-1"></i> Lịch sử & trạng thái yêu cầu đổi thưởng</h5>
            @if($myRedemptions->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bx bx-package fs-1 opacity-50"></i>
                    <p class="small mb-0 mt-1">Bạn chưa gửi yêu cầu đổi đặc quyền nào.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Mã YC</th>
                                <th>Đặc quyền</th>
                                <th class="text-end">Điểm</th>
                                <th>Ngày gửi</th>
                                <th class="text-center">Trạng thái</th>
                                <th>Ghi chú / Phản hồi</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myRedemptions as $rd)
                                <tr>
                                    <td class="font-monospace small fw-bold">{{ $rd->code }}</td>
                                    <td class="fw-semibold">{{ $rd->reward?->name ?? 'Đã xóa' }}</td>
                                    <td class="text-end fw-bold">{{ $rd->points_cost }} GP</td>
                                    <td class="small text-muted">{{ $rd->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $rd->statusBadgeClass() }}">{{ $rd->statusLabel() }}</span>
                                    </td>
                                    <td class="small text-muted">{{ $rd->admin_note ?: ($rd->note ?: '—') }}</td>
                                    <td class="text-end">
                                        @if($rd->status === 'pending')
                                            <form method="POST" action="{{ route('rewards.cancel', $rd->id) }}" onsubmit="return confirm('Hủy yêu cầu đổi thưởng này? Điểm sẽ không bị trừ.');">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger rounded-3">Hủy</button>
                                            </form>
                                        @else
                                            <span class="small text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $myRedemptions->links() }}</div>
            @endif
        </div>
    @endauth
@endsection

