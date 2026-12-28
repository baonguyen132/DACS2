@extends('GreenPoint.layout')

@section('content')
    <div class="gp-hero mb-4" style="background: linear-gradient(135deg, #b45309 0%, #d97706 55%, #059669 100%);">
        <div class="row g-4 align-items-center position-relative" style="z-index:1;">
            <div class="col-lg-8">
                <span class="badge bg-white text-dark fw-bold rounded-pill px-3 py-2 mb-3">
                    <i class="bx bx-brain me-1 text-warning"></i> GREEN QUIZ – Thử thách xanh mỗi tuần
                </span>
                <h1 class="fw-bold mb-2">{{ $quizWeek ? $quizWeek->title : 'Chưa có bộ đề tuần mới' }}</h1>
                <p class="opacity-90 mb-0">
                    {{ $quizWeek ? $quizWeek->description : 'Đoàn trường sẽ sớm mở bộ câu hỏi tuần mới.' }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @if($quizWeek)
                    @auth
                        @if($attempt && $attempt->status === 'submitted')
                            <a href="{{ route('quiz.result', $attempt->id) }}" class="btn btn-light fw-bold rounded-3 px-4 py-2 text-success">
                                <i class="bx bx-check-double me-1"></i> Xem lại kết quả ({{ $attempt->score }}/{{ $quizWeek->maxScore() }} GP)
                            </a>
                        @elseif($quizWeek->isOpen())
                            <form method="POST" action="{{ route('quiz.start') }}">
                                @csrf
                                <button type="submit" class="btn btn-light fw-bold rounded-3 px-4 py-3 text-dark shadow">
                                    <i class="bx bx-play-circle fs-5 align-middle me-1"></i>
                                    {{ $attempt && $attempt->status === 'in_progress' ? 'Tiếp tục làm bài' : 'Bắt đầu làm bài' }}
                                </button>
                            </form>
                        @else
                            <span class="badge bg-dark fs-6 px-3 py-2">Bộ câu hỏi đã khóa</span>
                        @endif
                    @else
                        <a href="{{ route('login.get') }}" class="btn btn-light fw-bold rounded-3 px-4 py-2">Đăng nhập để tham gia</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-book-content text-warning me-1"></i> Thể lệ & quy định chấm điểm</h5>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light text-center">
                            <div class="fw-bold fs-4 text-success">+2 GP</div>
                            <div class="small text-muted">Mỗi câu đúng</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light text-center">
                            <div class="fw-bold fs-4 text-warning">{{ $quizWeek ? $quizWeek->maxScore() : 20 }} GP</div>
                            <div class="small text-muted">Tối đa / tuần</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light text-center">
                            <div class="fw-bold fs-4 text-primary">{{ $quizWeek ? $quizWeek->duration_minutes : 6 }} phút</div>
                            <div class="small text-muted">Thời gian làm bài</div>
                        </div>
                    </div>
                </div>
                <ul class="small text-muted d-flex flex-column gap-2 mb-0 ps-3">
                    <li>Mỗi học sinh chỉ có <strong>1 lượt thi tính điểm</strong> trong tuần.</li>
                    <li>Câu hỏi và thứ tự đáp án được <strong>xáo trộn ngẫu nhiên</strong>.</li>
                    <li>Không được quay lại sửa câu trả lời đã nộp.</li>
                    <li>Điểm GREEN QUIZ <strong>chỉ cộng vào Green Point cá nhân</strong>, không cộng vào điểm thi đua lớp Green Class.</li>
                    <li>Sau khi kết thúc lượt chơi, bạn có thể xem lại đáp án đúng và lời giải thích chi tiết.</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="gp-card h-100">
                <h5 class="fw-bold mb-3"><i class="bx bx-category text-success me-1"></i> 5 Chủ đề kiến thức</h5>
                <div class="d-flex flex-column gap-2">
                    @foreach($topics as $label)
                        <div class="p-2 px-3 rounded-3 border d-flex align-items-center gap-2">
                            <i class="bx bxs-check-circle text-success"></i>
                            <span class="fw-semibold small">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
                @if($quizWeek && $quizWeek->closes_at)
                    <div class="mt-3 p-2 px-3 rounded-3 small bg-light text-muted">
                        <i class="bx bx-time-five me-1"></i> Hạn đóng bộ đề: <strong>{{ $quizWeek->closes_at->format('d/m/Y H:i') }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @auth
        @if($history->isNotEmpty())
            <div class="gp-card">
                <h5 class="fw-bold mb-3"><i class="bx bx-history text-success me-1"></i> Lịch sử các tuần đã tham gia</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr>
                                <th>Bộ câu hỏi tuần</th>
                                <th class="text-center">Số câu đúng</th>
                                <th class="text-end">Điểm nhận</th>
                                <th>Thời gian nộp</th>
                                <th class="text-end">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $h)
                                <tr>
                                    <td class="fw-semibold">{{ $h->quizWeek?->title ?? '—' }}</td>
                                    <td class="text-center">{{ $h->correct_count }}/{{ $h->total_questions }}</td>
                                    <td class="text-end fw-bold text-success">+{{ $h->score }} GP</td>
                                    <td class="small text-muted">{{ $h->submitted_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('quiz.result', $h->id) }}" class="btn btn-sm btn-gp-outline">Xem đáp án</a>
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

