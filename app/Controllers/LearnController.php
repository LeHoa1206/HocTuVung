<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Deck;
use App\Models\Word;

/**
 * Learn Controller
 */
class LearnController extends Controller
{
    private $deckModel;
    private $wordModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->deckModel = new Deck();
        $this->wordModel = new Word();
    }

    public function start(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->get('deck_id');
        $deck = $this->deckModel->getDeckWithWords($deckId);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        // Check if user can access this deck
        if ($deck['visibility'] === 'private' && $deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $this->flash('error', 'Bạn không có quyền truy cập deck này');
            return $this->redirect('/decks');
        }

        if (empty($deck['words'])) {
            $this->flash('error', 'Deck này chưa có từ vựng nào');
            return $this->redirect('/decks/' . $deckId);
        }

        return $this->view('learn/flashcard', [
            'deck' => $deck,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function reviewFlashcard(Request $request)
    {
        $this->auth->requireAuth();
        
        $wordId = $request->post('word_id');
        $deckId = $request->post('deck_id');
        $quality = (int) $request->post('quality'); // 0-5 rating
        $csrfToken = $request->post('csrf_token');

        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token'
            ], 400);
        }

        try {
            $db = $this->container->get('database');
            
            // Get or create progress record
            $progress = $db->fetch(
                "SELECT * FROM flashcards_progress WHERE user_id = :user_id AND word_id = :word_id AND deck_id = :deck_id",
                [
                    'user_id' => $this->auth->id(),
                    'word_id' => $wordId,
                    'deck_id' => $deckId
                ]
            );

            if (!$progress) {
                // Create new progress record
                $db->insert('flashcards_progress', [
                    'user_id' => $this->auth->id(),
                    'word_id' => $wordId,
                    'deck_id' => $deckId,
                    'ease' => 2.5,
                    'interval_days' => 1,
                    'repetitions' => 0,
                    'next_review_date' => date('Y-m-d'),
                    'review_count' => 0,
                    'correct_count' => 0
                ]);
                
                $progress = $db->fetch(
                    "SELECT * FROM flashcards_progress WHERE user_id = :user_id AND word_id = :word_id AND deck_id = :deck_id",
                    [
                        'user_id' => $this->auth->id(),
                        'word_id' => $wordId,
                        'deck_id' => $deckId
                    ]
                );
            }

            // Update progress based on SRS algorithm
            $newProgress = $this->calculateSRSProgress($progress, $quality);
            
            $db->update('flashcards_progress', $newProgress, 
                'user_id = :user_id AND word_id = :word_id AND deck_id = :deck_id',
                [
                    'user_id' => $this->auth->id(),
                    'word_id' => $wordId,
                    'deck_id' => $deckId
                ]
            );

            return $this->json([
                'success' => true,
                'message' => 'Progress updated successfully',
                'next_review_date' => $newProgress['next_review_date']
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to update progress: ' . $e->getMessage()
            ], 500);
        }
    }

    public function submitQuiz(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $answers = $request->post('answers', []);
        $timeTaken = (int) $request->post('time_taken', 0);
        $csrfToken = $request->post('csrf_token');

        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token'
            ], 400);
        }

        try {
            $db = $this->container->get('database');
            
            // Calculate score
            $totalQuestions = count($answers);
            $correctAnswers = 0;
            
            foreach ($answers as $answer) {
                if ($answer['is_correct']) {
                    $correctAnswers++;
                }
            }
            
            $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

            // Save quiz result
            $quizId = $db->insert('quizzes', [
                'deck_id' => $deckId,
                'user_id' => $this->auth->id(),
                'quiz_type' => 'multiple_choice',
                'questions' => json_encode($answers),
                'answers' => json_encode($answers),
                'score' => $score,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'time_taken' => $timeTaken,
                'completed_at' => date('Y-m-d H:i:s')
            ]);

            // Update deck study count
            $this->deckModel->incrementStudyCount($deckId);

            return $this->json([
                'success' => true,
                'message' => 'Quiz completed successfully',
                'score' => round($score, 2),
                'correct_answers' => $correctAnswers,
                'total_questions' => $totalQuestions,
                'quiz_id' => $quizId
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to submit quiz: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateSRSProgress($progress, $quality)
    {
        $ease = $progress['ease'];
        $interval = $progress['interval_days'];
        $repetitions = $progress['repetitions'];
        
        // SM-2 Algorithm implementation
        if ($quality >= 3) {
            if ($repetitions === 0) {
                $interval = 1;
            } elseif ($repetitions === 1) {
                $interval = 6;
            } else {
                $interval = round($interval * $ease);
            }
            $repetitions++;
        } else {
            $repetitions = 0;
            $interval = 1;
        }
        
        // Update ease factor
        $ease = $ease + (0.1 - (5 - $quality) * (0.08 + (5 - $quality) * 0.02));
        $ease = max(1.3, $ease);
        
        // Calculate next review date
        $nextReviewDate = date('Y-m-d', strtotime("+{$interval} days"));
        
        return [
            'ease' => $ease,
            'interval_days' => $interval,
            'repetitions' => $repetitions,
            'next_review_date' => $nextReviewDate,
            'last_reviewed' => date('Y-m-d H:i:s'),
            'review_count' => $progress['review_count'] + 1,
            'correct_count' => $progress['correct_count'] + ($quality >= 3 ? 1 : 0)
        ];
    }
}
