@extends('GreenPoint.layout')

@section('content')
    @php $qTotal = count($orderedQuestions); @endphp
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Top Quiz Header Bar --}}
            <div class="gp-card mb-3 py-3 px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="min-w-0">
                        <div class="small text-muted text-truncate">{{ $quizWeek->title }}</div>
                        <div class="fw-bold fs-5">Câu <span id="currentIdx" class="text-success">1</span> / {{ $qTotal }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="gp-badge gp-badge-green">
                            <i class="bx bxs-coin-stack"></i> +{{ $quizWeek->points_per_question }} GP/câu
                        </span>
                        <span class="gp-badge gp-badge-amber fs-6 px-3 py-2" id="timerBadge">
                            <i class="bx bx-timer"></i> <span id="quizTimer">--:--</span>
                        </span>
                    </div>
                </div>

                {{-- Step indicator dots --}}
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2" id="stepDots">
                    @for($i = 0; $i < $qTotal; $i++)
                        <span class="step-dot d-inline-flex align-items-center justify-content-center fw-bold rounded-circle {{ $i === 0 ? 'bg-success text-white' : 'bg-light text-muted border' }}"
                              data-dot="{{ $i }}"
                              style="width:28px;height:28px;font-size:.75rem;transition:all .2s ease;">
                            {{ $i + 1 }}
                        </span>
                    @endfor
                </div>

                <div class="gp-progress" style="height:8px;">
                    <div id="quizProgressBar" class="gp-progress-bar" style="width: {{ $qTotal > 0 ? (100 / $qTotal) : 0 }}%"></div>
                </div>
            </div>

            <form id="quizForm" method="POST" action="{{ route('quiz.submit', $attempt->id) }}">
                @csrf
                @php
                    $letterColors = ['#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6'];
                @endphp
                @foreach($orderedQuestions as $index => $question)
                    @php
                        $optionKeys = $attempt->option_orders[$question->id] ?? array_keys($question->options ?? []);
                        $displayLetters = ['A', 'B', 'C', 'D'];
                    @endphp
                    <div class="gp-card quiz-step p-4 {{ $index === 0 ? '' : 'd-none' }}" data-step="{{ $index }}">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <span class="gp-badge gp-badge-blue px-3 py-1">
                                <i class="bx bx-tag-alt me-1"></i>{{ $question->topicLabel() }}
                            </span>
                            <span class="gp-badge {{ $question->difficulty === 'easy' ? 'gp-badge-green' : ($question->difficulty === 'medium' ? 'gp-badge-amber' : 'gp-badge-red') }}">
                                {{ $question->typeLabel() }} · {{ $question->difficultyLabel() }}
                            </span>
                        </div>

                        <h4 class="fw-bold mb-4" style="line-height:1.45;color:var(--gp-forest);">{{ $question->question_text }}</h4>

                        @if($question->image_url)
                            <div class="mb-4 text-center">
                                <img src="{{ $question->image_url }}" alt="Hình minh họa" class="img-fluid rounded-4 border" style="max-height:240px;">
                            </div>
                        @endif

                        <input type="hidden" name="answers[{{ $question->id }}]" id="answer_{{ $index }}" value="">

                        <div class="options-group" data-step="{{ $index }}">
                            @foreach($optionKeys as $optIdx => $origKey)
                                <button type="button"
                                        class="gp-quiz-option"
                                        onclick="selectOption({{ $index }}, '{{ $origKey }}', this)">
                                    <span class="gp-quiz-letter" style="border:1.5px solid {{ $letterColors[$optIdx % 4] }}33;color:{{ $letterColors[$optIdx % 4] }};">
                                        {{ $displayLetters[$optIdx] ?? $origKey }}
                                    </span>
                                    <span class="flex-grow-1">{{ $question->options[$origKey] ?? '' }}</span>
                                    <i class="bx bx-check-circle fs-4 text-success opt-check d-none"></i>
                                </button>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top">
                            <span class="small text-muted">
                                <i class="bx bx-lock-alt me-1"></i> Không quay lại câu đã nộp
                            </span>
                            @if($index < $qTotal - 1)
                                <button type="button" class="btn btn-gp px-4 py-2" onclick="nextStep({{ $index }})">
                                    Câu tiếp theo <i class="bx bx-right-arrow-alt fs-5 align-middle"></i>
                                </button>
                            @else
                                <button type="submit" class="btn btn-gp px-4 py-2">
                                    <i class="bx bx-check-double fs-5 align-middle me-1"></i> Nộp bài & xem kết quả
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
    const totalSteps = {{ $qTotal }};
    let currentStep = 0;

    function selectOption(stepIdx, value, btn) {
        document.getElementById('answer_' + stepIdx).value = value;
        const group = btn.closest('.options-group');
        group.querySelectorAll('.gp-quiz-option').forEach(el => {
            el.classList.remove('selected');
            const chk = el.querySelector('.opt-check');
            if (chk) chk.classList.add('d-none');
        });
        btn.classList.add('selected');
        const check = btn.querySelector('.opt-check');
        if (check) check.classList.remove('d-none');
    }

    function nextStep(stepIdx) {
        const val = document.getElementById('answer_' + stepIdx).value;
        if (!val && !confirm('Bạn chưa chọn đáp án cho câu này. Vẫn chuyển sang câu tiếp theo (không thể quay lại)?')) {
            return;
        }
        const prevDot = document.querySelector('.step-dot[data-dot="' + stepIdx + '"]');
        if (prevDot) {
            prevDot.classList.remove('bg-success', 'text-white', 'bg-light', 'text-muted', 'border');
            prevDot.classList.add(val ? 'bg-success' : 'bg-secondary', 'bg-opacity-25', 'text-dark');
        }

        document.querySelector('.quiz-step[data-step="' + stepIdx + '"]').classList.add('d-none');
        currentStep = stepIdx + 1;
        document.querySelector('.quiz-step[data-step="' + currentStep + '"]').classList.remove('d-none');

        const currDot = document.querySelector('.step-dot[data-dot="' + currentStep + '"]');
        if (currDot) {
            currDot.classList.remove('bg-light', 'text-muted', 'border');
            currDot.classList.add('bg-success', 'text-white');
        }

        document.getElementById('currentIdx').textContent = currentStep + 1;
        document.getElementById('quizProgressBar').style.width = ((currentStep + 1) / totalSteps * 100) + '%';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    let remainingSeconds = {{ (int) $quizWeek->duration_minutes * 60 }};
    const timerEl = document.getElementById('quizTimer');
    const timerBadge = document.getElementById('timerBadge');
    const interval = setInterval(() => {
        remainingSeconds--;
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            document.getElementById('quizForm').submit();
            return;
        }
        if (remainingSeconds <= 60) {
            timerBadge.classList.remove('gp-badge-amber');
            timerBadge.classList.add('gp-badge-red');
        }
        const mins = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
        const secs = String(remainingSeconds % 60).padStart(2, '0');
        timerEl.textContent = mins + ':' + secs;
    }, 1000);
</script>
@endsection
