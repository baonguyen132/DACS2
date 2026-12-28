@extends('GreenPoint.admin.layout')

@section('content')
    <div class="gp-card">
        <h5 class="fw-bold mb-3"><i class="bx bx-shield-alt-2 text-success me-1"></i> Nhật ký thao tác chống gian lận (Audit Log)</h5>
        <div class="table-responsive">
            <table class="gp-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Người thực hiện</th>
                        <th>Hành động</th>
                        <th>Đối tượng</th>
                        <th>Ghi chú</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="small text-muted text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="fw-semibold small">{{ $log->actor_name }}</td>
                            <td><span class="gp-badge gp-badge-gray font-monospace">{{ $log->action }}</span></td>
                            <td class="small text-muted">{{ class_basename($log->target_type ?? '') }} #{{ $log->target_id }}</td>
                            <td class="small">{{ $log->note ?: '—' }}</td>
                            <td class="small font-monospace text-muted">{{ $log->ip_address ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Chưa có nhật ký nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
@endsection

