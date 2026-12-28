@extends('GreenPoint.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="gp-hero text-center mb-4">
                <span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2 mb-2">
                    <i class="bx bx-check-double me-1"></i> Đã hoàn thành · {{ $quizWeek->title }}
                </span>
                <div class="display-3 fw-bold my-2">+{{ $attempt->score }} GP</div>
                <p class="fs-5 mb-3">
                    Bạn trả lời đúng <strong>{{ $attempt->correct_count }} / {{ $attempt->total_questions }}</strong> câu hỏi.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('home') }}" class="btn btn-light text-success fw-bold rounded-3">Về trang chủ</a>
                    <a href="{{ route('rewards.index') }}" class="btn btn-outline-light fw-bold rounded-3">Đổi đặc quyền xanh</a>
                </div>
            </div>

            <div class="gp-card">
                <h5 class="fw-bold mb-3"><i class="bx bx-list-ul text-success me-1"></i> Xem lại đáp án & lời giải thích</h5>
                <div class="d-flex flex-column gap-3">
                    @foreach($reviewItems as $idx => $item)
                        @php $q = $item['question']; @endphp
                        <div class="p-3 rounded-3 border {{ $item['is_correct'] ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold small">Câu {{ $idx + 1 }} · {{ $q->topicLabel() }}</span>
                                <span class="gp-badge {{ $item['is_correct'] ? 'gp-badge-green' : 'gp-badge-red' }}">
                                    {{ $item['is_correct'] ? 'Đúng (+' . $quizWeek->points_per_question . ' GP)' : 'Chưa đúng (0 GP)' }}
                                </span>
                            </div>
                            <div class="fw-semibold mb-2">{{ $q->question_text }}</div>
                            <div class="small mb-1">
                                Bạn chọn: <strong>{{ $item['user_answer'] ? ($item['user_answer'] . '. ' . ($q->options[$item['user_answer']] ?? '')) : 'Chưa trả lời' }}</strong>
                            </div>
                            @if(!$item['is_correct'])
                                <div class="small text-success mb-1">
                                    Đáp án đúng: <strong>{{ $q->correct_option }}. {{ $q->options[$q->correct_option] ?? '' }}</strong>
                                </div>
                            @endif
                            @if($q->explanation)
                                <div class="small text-muted mt-2 pt-2 border-top border-secondary border-opacity-25">
                                    <i class="bx bx-bulb text-warning me-1"></i> {{ $q->explanation }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

