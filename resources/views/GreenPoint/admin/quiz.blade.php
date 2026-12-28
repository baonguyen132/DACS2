@extends('GreenPoint.admin.layout')

@section('content')
    <div class="row g-4">
        {{-- Cột trái: Thêm câu hỏi & tạo bộ đề tuần --}}
        <div class="col-lg-5">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3"><i class="bx bx-calendar-plus text-warning me-1"></i> Mở bộ câu hỏi tuần mới</h5>
                <form method="POST" action="{{ route('gp.admin.quiz.weeks.store') }}">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Mã tuần</label>
                            <input type="text" name="week_key" class="form-control form-control-sm rounded-3" value="{{ now()->addWeek()->format('o-\WW') }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Số câu</label>
                            <input type="number" name="question_count" class="form-control form-control-sm rounded-3" value="10" min="1" max="30" required>
                        </div>
                        <div class="col-3">
                            <label class="form-label small fw-semibold">Phút</label>
                            <input type="number" name="duration_minutes" class="form-control form-control-sm rounded-3" value="6" min="1" max="60" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tiêu đề bộ đề</label>
                        <input type="text" name="title" class="form-control form-control-sm rounded-3" placeholder="Thử thách xanh tuần ..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mô tả ngắn</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm rounded-3"></textarea>
                    </div>
                    <button class="btn btn-gp btn-sm w-100">Tạo & mở bộ câu hỏi tuần</button>
                </form>
            </div>

            <div class="gp-card">
                <h5 class="fw-bold mb-3"><i class="bx bx-plus text-success me-1"></i> Thêm câu hỏi vào ngân hàng</h5>
                <form method="POST" action="{{ route('gp.admin.quiz.questions.store') }}">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <select name="topic" class="form-select form-select-sm rounded-3" required>
                                @foreach($topics as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4">
                            <select name="question_type" class="form-select form-select-sm rounded-3" required>
                                @foreach($types as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4">
                            <select name="difficulty" class="form-select form-select-sm rounded-3" required>
                                <option value="easy">Dễ</option>
                                <option value="medium">Trung bình</option>
                                <option value="hard">Khó</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <textarea name="question_text" rows="2" class="form-control form-control-sm rounded-3" placeholder="Nội dung câu hỏi..." required></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><input type="text" name="option_a" class="form-control form-control-sm rounded-3" placeholder="Đáp án A" required></div>
                        <div class="col-6"><input type="text" name="option_b" class="form-control form-control-sm rounded-3" placeholder="Đáp án B" required></div>
                        <div class="col-6"><input type="text" name="option_c" class="form-control form-control-sm rounded-3" placeholder="Đáp án C (tùy chọn)"></div>
                        <div class="col-6"><input type="text" name="option_d" class="form-control form-control-sm rounded-3" placeholder="Đáp án D (tùy chọn)"></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <select name="correct_option" class="form-select form-select-sm rounded-3" required>
                                <option value="A">Đúng: A</option>
                                <option value="B">Đúng: B</option>
                                <option value="C">Đúng: C</option>
                                <option value="D">Đúng: D</option>
                            </select>
                        </div>
                        <div class="col-8">
                            <input type="text" name="image_url" class="form-control form-control-sm rounded-3" placeholder="URL hình ảnh (nếu có)">
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="explanation" rows="2" class="form-control form-control-sm rounded-3" placeholder="Lời giải thích sau khi nộp bài..."></textarea>
                    </div>
                    <button class="btn btn-gp w-100">Lưu câu hỏi</button>
                </form>
            </div>
        </div>

        {{-- Cột phải: Bộ đề tuần, Ngân hàng câu hỏi & Cấp lại lượt --}}
        <div class="col-lg-7">
            <div class="gp-card mb-4">
                <h5 class="fw-bold mb-3">Danh sách bộ đề tuần</h5>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Tuần</th><th>Tiêu đề</th><th class="text-center">Lượt thi</th><th class="text-center">Trạng thái</th><th class="text-end">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            @foreach($weeks as $w)
                                <tr>
                                    <td class="font-monospace small fw-bold">{{ $w->week_key }}</td>
                                    <td class="small fw-semibold">{{ $w->title }}</td>
                                    <td class="text-center">{{ $w->attempts_count }}</td>
                                    <td class="text-center">
                                        <span class="gp-badge {{ $w->status === 'open' ? 'gp-badge-green' : 'gp-badge-gray' }}">
                                            {{ $w->status === 'open' ? 'Đang mở' : 'Đã khóa' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('gp.admin.quiz.weeks.toggle', $w->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-3">
                                                {{ $w->status === 'open' ? 'Khóa' : 'Mở' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="gp-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Ngân hàng câu hỏi ({{ $totalQuestions }} câu)</h5>
                    <form method="GET">
                        <select name="topic" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                            <option value="">Tất cả chủ đề</option>
                            @foreach($topics as $k => $v)
                                <option value="{{ $k }}" {{ request('topic') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="gp-table">
                        <thead>
                            <tr><th>Câu hỏi</th><th>Chủ đề</th><th class="text-center">Đáp án</th><th class="text-end">Xóa</th></tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $q)
                                <tr>
                                    <td class="small">{{ Str::limit($q->question_text, 90) }}</td>
                                    <td><span class="gp-badge gp-badge-blue">{{ $q->topicLabel() }}</span></td>
                                    <td class="text-center fw-bold text-success">{{ $q->correct_option }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('gp.admin.quiz.questions.delete', $q->id) }}" onsubmit="return confirm('Xóa câu hỏi này?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger py-0 px-2 rounded-3"><i class="bx bx-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $questions->links() }}</div>
            </div>
        </div>
    </div>
@endsection

