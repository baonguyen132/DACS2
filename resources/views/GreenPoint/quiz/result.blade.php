@extends('GreenPoint.layout')

@section('content')
    @php
        $totalQ = max(1, (int) $attempt->total_questions);
        $wrongCount = max(0, $totalQ - (int) $attempt->correct_count);
        $pct = (int) round(((int) $attempt->correct_count / $totalQ) * 100);
        $cheer = match(true) {
            $pct >= 90 => ['label' => 'Xuất sắc! Bậc thầy Kiến thức Xanh!', 'icon' => '🏆'],
            $pct >= 70 => ['label' => 'Làm rất tốt! Bạn nắm vững kiến thức xanh!', 'icon' => '🌟'],
            $pct >= 50 => ['label' => 'Khá tốt! Xem lại lời giải để hoàn thiện nhé!', 'icon' => '👏'],
            default    => ['label' => 'Cố gắng hơn ở thử thách tuần sau nhé!', 'icon' => '💪'],
        };
    @endphp
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="gp-hero text-center mb-4">
                <div class="position-relative" style="z-index:1;">
                    <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2 mb-3">
                        <i class="bx bx-check-double me-1"></i> Đã hoàn thành · {{ $quizWeek->title }}
                    </span>

                    <div class="fs-1 mb-1">{{ $cheer['icon'] }}</div>
                    <div class="display-3 fw-bold my-1">+{{ $attempt->score }} GP</div>
                    <p class="fs-5 mb-3 opacity-95">{{ $cheer['label'] }}</p>

                    <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-2 fs-6">
                            <i class="bx bxs-check-circle me-1"></i>{{ $attempt->correct_count }} đúng
                        </span>
                        <span class="badge bg-danger bg-opacity-75 rounded-pill px-3 py-2 fs-6">
                            <i class="bx bxs-x-circle me-1"></i>{{ $wrongCount }} chưa đúng
                        </span>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">
                            <i class="bx bxs-pie-chart-alt-2 me-1"></i>{{ $pct }}% chính xác
                        </span>
                    </div>

                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('home') }}" class="btn btn-light text-success fw-bold rounded-3 px-4 py-2 shadow-sm">
                            <i class="bx bx-home-alt me-1"></i> Về trang chủ
                        </a>
                        <a href="{{ route('rewards.index') }}" class="btn btn-warning text-dark fw-bold rounded-3 px-4 py-2 shadow-sm">
                            <i class="bx bx-gift me-1"></i> Đổi đặc quyền xanh
                        </a>
                        <a href="{{ route('quiz.index') }}" class="btn btn-outline-light fw-bold rounded-3 px-4 py-2">
                            <i class="bx bx-history me-1"></i> Xem lịch sử Quiz
                        </a>
                    </div>
                </div>
            </div>

            <div class="gp-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0"><i class="bx bx-list-ul text-success me-1"></i> Xem lại đáp án & lời giải thích</h5>
                    <span class="small text-muted">{{ $attempt->correct_count }}/{{ $attempt->total_questions }} câu đúng</span>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach($reviewItems as $idx => $item)
                        @php $q = $item['question']; @endphp
                        <div class="p-3 p-md-4 rounded-4 border-2 border {{ $item['is_correct'] ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }}">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge {{ $item['is_correct'] ? 'bg-success' : 'bg-danger' }} rounded-pill px-2 py-1">Câu {{ $idx + 1 }}</span>
                                    <span class="gp-badge gp-badge-blue">{{ $q->topicLabel() }}</span>
                                </div>
                                <span class="gp-badge {{ $item['is_correct'] ? 'gp-badge-green' : 'gp-badge-red' }}">
                                    {{ $item['is_correct'] ? 'Đúng (+' . $quizWeek->points_per_question . ' GP)' : 'Chưa đúng (0 GP)' }}
                                </span>
                            </div>

                            <div class="fw-bold mb-3">{{ $q->question_text }}</div>

                            <div class="d-flex flex-column gap-2 small">
                                <div class="p-2 px-3 rounded-3 bg-white border {{ $item['is_correct'] ? 'border-success' : 'border-danger' }}">
                                    <span class="text-muted">Bạn chọn:</span>
                                    <strong class="{{ $item['is_correct'] ? 'text-success' : 'text-danger' }} ms-1">
                                        {{ $item['user_answer'] ? ($item['user_answer'] . '. ' . ($q->options[$item['user_answer']] ?? '')) : 'Chưa trả lời' }}
                                    </strong>
                                </div>
                                @if(!$item['is_correct'])
                                    <div class="p-2 px-3 rounded-3 bg-white border border-success">
                                        <span class="text-muted">Đáp án đúng:</span>
                                        <strong class="text-success ms-1">
                                            {{ $q->correct_option }}. {{ $q->options[$q->correct_option] ?? '' }}
                                        </strong>
                                    </div>
                                @endif
                            </div>

                            @if($q->explanation)
                                <div class="small mt-3 p-2 px-3 rounded-3 bg-white bg-opacity-75 text-dark">
                                    <i class="bx bxs-bulb text-warning me-1"></i> <strong>Giải thích:</strong> {{ $q->explanation }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
