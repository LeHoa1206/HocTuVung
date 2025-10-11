<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Word;
use App\Models\Deck;

/**
 * AI Controller
 */
class AIController extends Controller
{
    private $aiService;
    private $wordModel;
    private $deckModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->aiService = $container->get('ai');
        $this->wordModel = new Word();
        $this->deckModel = new Deck();
    }

    public function chat(Request $request)
    {
        $this->auth->requireAuth();
        
        $prompt = $request->post('prompt');
        $context = $request->post('context', []);

        if (empty($prompt)) {
            return $this->json([
                'success' => false,
                'message' => 'Prompt is required'
            ], 400);
        }

        try {
            $result = $this->aiService->chat($prompt, $context);
            
            if ($result['success']) {
                // Log the conversation
                $this->logAIConversation($prompt, $result['response'], $context);
                
                return $this->json([
                    'success' => true,
                    'response' => $result['response'],
                    'tokens_used' => $result['tokens_used'] ?? 0
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'AI service error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateQuiz(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $quizType = $request->post('quiz_type', 'multiple_choice');
        $wordCount = (int) $request->post('word_count', 5);

        if (empty($deckId)) {
            return $this->json([
                'success' => false,
                'message' => 'Deck ID is required'
            ], 400);
        }

        try {
            $deck = $this->deckModel->getDeckWithWords($deckId);
            
            if (!$deck) {
                return $this->json([
                    'success' => false,
                    'message' => 'Deck not found'
                ], 404);
            }

            $words = array_slice($deck['words'], 0, $wordCount);
            
            if (empty($words)) {
                return $this->json([
                    'success' => false,
                    'message' => 'No words available in this deck'
                ], 400);
            }

            $result = $this->aiService->generateQuiz($words, $quizType);
            
            if ($result['success']) {
                return $this->json([
                    'success' => true,
                    'quiz' => $this->parseQuizResponse($result['response'], $words),
                    'tokens_used' => $result['tokens_used'] ?? 0
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to generate quiz: ' . $e->getMessage()
            ], 500);
        }
    }

    public function explainWord(Request $request)
    {
        $this->auth->requireAuth();
        
        $wordId = $request->post('word_id');
        $level = $request->post('level', 'intermediate');

        if (empty($wordId)) {
            return $this->json([
                'success' => false,
                'message' => 'Word ID is required'
            ], 400);
        }

        try {
            $word = $this->wordModel->find($wordId);
            
            if (!$word) {
                return $this->json([
                    'success' => false,
                    'message' => 'Word not found'
                ], 404);
            }

            $result = $this->aiService->explainWord($word, $level);
            
            if ($result['success']) {
                return $this->json([
                    'success' => true,
                    'explanation' => $result['response'],
                    'tokens_used' => $result['tokens_used'] ?? 0
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to explain word: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateExamples(Request $request)
    {
        $this->auth->requireAuth();
        
        $wordId = $request->post('word_id');
        $count = (int) $request->post('count', 3);

        if (empty($wordId)) {
            return $this->json([
                'success' => false,
                'message' => 'Word ID is required'
            ], 400);
        }

        try {
            $word = $this->wordModel->find($wordId);
            
            if (!$word) {
                return $this->json([
                    'success' => false,
                    'message' => 'Word not found'
                ], 404);
            }

            $result = $this->aiService->generateExampleSentences($word, $count);
            
            if ($result['success']) {
                return $this->json([
                    'success' => true,
                    'examples' => $this->parseExamplesResponse($result['response']),
                    'tokens_used' => $result['tokens_used'] ?? 0
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to generate examples: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createStudyPlan(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $timeAvailable = (int) $request->post('time_available', 30);

        if (empty($deckId)) {
            return $this->json([
                'success' => false,
                'message' => 'Deck ID is required'
            ], 400);
        }

        try {
            $deck = $this->deckModel->getDeckWithWords($deckId);
            
            if (!$deck) {
                return $this->json([
                    'success' => false,
                    'message' => 'Deck not found'
                ], 404);
            }

            $result = $this->aiService->createStudyPlan($deck['words'], $timeAvailable);
            
            if ($result['success']) {
                return $this->json([
                    'success' => true,
                    'study_plan' => $result['response'],
                    'tokens_used' => $result['tokens_used'] ?? 0
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Failed to create study plan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function logAIConversation($prompt, $response, $context = [])
    {
        try {
            $db = $this->container->get('database');
            $db->insert('messages_ai', [
                'user_id' => $this->auth->id(),
                'prompt' => $prompt,
                'response' => $response,
                'context' => json_encode($context),
                'tokens_used' => 0 // Will be updated if available
            ]);
        } catch (\Exception $e) {
            // Log error but don't fail the request
            error_log('Failed to log AI conversation: ' . $e->getMessage());
        }
    }

    private function parseQuizResponse($response, $words)
    {
        // Simple parsing - in a real app, you'd want more sophisticated parsing
        $lines = explode("\n", $response);
        $questions = [];
        
        foreach ($lines as $line) {
            if (preg_match('/^\d+\./', $line)) {
                $questions[] = [
                    'question' => trim($line),
                    'options' => [],
                    'correct_answer' => null
                ];
            }
        }
        
        return [
            'questions' => $questions,
            'words' => $words
        ];
    }

    private function parseExamplesResponse($response)
    {
        $lines = explode("\n", $response);
        $examples = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && preg_match('/^\d+\./', $line)) {
                $examples[] = preg_replace('/^\d+\.\s*/', '', $line);
            }
        }
        
        return $examples;
    }
}
