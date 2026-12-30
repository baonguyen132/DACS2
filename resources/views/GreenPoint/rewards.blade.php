@extends('GreenPoint.layout')

@section('content')
    <div class="gp-eco-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="gp-badge gp-badge-green px-3 py-2 mb-3">
                    <i class="bx bxs-gift text-success me-1"></i> GREEN REWARDS – Đặc quyền thật trong trường học
                </span>
                <h1 class="fw-bold mb-2" style="color:var(--gp-forest);">Đổi điểm Xanh – Nhận đặc quyền thật!</h1>
                <p class="text-muted mb-3">
                    Điểm Green Point chỉ bị trừ <strong>khi Đoàn trường phê duyệt</strong>. Đã có hơn <strong>768+ đặc quyền</strong> thư viện, giấy chứng nhận và chuyến trải nghiệm sinh thái được trao cho học sinh!
                </p>
                @auth
                    <div class="d-inline-flex align-items-center gap-3 p-2 px-3 rounded-4 bg-white border shadow-sm">
                        <div>
                            <div class="small text-muted">Ví điểm khả dụng</div>
                            <div class="fs-4 fw-bold text-success">{{ number_format($user->point) }} GP</div>
                        </div>
                        <div class="border-start ps-3 small text-muted">
                            Đã dùng đổi quà<br><strong class="text-dark">{{ number_format($user->spent_points) }} GP</strong>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login.get') }}" class="btn btn-gp px-4 py-2">Đăng nhập để đổi quà</a>
                @endauth
            </div>
            <div class="col-lg-4 text-center">
                <img src="{{ asset('asset/image/3d/green-rewards.jpg') }}" alt="3D Đặc quyền xanh" class="gp-3d-island" width="210" height="210" style="width:210px;height:210px;object-fit:contain;">
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        @foreach($rewards as $idx => $rw)
            @php
                $canAfford = Auth::check() && Auth::user()->point >= $rw->points_required;
                $available = $rw->isAvailable();
                $claimed = max(0, $rw->quantity - $rw->remaining);
                $claimPct = $rw->quantity > 0 ? min(100, (int) round(($claimed / $rw->quantity) * 100)) : 0;
            @endphp
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="gp-card gp-card-hover h-100 d-flex flex-column">
                    <div class="gp-reward-banner gp-reward-theme-{{ $idx % 4 }}">
                        <span class="fs-2 lh-1"><i class="bx {{ $rw->icon }}"></i></span>
                        <span class="badge bg-white text-dark fs-6 fw-bold rounded-pill px-3 py-2 shadow-sm">
                            {{ $rw->points_required }} GP
                        </span>
                    </div>

                    <h6 class="fw-bold mb-2">{{ $rw->name }}</h6>
                    <p class="small text-muted flex-grow-1 mb-3">{{ $rw->description }}</p>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Đã đổi: <strong>{{ $claimed }}</strong> suất</span>
                            <span class="fw-semibold text-success">Còn {{ $rw->remaining }}/{{ $rw->quantity }}</span>
                        </div>
                        <div class="gp-progress" style="height:7px;">
                            <div class="gp-progress-bar gp-progress-bar-amber" style="width:{{ $claimPct }}%;"></div>
                        </div>
                    </div>

                    <div class="small border-top pt-2 mb-3 text-muted d-flex flex-column gap-1">
                        <div><i class="bx bx-check-circle text-success me-1"></i> Điều kiện: {{ $rw->condition_text ?: 'Theo quy định' }}</div>
                        @if($rw->manager_name)
                            <div><i class="bx bx-user-check text-primary me-1"></i> Phụ trách: {{ $rw->manager_name }}</div>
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
                                <i class="bx bx-gift me-1"></i> Đổi đặc quyền này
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

    @auth
        <div class="gp-card">
            <h5 class="fw-bold mb-3"><i class="bx bx-history text-success me-1"></i> Lịch sử & trạng thái yêu cầu đổi thưởng của tôi</h5>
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
                                    <td class="text-end fw-bold text-warning">{{ $rd->points_cost }} GP</td>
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
