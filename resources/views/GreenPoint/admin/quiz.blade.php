@extends('GreenPoint.admin.layout')

@section('content')
    {{-- Header & Action Buttons --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="gp-badge gp-badge-amber mb-1"><i class="bx bx-brain"></i> GREEN QUIZ – Quản lý nội dung</span>
            <h4 class="fw-bold mb-0">Bộ đề tuần & Ngân hàng câu hỏi</h4>
            <div class="small text-muted">Mỗi bộ đề gồm 10 câu hỏi xáo trộn ngẫu nhiên · +2 GP/câu · Tối đa 20 GP/tuần</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('gp.admin.quiz.seed') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-success btn-sm rounded-3 fw-semibold px-3 py-2">
                    <i class="bx bx-refresh me-1"></i> Đồng bộ 30 bộ đề
                </button>
            </form>
            <button type="button" class="btn btn-gp-class btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#newWeekModal">
                <i class="bx bx-calendar-plus me-1"></i> Mở bộ đề tuần mới
            </button>
            <button type="button" class="btn btn-gp btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#newQuestionModal">
                <i class="bx bx-plus-circle me-1"></i> Thêm câu hỏi
            </button>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="gp-kpi gp-kpi-emerald h-100">
                <i class="bx bx-collection gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Tổng bộ đề tuần</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($totalWeeks) }}</div>
                <div class="small opacity-85">Bộ đề xuyên suốt năm học</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-kpi gp-kpi-amber h-100">
                <i class="bx bx-lock-open-alt gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Bộ đề đang mở</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($openWeeksCount) }}</div>
                <div class="small opacity-85">Học sinh có thể thi ngay</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-kpi gp-kpi-sky h-100">
                <i class="bx bx-book-content gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Ngân hàng câu hỏi</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($totalQuestions) }}</div>
                <div class="small opacity-85">Phủ đều 5 chủ đề xanh</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="gp-kpi gp-kpi-violet h-100">
                <i class="bx bx-user-check gp-kpi-watermark"></i>
                <div class="small text-uppercase fw-bold opacity-85">Tổng lượt làm bài</div>
                <div class="fs-2 fw-bold my-1">{{ number_format($totalAttempts) }}</div>
                <div class="small opacity-85">1 lượt tính điểm / tuần</div>
            </div>
        </div>
    </div>

    {{-- Danh sách bộ đề tuần (Full width, clean & scrollable) --}}
    <div class="gp-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0"><i class="bx bx-list-ul text-success me-1"></i> Danh sách bộ đề tuần ({{ $totalWeeks }} bộ)</h5>
                <div class="small text-muted">Nhấn nút Mở / Khóa để điều khiển thời gian tham gia của học sinh</div>
            </div>
            <span class="gp-badge gp-badge-green">{{ $openWeeksCount }} đang mở · {{ $totalWeeks - $openWeeksCount }} đã khóa</span>
        </div>

        <div class="table-responsive" style="max-height: 460px; overflow-y: auto;">
            <table class="gp-table">
                <thead style="position: sticky; top: 0; z-index: 2;">
                    <tr>
                        <th>Mã tuần</th>
                        <th>Tiêu đề bộ đề</th>
                        <th class="text-center">Số câu / Phút</th>
                        <th class="text-center">Lượt thi</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($weeks as $w)
                        <tr>
                            <td class="font-monospace small fw-bold text-nowrap">{{ $w->week_key }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $w->title }}</div>
                                @if($w->opens_at && $w->closes_at)
                                    <div class="text-muted" style="font-size:.73rem;">
                                        <i class="bx bx-calendar me-1"></i>{{ $w->opens_at->format('d/m/Y') }} – {{ $w->closes_at->format('d/m/Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center small text-nowrap">
                                <strong>{{ $w->question_count }}</strong> câu · {{ $w->duration_minutes }} phút
                            </td>
                            <td class="text-center">
                                <span class="gp-badge gp-badge-blue">{{ $w->attempts_count }} lượt</span>
                            </td>
                            <td class="text-center">
                                <span class="gp-badge {{ $w->status === 'open' ? 'gp-badge-green' : 'gp-badge-gray' }}">
                                    {{ $w->status === 'open' ? 'Đang mở' : 'Đã khóa' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('gp.admin.quiz.weeks.toggle', $w->id) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm {{ $w->status === 'open' ? 'btn-outline-secondary' : 'btn-outline-success' }} rounded-3 py-1 px-3">
                                        <i class="bx {{ $w->status === 'open' ? 'bx-lock-alt' : 'bx-lock-open-alt' }} me-1"></i>
                                        {{ $w->status === 'open' ? 'Khóa' : 'Mở' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Chưa có bộ đề tuần nào. Nhấn nút <strong>Đồng bộ 30 bộ đề</strong> ở góc trên bên phải.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ngân hàng câu hỏi (Full width + Topic Pills) --}}
    <div class="gp-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0"><i class="bx bx-library text-primary me-1"></i> Ngân hàng câu hỏi ({{ $totalQuestions }} câu)</h5>
                <div class="small text-muted">Lọc nhanh theo từng chủ đề để kiểm tra và bổ sung câu hỏi</div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('gp.admin.quiz') }}" class="btn btn-sm rounded-pill fw-semibold px-3 {{ !request('topic') ? 'btn-gp' : 'btn-light border' }}">
                Tất cả ({{ $totalQuestions }})
            </a>
            @foreach($topics as $k => $v)
                <a href="{{ route('gp.admin.quiz', ['topic' => $k]) }}" class="btn btn-sm rounded-pill fw-semibold px-3 {{ request('topic') === $k ? 'btn-gp-class' : 'btn-light border' }}">
                    {{ $v }} ({{ $topicCounts[$k] ?? 0 }})
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="gp-table">
                <thead>
                    <tr>
                        <th style="min-width:300px;">Nội dung câu hỏi & Lời giải</th>
                        <th>Chủ đề</th>
                        <th>Dạng câu</th>
                        <th class="text-center">Độ khó</th>
                        <th class="text-center">Đáp án</th>
                        <th class="text-end">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $q)
                        <tr>
                            <td>
                                <div class="fw-semibold small mb-1">{{ $q->question_text }}</div>
                                @if($q->explanation)
                                    <div class="text-muted" style="font-size:.75rem;">
                                        <i class="bx bx-bulb text-warning me-1"></i>{{ Str::limit($q->explanation, 100) }}
                                    </div>
                                @endif
                            </td>
                            <td><span class="gp-badge gp-badge-blue">{{ $q->topicLabel() }}</span></td>
                            <td class="small text-muted">{{ $q->typeLabel() }}</td>
                            <td class="text-center">
                                <span class="gp-badge {{ $q->difficulty === 'easy' ? 'gp-badge-green' : ($q->difficulty === 'medium' ? 'gp-badge-amber' : 'gp-badge-red') }}">
                                    {{ $q->difficultyLabel() }}
                                </span>
                            </td>
                            <td class="text-center fw-bold text-success fs-6">{{ $q->correct_option }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('gp.admin.quiz.questions.delete', $q->id) }}" onsubmit="return confirm('Xóa câu hỏi này khỏi ngân hàng?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-3 py-1 px-2"><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Không có câu hỏi nào trong chủ đề này.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $questions->links() }}</div>
    </div>

    {{-- Modal: Mở bộ câu hỏi tuần mới --}}
    <div class="modal fade" id="newWeekModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('gp.admin.quiz.weeks.store') }}" class="modal-content border-0 rounded-4 shadow">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bx bx-calendar-plus text-primary me-1"></i> Mở bộ câu hỏi tuần mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Mã tuần</label>
                            <input type="text" name="week_key" class="form-control rounded-3" value="{{ now()->addWeek()->format('o-\WW') }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Số câu hỏi</label>
                            <input type="number" name="question_count" class="form-control rounded-3" value="10" min="1" max="30" required>
                        </div>
                        <div class="col-3">
                            <label class="form-label small fw-semibold">Phút</label>
                            <input type="number" name="duration_minutes" class="form-control rounded-3" value="6" min="1" max="60" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tiêu đề bộ đề</label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="VD: Thử thách xanh tuần mới..." required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Mô tả ngắn</label>
                        <textarea name="description" rows="2" class="form-control rounded-3" placeholder="Thể lệ hoặc chủ đề trọng tâm của tuần..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-gp-class px-4">Tạo & mở bộ đề</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Thêm câu hỏi mới vào ngân hàng --}}
    <div class="modal fade" id="newQuestionModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form method="POST" action="{{ route('gp.admin.quiz.questions.store') }}" class="modal-content border-0 rounded-4 shadow">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bx bx-plus-circle text-success me-1"></i> Thêm câu hỏi vào ngân hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Chủ đề</label>
                            <select name="topic" class="form-select rounded-3" required>
                                @foreach($topics as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Dạng câu hỏi</label>
                            <select name="question_type" class="form-select rounded-3" required>
                                @foreach($types as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Độ khó</label>
                            <select name="difficulty" class="form-select rounded-3" required>
                                <option value="easy">Dễ</option>
                                <option value="medium">Trung bình</option>
                                <option value="hard">Khó</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nội dung câu hỏi</label>
                        <textarea name="question_text" rows="2" class="form-control rounded-3" placeholder="Nhập nội dung câu hỏi..." required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Đáp án A</label>
                            <input type="text" name="option_a" class="form-control rounded-3" placeholder="Nội dung đáp án A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Đáp án B</label>
                            <input type="text" name="option_b" class="form-control rounded-3" placeholder="Nội dung đáp án B" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Đáp án C (tùy chọn)</label>
                            <input type="text" name="option_c" class="form-control rounded-3" placeholder="Bỏ trống nếu câu Đúng/Sai">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Đáp án D (tùy chọn)</label>
                            <input type="text" name="option_d" class="form-control rounded-3" placeholder="Bỏ trống nếu câu Đúng/Sai">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Đáp án đúng</label>
                            <select name="correct_option" class="form-select rounded-3" required>
                                <option value="A">Đáp án A</option>
                                <option value="B">Đáp án B</option>
                                <option value="C">Đáp án C</option>
                                <option value="D">Đáp án D</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">URL hình ảnh minh họa (nếu có)</label>
                            <input type="text" name="image_url" class="form-control rounded-3" placeholder="https://...">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Lời giải thích sau khi nộp bài</label>
                        <textarea name="explanation" rows="2" class="form-control rounded-3" placeholder="Giải thích ngắn gọn giúp học sinh hiểu sâu hơn..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-gp px-4">Lưu câu hỏi</button>
                </div>
            </form>
        </div>
    </div>
@endsection
