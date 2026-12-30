<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizWeek;
use App\Services\GreenPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function __construct(protected GreenPointService $service)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $title = 'GREEN QUIZ – Thử thách xanh mỗi tuần';
        $weekKey = GreenPointService::currentWeekKey();

        $quizWeek = QuizWeek::where('week_key', $weekKey)->first()
            ?? QuizWeek::orderByDesc('created_at')->first();

        $attempt = null;
        $history = collect();

        if ($user) {
            if ($quizWeek) {
                $attempt = QuizAttempt::where('quiz_week_id', $quizWeek->id)
                    ->where('user_id', $user->id)
                    ->latest()
                    ->first();
            }

            $history = QuizAttempt::with('quizWeek')
                ->where('user_id', $user->id)
                ->where('status', 'submitted')
                ->latest('submitted_at')
                ->take(25)
                ->get();
        }

        $topics = QuizQuestion::topicLabels();

        return view('GreenPoint.quiz.index', compact('user', 'title', 'quizWeek', 'attempt', 'history', 'topics', 'weekKey'));
    }

    public function start(Request $request)
    {
        $user = Auth::user();
        $weekKey = GreenPointService::currentWeekKey();
        $quizWeek = QuizWeek::where('week_key', $weekKey)->first()
            ?? QuizWeek::where('status', 'open')->latest()->first();

        if (!$quizWeek || !$quizWeek->isOpen()) {
            return redirect()->route('quiz.index')->with('error', 'Bộ câu hỏi tuần hiện chưa mở hoặc đã khóa sổ.');
        }

        $existingSubmitted = QuizAttempt::where('quiz_week_id', $quizWeek->id)
            ->where('user_id', $user->id)
            ->where('status', 'submitted')
            ->first();

        if ($existingSubmitted) {
            return redirect()->route('quiz.result', $existingSubmitted->id)
                ->with('info', 'Bạn đã hoàn thành lượt thi tính điểm của tuần này rồi.');
        }

        $attempt = QuizAttempt::where('quiz_week_id', $quizWeek->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            $questionIds = $quizWeek->question_ids ?: [];
            if (empty($questionIds)) {
                $questionIds = QuizQuestion::where('is_active', true)
                    ->inRandomOrder()
                    ->limit($quizWeek->question_count)
                    ->pluck('id')
                    ->toArray();
            }

            $questions = QuizQuestion::whereIn('id', $questionIds)->get();
            if ($questions->isEmpty()) {
                return redirect()->route('quiz.index')->with('error', 'Chưa có câu hỏi nào trong ngân hàng cho tuần này.');
            }

            // Xáo trộn thứ tự câu hỏi và thứ tự đáp án
            $orderedIds = $questions->pluck('id')->shuffle()->values()->toArray();
            $optionOrders = [];
            foreach ($questions as $q) {
                $keys = array_keys($q->options ?? []);
                shuffle($keys);
                $optionOrders[$q->id] = $keys;
            }

            $attempt = QuizAttempt::create([
                'quiz_week_id' => $quizWeek->id,
                'user_id' => $user->id,
                'question_order' => $orderedIds,
                'option_orders' => $optionOrders,
                'answers' => [],
                'total_questions' => count($orderedIds),
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        }

        $questionsById = QuizQuestion::whereIn('id', $attempt->question_order ?? [])->get()->keyBy('id');
        $orderedQuestions = [];
        foreach (($attempt->question_order ?? []) as $qId) {
            if (isset($questionsById[$qId])) {
                $orderedQuestions[] = $questionsById[$qId];
            }
        }

        $title = 'Làm bài – ' . $quizWeek->title;

        return view('GreenPoint.quiz.play', compact('user', 'title', 'quizWeek', 'attempt', 'orderedQuestions'));
    }

    public function submit(Request $request, QuizAttempt $attempt)
    {
        $user = Auth::user();
        if ($attempt->user_id !== $user->id) {
            abort(403);
        }
        if ($attempt->status === 'submitted') {
            return redirect()->route('quiz.result', $attempt->id);
        }

        $quizWeek = $attempt->quizWeek;
        $submittedAnswers = $request->input('answers', []);
        $questions = QuizQuestion::whereIn('id', $attempt->question_order ?? [])->get()->keyBy('id');

        $correctCount = 0;
        $savedAnswers = [];
        foreach (($attempt->question_order ?? []) as $qId) {
            $ans = isset($submittedAnswers[$qId]) ? strtoupper(trim((string) $submittedAnswers[$qId])) : null;
            $savedAnswers[$qId] = $ans;
            if (isset($questions[$qId]) && $ans !== null && $ans === strtoupper($questions[$qId]->correct_option)) {
                $correctCount++;
            }
        }

        $score = $correctCount * (int) $quizWeek->points_per_question;
        $maxScore = $quizWeek->maxScore();
        $score = min($score, $maxScore);

        $attempt->update([
            'answers' => $savedAnswers,
            'correct_count' => $correctCount,
            'score' => $score,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Cộng điểm cá nhân (KHÔNG cộng vào Green Class)
        $this->service->awardQuizPoints($user, $score, $correctCount, count($attempt->question_order ?? []), $quizWeek->title, $attempt->id);

        return redirect()->route('quiz.result', $attempt->id)
            ->with('success', "Hoàn thành! Bạn trả lời đúng {$correctCount}/" . count($attempt->question_order ?? []) . " câu và nhận được +{$score} GP.");
    }

    public function result(QuizAttempt $attempt)
    {
        $user = Auth::user();
        if ($attempt->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $quizWeek = $attempt->quizWeek;
        $questionsById = QuizQuestion::whereIn('id', $attempt->question_order ?? [])->get()->keyBy('id');
        $reviewItems = [];
        $answers = $attempt->answers ?? [];

        foreach (($attempt->question_order ?? []) as $qId) {
            if (!isset($questionsById[$qId])) {
                continue;
            }
            $q = $questionsById[$qId];
            $userAns = $answers[$qId] ?? null;
            $reviewItems[] = [
                'question' => $q,
                'user_answer' => $userAns,
                'is_correct' => $userAns !== null && strtoupper($userAns) === strtoupper($q->correct_option),
            ];
        }

        $title = 'Kết quả GREEN QUIZ';

        return view('GreenPoint.quiz.result', compact('user', 'title', 'quizWeek', 'attempt', 'reviewItems'));
    }
}

