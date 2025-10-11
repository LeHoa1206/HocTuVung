<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Deck;
use App\Models\Word;

/**
 * Quiz Controller
 */
class QuizController extends Controller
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
        $quizType = $request->get('type', 'multiple_choice');
        $wordCount = (int) $request->get('count', 10);
        
        $deck = $this->deckModel->getDeckWithWords($deckId);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        if (empty($deck['words'])) {
            $this->flash('error', 'Deck này chưa có từ vựng nào');
            return $this->redirect('/decks/' . $deckId);
        }

        // Limit word count
        $words = array_slice($deck['words'], 0, min($wordCount, count($deck['words'])));
        
        // Generate quiz questions based on type
        $questions = $this->generateQuestions($words, $quizType);

        return $this->view('quiz/start', [
            'deck' => $deck,
            'questions' => $questions,
            'quizType' => $quizType,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function submit(Request $request)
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
                if (isset($answer['is_correct']) && $answer['is_correct']) {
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

    private function generateQuestions($words, $type)
    {
        $questions = [];
        
        switch ($type) {
            case 'multiple_choice':
                $questions = $this->generateMultipleChoiceQuestions($words);
                break;
            case 'fill_blank':
                $questions = $this->generateFillBlankQuestions($words);
                break;
            case 'matching':
                $questions = $this->generateMatchingQuestions($words);
                break;
            default:
                $questions = $this->generateMultipleChoiceQuestions($words);
        }
        
        return $questions;
    }

    private function generateMultipleChoiceQuestions($words)
    {
        $questions = [];
        
        foreach ($words as $word) {
            // Get 3 random wrong answers
            $wrongAnswers = $this->getRandomWords(3, $word['id']);
            $options = array_merge([$word], $wrongAnswers);
            shuffle($options);
            
            $questions[] = [
                'word_id' => $word['id'],
                'question' => 'Nghĩa của từ "' . $word['lemma'] . '" là gì?',
                'options' => array_map(function($option) {
                    return [
                        'id' => $option['id'],
                        'text' => $option['meaning_vn'] ?? $option['meaning_en'],
                        'is_correct' => false
                    ];
                }, $options),
                'correct_answer' => $word['id']
            ];
            
            // Mark correct answer
            foreach ($questions[count($questions) - 1]['options'] as &$option) {
                if ($option['id'] == $word['id']) {
                    $option['is_correct'] = true;
                }
            }
        }
        
        return $questions;
    }

    private function generateFillBlankQuestions($words)
    {
        $questions = [];
        
        foreach ($words as $word) {
            if ($word['example_en']) {
                $sentence = $word['example_en'];
                $blankedSentence = str_ireplace($word['lemma'], '______', $sentence);
                
                $questions[] = [
                    'word_id' => $word['id'],
                    'question' => 'Điền từ còn thiếu vào chỗ trống:',
                    'sentence' => $blankedSentence,
                    'correct_answer' => $word['lemma'],
                    'hint' => $word['meaning_vn'] ?? $word['meaning_en']
                ];
            }
        }
        
        return $questions;
    }

    private function generateMatchingQuestions($words)
    {
        // Group words into pairs
        $pairs = array_chunk($words, 2);
        $questions = [];
        
        foreach ($pairs as $pair) {
            if (count($pair) == 2) {
                $questions[] = [
                    'type' => 'matching',
                    'left_items' => [
                        ['id' => $pair[0]['id'], 'text' => $pair[0]['lemma']],
                        ['id' => $pair[1]['id'], 'text' => $pair[1]['lemma']]
                    ],
                    'right_items' => [
                        ['id' => $pair[0]['id'], 'text' => $pair[0]['meaning_vn'] ?? $pair[0]['meaning_en']],
                        ['id' => $pair[1]['id'], 'text' => $pair[1]['meaning_vn'] ?? $pair[1]['meaning_en']]
                    ]
                ];
            }
        }
        
        return $questions;
    }

    private function getRandomWords($count, $excludeId)
    {
        $db = $this->container->get('database');
        
        $sql = "SELECT * FROM words WHERE id != :exclude_id ORDER BY RAND() LIMIT :count";
        return $db->fetchAll($sql, [
            'exclude_id' => $excludeId,
            'count' => $count
        ]);
    }
}
