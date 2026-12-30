@extends('GreenPoint.layout')

@section('content')
    <div class="gp-eco-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="gp-badge gp-badge-green px-3 py-2 mb-3">
                    <i class="bx bxs-battery-charging me-1"></i> Trạm Thu gom Pin Xanh · Sảnh A & Thư viện
                </span>
                <h1 class="fw-bold mb-2" style="color:var(--gp-forest);">Giao nộp & Theo dõi Pin cũ an toàn</h1>
                <p class="text-muted mb-3">
                    Mỗi viên pin hợp lệ được nhân viên xác nhận sẽ ghi điểm đồng thời vào <strong>Green Point cá nhân</strong> và <strong>Green Class tập thể lớp</strong>. Toàn trường đã thu hồi hơn <strong>18.400+ viên pin</strong> qua 8 đợt bàn giao an toàn!
                </p>
                @auth
                    <div class="d-flex flex-wrap gap-2">
                        <span class="gp-badge gp-badge-green fs-6 px-3 py-2">Đã nộp: {{ number_format($summary['total_qty']) }} viên</span>
                        <span class="gp-badge gp-badge-amber fs-6 px-3 py-2">Tích lũy từ pin: +{{ number_format($summary['total_gp']) }} GP</span>
                    </div>
                @else
                    <a href="{{ route('login.get') }}" class="btn btn-gp px-4">Đăng nhập xem sổ pin</a>
                @endauth
            </div>
            <div class="col-lg-4 text-center">
                <div id="gpBattery3DCanvas" class="gp-webgl-canvas gp-webgl-canvas-sm" style="width:100%;height:240px;overflow:hidden;" title="Kéo để xoay mô hình Pin 3D">
                    <img src="{{ asset('asset/image/3d/battery-recycle.svg') }}" alt="3D Thu gom pin" class="gp-3d-island" style="width:190px;height:190px;object-fit:contain;">
                </div>
                <span class="gp-3d-hint">
                    <i class="bx bx-cube-alt text-success"></i> Kéo để xoay Pin 3D · Three.js
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- 4 thẻ loại pin đầy màu sắc --}}
        <div class="col-lg-7">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-Category text-success me-1"></i> Bảng điểm quy đổi từng loại pin</h5>
                <div class="row g-3">
                    @php
                        $batThemes = [
                            ['bg' => 'gp-icon-green', 'icon' => 'bxs-battery-full'],
                            ['bg' => 'gp-icon-blue', 'icon' => 'bxs-battery-charging'],
                            ['bg' => 'gp-icon-amber', 'icon' => 'bx-disc'],
                            ['bg' => 'gp-icon-violet', 'icon' => 'bx-mobile-alt'],
                        ];
                    @endphp
                    @forelse($batteries as $idx => $b)
                        @php $th = $batThemes[$idx % 4]; @endphp
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 border h-100 d-flex align-items-center gap-3">
                                <span class="gp-icon-box {{ $th['bg'] }}">
                                    <i class="bx {{ $th['icon'] }}"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="fw-bold">{{ $b->name_battery }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $b->shape }} · {{ $b->size }}</div>
                                    <div class="mt-2 d-flex flex-wrap gap-1">
                                        <span class="gp-badge gp-badge-green">+{{ (int) round($b->point) }} GP</span>
                                        <span class="gp-badge gp-badge-blue">+{{ (int) round($b->point) }} Lớp</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-3">Chưa có loại pin nào được cấu hình.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Quy trình & nguyên tắc an toàn --}}
        <div class="col-lg-5">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-shield-alt-2 text-success me-1"></i> Quy trình 4 bước & An toàn</h5>
                <div class="d-flex flex-column gap-2 small mb-3">
                    <div class="p-2 px-3 rounded-3 bg-light"><strong>1.</strong> Đựng pin cũ trong hộp nhựa khô ráo, dán băng keo 2 cực pin điện thoại.</div>
                    <div class="p-2 px-3 rounded-3 bg-light"><strong>2.</strong> Bàn giao tại Trạm thu gom Sảnh A hoặc Thư viện giờ ra chơi.</div>
                    <div class="p-2 px-3 rounded-3 bg-light"><strong>3.</strong> Nhân viên kiểm đếm và cấp <strong>Mã giao dịch duy nhất</strong>.</div>
                    <div class="p-2 px-3 rounded-3 bg-light"><strong>4.</strong> Cộng điểm tức thì vào <strong>Green Point</strong> & <strong>Green Class</strong>.</div>
                </div>
                <div class="p-3 rounded-4 small border border-warning" style="background:var(--gp-amber-soft);color:#78350f;">
                    <div class="fw-bold mb-1"><i class="bx bxs-error-circle me-1"></i> Lưu ý an toàn bắt buộc:</div>
                    <ul class="mb-0 ps-3">
                        <li>Không tính điểm pin tháo rời hoặc pin rò rỉ mất an toàn.</li>
                        <li>Tuyệt đối không tự tháo vỏ, đập bẹp hoặc đốt thử pin.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Lịch sử giao dịch thu gom pin --}}
    <div class="gp-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0"><i class="bx bx-list-check text-success me-1"></i> Sổ giao dịch thu gom pin của tôi</h5>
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
                                    <td class="fw-semibold">{{ $tx->battery_type }}</td>
                                    <td class="text-center fw-bold">{{ $tx->quantity }}</td>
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

@section('scripts')
<script type="module">
    import { initBatteryShowcase3D } from "{{ asset('asset/javascript/greenpoint-3d.js') }}?v={{ @filemtime(public_path('asset/javascript/greenpoint-3d.js')) ?: '4.0' }}";
    initBatteryShowcase3D('gpBattery3DCanvas');
</script>
@endsection
