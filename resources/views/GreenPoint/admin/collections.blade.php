@extends('GreenPoint.admin.layout')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="gp-card">
                <h5 class="fw-bold mb-3"><i class="bx bx-plus-circle text-success me-1"></i> Tiếp nhận pin thu gom</h5>
                <form method="POST" action="{{ route('gp.admin.collections.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Học sinh</label>
                        <select name="user_id" class="form-select rounded-3" required>
                            <option value="">-- Chọn học sinh --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}">
                                    {{ $st->name }} ({{ $st->student_code ?: 'ID '.$st->id }} · Lớp {{ $st->class_name ?: '—' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Loại pin</label>
                        <select name="battery_id" class="form-select rounded-3" required>
                            @foreach($batteries as $b)
                                <option value="{{ $b->id }}">{{ $b->name_battery }} (+{{ (int) round($b->point) }} điểm/viên)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Số lượng viên</label>
                        <input type="number" name="quantity" class="form-control rounded-3" min="1" max="500" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ghi chú kiểm tra an toàn</label>
                        <input type="text" name="note" class="form-control rounded-3" placeholder="Pin nguyên vẹn, không rò rỉ...">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="confirm_now" value="1" id="confirmNow" checked>
                        <label class="form-check-label small" for="confirmNow">
                            Xác nhận ngay & cộng đồng thời <strong>Green Point + Green Class</strong>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-gp w-100">Ghi nhận giao dịch</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Danh sách giao dịch thu gom pin</h5>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm rounded-3" placeholder="Tìm mã GD, tên, lớp...">
                        <select name="status" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            <option value="">Tất cả trạng thái</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã thu hồi</option>
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Mã GD</th>
                                <th>Học sinh</th>
                                <th>Pin / SL</th>
                                <th class="text-end">GP / Lớp</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                                <tr>
                                    <td class="font-monospace small fw-bold">{{ $tx->code }}</td>
                                    <td>
                                        <div class="fw-semibold small">{{ $tx->user?->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:.75rem;">Lớp {{ $tx->class_name ?: '—' }} · {{ $tx->created_at->format('d/m H:i') }}</div>
                                    </td>
                                    <td class="small">{{ $tx->battery_type }} × <strong>{{ $tx->quantity }}</strong></td>
                                    <td class="text-end small">
                                        <div class="text-success fw-bold">+{{ $tx->points }} GP</div>
                                        <div style="color:var(--gp-class);">+{{ $tx->class_points_awarded }} lớp</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $tx->status === 'confirmed' ? 'gp-badge-green' : ($tx->status === 'pending' ? 'gp-badge-amber' : 'gp-badge-red') }}">
                                            {{ $tx->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if($tx->status === 'pending')
                                            <form method="POST" action="{{ route('gp.admin.collections.confirm', $tx->id) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-gp py-1 px-2">Xác nhận</button>
                                            </form>
                                        @elseif($tx->status === 'confirmed' && $user->isAdmin())
                                            <form method="POST" action="{{ route('gp.admin.collections.revoke', $tx->id) }}" class="d-inline" onsubmit="const r = prompt('Nhập lý do thu hồi giao dịch:'); if(!r) return false; this.reason.value = r;">
                                                @csrf
                                                <input type="hidden" name="reason" value="">
                                                <button class="btn btn-sm btn-outline-danger py-1 px-2 rounded-3">Thu hồi</button>
                                            </form>
                                        @else
                                            <span class="small text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có giao dịch nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $transactions->links() }}</div>
            </div>
        </div>
    </div>
@endsection

