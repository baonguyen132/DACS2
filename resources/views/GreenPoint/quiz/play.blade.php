@extends('GreenPoint.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="gp-card mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="small text-muted">{{ $quizWeek->title }}</div>
                    <div class="fw-bold">Câu <span id="currentIdx">1</span> / {{ count($orderedQuestions) }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="gp-badge gp-badge-amber fs-6">
                        <i class="bx bx-timer"></i> <span id="quizTimer">--:--</span>
                    </span>
                </div>
            </div>

            <div class="gp-progress mb-4">
                <div id="quizProgressBar" class="gp-progress-bar" style="width: {{ count($orderedQuestions) > 0 ? (100 / count($orderedQuestions)) : 0 }}%"></div>
            </div>

            <form id="quizForm" method="POST" action="{{ route('quiz.submit', $attempt->id) }}">
                @csrf
                @foreach($orderedQuestions as $index => $question)
                    @php
                        $optionKeys = $attempt->option_orders[$question->id] ?? array_keys($question->options ?? []);
                        $displayLetters = ['A', 'B', 'C', 'D'];
                    @endphp
                    <div class="gp-card quiz-step {{ $index === 0 ? '' : 'd-none' }}" data-step="{{ $index }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="gp-badge gp-badge-blue">{{ $question->topicLabel() }}</span>
                            <span class="small text-muted">{{ $question->typeLabel() }} · {{ $question->difficultyLabel() }}</span>
                        </div>

                        <h5 class="fw-bold mb-3" style="line-height:1.5;">{{ $question->question_text }}</h5>

                        @if($question->image_url)
                            <div class="mb-3 text-center">
                                <img src="{{ $question->image_url }}" alt="Hình minh họa" class="img-fluid rounded-3" style="max-height:220px;">
                            </div>
                        @endif

                        <input type="hidden" name="answers[{{ $question->id }}]" id="answer_{{ $index }}" value="">

                        <div class="options-group" data-step="{{ $index }}">
                            @foreach($optionKeys as $optIdx => $origKey)
                                <button type="button"
                                        class="gp-quiz-option"
                                        onclick="selectOption({{ $index }}, '{{ $origKey }}', this)">
                                    <span class="gp-quiz-letter">{{ $displayLetters[$optIdx] ?? $origKey }}</span>
                                    <span>{{ $question->options[$origKey] ?? '' }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <span class="small text-muted"><i class="bx bx-lock-alt me-1"></i> Không quay lại câu đã nộp</span>
                            @if($index < count($orderedQuestions) - 1)
                                <button type="button" class="btn btn-gp" onclick="nextStep({{ $index }})">
                                    Câu tiếp theo <i class="bx bx-right-arrow-alt"></i>
                                </button>
                            @else
                                <button type="submit" class="btn btn-gp px-4">
                                    <i class="bx bx-check-circle me-1"></i> Nộp bài & xem kết quả
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const totalSteps = {{ count($orderedQuestions) }};
    let currentStep = 0;

    function selectOption(stepIdx, value, btn) {
        document.getElementById('answer_' + stepIdx).value = value;
        const group = btn.closest('.options-group');
        group.querySelectorAll('.gp-quiz-option').forEach(el => el.classList.remove('selected'));
        btn.classList.add('selected');
    }

    function nextStep(stepIdx) {
        const val = document.getElementById('answer_' + stepIdx).value;
        if (!val && !confirm('Bạn chưa chọn đáp án cho câu này. Vẫn chuyển sang câu tiếp theo (không thể quay lại)?')) {
            return;
        }
        document.querySelector('.quiz-step[data-step="' + stepIdx + '"]').classList.add('d-none');
        currentStep = stepIdx + 1;
        document.querySelector('.quiz-step[data-step="' + currentStep + '"]').classList.remove('d-none');
        document.getElementById('currentIdx').textContent = currentStep + 1;
        document.getElementById('quizProgressBar').style.width = ((currentStep + 1) / totalSteps * 100) + '%';
    }

    // Countdown timer
    let remainingSeconds = {{ (int) $quizWeek->duration_minutes * 60 }};
    const timerEl = document.getElementById('quizTimer');
    const interval = setInterval(() => {
        remainingSeconds--;
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            document.getElementById('quizForm').submit();
            return;
        }
        const mins = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
        const secs = String(remainingSeconds % 60).padStart(2, '0');
        timerEl.textContent = mins + ':' + secs;
    }, 1000);
</script>
@endsection

