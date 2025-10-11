<?php

namespace App\Core;

/**
 * AI Service Class
 */
class AIService
{
    private $apiKey;
    private $apiUrl;

    public function __construct()
    {
        $this->apiKey = OPENAI_API_KEY;
        $this->apiUrl = OPENAI_API_URL;
    }

    public function chat($prompt, $context = [])
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'message' => 'AI service not configured'
            ];
        }

        try {
            $messages = [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful English vocabulary learning assistant. Help users learn vocabulary effectively.'
                ]
            ];

            if (!empty($context)) {
                $messages[] = [
                    'role' => 'system',
                    'content' => 'Context: ' . json_encode($context)
                ];
            }

            $messages[] = [
                'role' => 'user',
                'content' => $prompt
            ];

            $data = [
                'model' => 'gpt-3.5-turbo',
                'messages' => $messages,
                'max_tokens' => 500,
                'temperature' => 0.7
            ];

            $response = $this->makeRequest('/chat/completions', $data);
            
            if ($response && isset($response['choices'][0]['message']['content'])) {
                return [
                    'success' => true,
                    'response' => $response['choices'][0]['message']['content'],
                    'tokens_used' => $response['usage']['total_tokens'] ?? 0
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to get AI response'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'AI service error: ' . $e->getMessage()
            ];
        }
    }

    public function generateQuiz($words, $type = 'multiple_choice')
    {
        $prompt = "Generate a " . $type . " quiz for these English words: " . implode(', ', array_column($words, 'lemma'));
        
        $context = [
            'words' => $words,
            'quiz_type' => $type
        ];

        return $this->chat($prompt, $context);
    }

    public function explainWord($word, $level = 'intermediate')
    {
        $prompt = "Explain the word '{$word['lemma']}' in simple terms for a {$level} English learner. Include: definition, pronunciation tips, common usage, and example sentences.";
        
        return $this->chat($prompt);
    }

    public function generateExampleSentences($word, $count = 3)
    {
        $prompt = "Generate {$count} example sentences using the word '{$word['lemma']}' ({$word['meaning_vn']}). Make them practical and easy to understand.";
        
        return $this->chat($prompt);
    }

    public function createStudyPlan($words, $timeAvailable = 30)
    {
        $prompt = "Create a study plan for learning these " . count($words) . " English words in {$timeAvailable} minutes. Include spaced repetition schedule and study techniques.";
        
        $context = [
            'words' => $words,
            'time_available' => $timeAvailable
        ];

        return $this->chat($prompt, $context);
    }

    private function makeRequest($endpoint, $data)
    {
        $url = $this->apiUrl . $endpoint;
        
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return json_decode($response, true);
        }

        throw new \Exception('API request failed with code: ' . $httpCode);
    }
}
