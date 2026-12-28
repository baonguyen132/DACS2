@extends('GreenPoint.admin.layout')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3"><i class="bx bx-plus-circle text-success me-1"></i> Thêm đặc quyền mới</h5>
                <form method="POST" action="{{ route('gp.admin.rewards.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tên đặc quyền</label>
                        <input type="text" name="name" class="form-control form-control-sm rounded-3" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Điểm GP</label>
                            <input type="number" name="points_required" class="form-control form-control-sm rounded-3" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Số lượng</label>
                            <input type="number" name="quantity" class="form-control form-control-sm rounded-3" min="1" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Điều kiện</label>
                        <input type="text" name="condition_text" class="form-control form-control-sm rounded-3" placeholder="Một lần đổi / Một tuần...">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Người phụ trách</label>
                        <input type="text" name="manager_name" class="form-control form-control-sm rounded-3" placeholder="Đoàn trường / Thư viện...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mô tả</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm rounded-3"></textarea>
                    </div>
                    <button class="btn btn-gp w-100">Thêm đặc quyền</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3">Duyệt yêu cầu đổi thưởng (Trừ GP khi duyệt)</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Mã YC</th><th>Học sinh</th><th>Đặc quyền</th><th class="text-end">GP</th><th class="text-center">Trạng thái</th><th class="text-end">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            @forelse($redemptions as $rd)
                                <tr>
                                    <td class="font-monospace small fw-bold">{{ $rd->code }}</td>
                                    <td class="small">
                                        <div class="fw-semibold">{{ $rd->user?->name }}</div>
                                        <div class="text-muted">Số dư: {{ $rd->user?->point }} GP</div>
                                    </td>
                                    <td class="small fw-semibold">{{ $rd->reward?->name }}</td>
                                    <td class="text-end fw-bold">{{ $rd->points_cost }}</td>
                                    <td class="text-center"><span class="gp-badge {{ $rd->statusBadgeClass() }}">{{ $rd->statusLabel() }}</span></td>
                                    <td class="text-end text-nowrap">
                                        @if($rd->status === 'pending')
                                            <form method="POST" action="{{ route('gp.admin.rewards.approve', $rd->id) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-gp py-1 px-2">Duyệt</button>
                                            </form>
                                            <form method="POST" action="{{ route('gp.admin.rewards.reject', $rd->id) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger py-1 px-2 rounded-3">Từ chối</button>
                                            </form>
                                        @elseif($rd->status === 'approved')
                                            <form method="POST" action="{{ route('gp.admin.rewards.deliver', $rd->id) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-gp-class py-1 px-2">Đã trao</button>
                                            </form>
                                        @else
                                            <span class="small text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có yêu cầu đổi thưởng nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $redemptions->links() }}</div>
            </div>

            <div class="gp-card">
                <h5 class="fw-bold mb-3">Danh mục đặc quyền hiện có</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Đặc quyền</th><th class="text-end">GP</th><th class="text-center">Còn lại</th><th>Phụ trách</th></tr>
                        </thead>
                        <tbody>
                            @foreach($rewards as $rw)
                                <tr>
                                    <td class="fw-semibold small">{{ $rw->name }}</td>
                                    <td class="text-end"><span class="gp-badge gp-badge-green">{{ $rw->points_required }} GP</span></td>
                                    <td class="text-center small">{{ $rw->remaining }}/{{ $rw->quantity }}</td>
                                    <td class="small text-muted">{{ $rw->manager_name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

