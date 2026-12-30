@extends('GreenPoint.layout')

@section('content')
    <div class="gp-eco-hero mb-4 py-4 px-4 px-md-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="gp-badge gp-badge-amber px-3 py-2 mb-2">
                    <i class="bx bx-brain me-1"></i> GREEN QUIZ – Thử thách trí tuệ xanh mỗi tuần
                </span>
                <h1 class="fw-bold mb-2" style="color:var(--gp-forest);font-size:2rem;line-height:1.25;">{{ $quizWeek ? $quizWeek->title : 'Thử thách Kiến thức Môi trường tuần mới' }}</h1>
                <p class="text-muted mb-3" style="max-width:600px;">
                    {{ $quizWeek ? $quizWeek->description : '10 câu hỏi về an toàn pin, phân loại rác thải nguy hại và kinh tế tuần hoàn.' }}
                </p>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($quizWeek)
                        @auth
                            @if($attempt && $attempt->status === 'submitted')
                                <a href="{{ route('quiz.result', $attempt->id) }}" class="btn btn-gp px-4 py-2">
                                    <i class="bx bx-check-double me-1"></i> Xem lại kết quả ({{ $attempt->score }}/{{ $quizWeek->maxScore() }} GP)
                                </a>
                            @elseif($quizWeek->isOpen())
                                <form method="POST" action="{{ route('quiz.start') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-gp px-4 py-2">
                                        <i class="bx bx-play-circle fs-5 align-middle me-1"></i>
                                        {{ $attempt && $attempt->status === 'in_progress' ? 'Tiếp tục làm bài' : 'Bắt đầu thử thách tuần' }}
                                    </button>
                                </form>
                            @else
                                <span class="gp-badge gp-badge-gray fs-6 px-3 py-2">Bộ câu hỏi tuần này đã khóa</span>
                            @endif
                        @else
                            <a href="{{ route('login.get') }}" class="btn btn-gp px-4 py-2">Đăng nhập để tham gia</a>
                        @endauth
                        @if($quizWeek->closes_at)
                            <span class="gp-badge gp-badge-blue px-3 py-2">
                                <i class="bx bx-time-five me-1"></i> Hạn đóng: {{ $quizWeek->closes_at->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <img src="{{ asset('asset/image/3d/green-quiz.jpg') }}" alt="3D Green Quiz" width="220" height="220"
                     style="width:220px;height:220px;object-fit:contain;mix-blend-mode:multiply;border-radius:24px;">
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-book-content text-warning me-1"></i> Thể lệ & quy định chấm điểm</h5>
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="p-3 rounded-4 text-center border border-success border-opacity-25" style="background:linear-gradient(180deg,#f0fdf4,#ffffff);">
                            <div class="fw-bold fs-3 text-success">+2 GP</div>
                            <div class="small text-muted fw-semibold">Mỗi câu đúng</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-4 text-center border border-warning border-opacity-25" style="background:linear-gradient(180deg,#fffbeb,#ffffff);">
                            <div class="fw-bold fs-3 text-warning">{{ $quizWeek ? $quizWeek->maxScore() : 20 }} GP</div>
                            <div class="small text-muted fw-semibold">Tối đa / tuần</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-4 text-center border border-info border-opacity-25" style="background:linear-gradient(180deg,#f0f9ff,#ffffff);">
                            <div class="fw-bold fs-3 text-primary">{{ $quizWeek ? $quizWeek->duration_minutes : 6 }} phút</div>
                            <div class="small text-muted fw-semibold">Thời gian làm bài</div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bxs-check-circle text-success fs-5 flex-shrink-0"></i>
                        <span>Mỗi học sinh chỉ có <strong>1 lượt thi tính điểm</strong> trong tuần.</span>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bx-shuffle text-primary fs-5 flex-shrink-0"></i>
                        <span>Câu hỏi và thứ tự đáp án được <strong>xáo trộn ngẫu nhiên</strong> đảm bảo công bằng.</span>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bxs-lock-alt text-warning fs-5 flex-shrink-0"></i>
                        <span>Không được quay lại sửa câu trả lời đã nộp.</span>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bxs-info-circle text-info fs-5 flex-shrink-0"></i>
                        <span>Điểm GREEN QUIZ <strong>chỉ cộng vào Green Point cá nhân</strong>, không cộng vào điểm thi đua lớp Green Class.</span>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bxs-bulb text-warning fs-5 flex-shrink-0"></i>
                        <span>Sau khi nộp bài, xem ngay <strong>đáp án đúng và lời giải thích chi tiết</strong>.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-category text-success me-1"></i> 5 Chủ đề kiến thức</h5>
                @php
                    $topicStyles = [
                        'pin' => ['icon' => 'bxs-battery-charging', 'bg' => 'gp-icon-green', 'desc' => 'Cấu tạo, phân loại & điện áp'],
                        'an_toan' => ['icon' => 'bx-shield-alt-2', 'bg' => 'gp-icon-amber', 'desc' => 'Phòng rò rỉ, chập cháy & bảo quản'],
                        'thu_gom' => ['icon' => 'bx-recycle', 'bg' => 'gp-icon-blue', 'desc' => 'Quy trình bàn giao & tính điểm'],
                        'moi_truong' => ['icon' => 'bx-world', 'bg' => 'gp-icon-green', 'desc' => 'Bảo vệ đất, nước & sinh thái'],
                        'tai_che' => ['icon' => 'bx-refresh', 'bg' => 'gp-icon-violet', 'desc' => 'Kinh tế tuần hoàn & tái sử dụng'],
                    ];
                @endphp
                <div class="d-flex flex-column gap-2">
                    @foreach($topics as $key => $label)
                        @php $ts = $topicStyles[$key] ?? ['icon' => 'bx-leaf', 'bg' => 'gp-icon-green', 'desc' => 'Kiến thức xanh']; @endphp
                        <div class="p-2 px-3 rounded-4 border d-flex align-items-center gap-3">
                            <span class="gp-icon-box {{ $ts['bg'] }}" style="width:40px;height:40px;font-size:1.2rem;border-radius:12px;">
                                <i class="bx {{ $ts['icon'] }}"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="fw-bold small">{{ $label }}</div>
                                <div class="text-muted" style="font-size:.74rem;">{{ $ts['desc'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @auth
        @if($history->isNotEmpty())
            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0"><i class="bx bx-history text-success me-1"></i> Lịch sử các tuần đã tham gia</h5>
                    <span class="gp-badge gp-badge-green">{{ $history->count() }} lượt hoàn thành</span>
                </div>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Bộ câu hỏi tuần</th>
                                <th class="text-center" style="min-width:140px;">Kết quả</th>
                                <th class="text-end">Điểm nhận</th>
                                <th>Thời gian nộp</th>
                                <th class="text-end">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $h)
                                @php
                                    $pct = $h->total_questions > 0 ? round(($h->correct_count / $h->total_questions) * 100) : 0;
                                @endphp
                                <tr>
                                    <td class="fw-semibold small">{{ $h->quizWeek?->title ?? '—' }}</td>
                                    <td class="text-center">
                                        <div class="small fw-bold mb-1">{{ $h->correct_count }}/{{ $h->total_questions }} câu ({{ $pct }}%)</div>
                                        <div class="gp-progress" style="height:6px;max-width:120px;margin:0 auto;">
                                            <div class="gp-progress-bar {{ $pct >= 70 ? '' : 'gp-progress-bar-amber' }}" style="width:{{ $pct }}%;"></div>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="gp-badge gp-badge-green fw-bold">+{{ $h->score }} GP</span>
                                    </td>
                                    <td class="small text-muted text-nowrap">{{ $h->submitted_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('quiz.result', $h->id) }}" class="btn btn-sm btn-gp-outline py-1 px-3">Xem đáp án</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endauth
@endsection
