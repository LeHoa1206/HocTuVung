<?php

namespace App\Controllers\API;

use App\Controllers\Controller;
use App\Core\Request;
use App\Models\Word;
use App\Models\Deck;

/**
 * API Word Controller
 */
class WordController extends Controller
{
    private $wordModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->wordModel = new Word();
    }

    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $search = $request->get('q');
        $level = $request->get('level');
        $limit = (int) $request->get('limit', 20);

        if ($search) {
            $words = $this->wordModel->search($search, $limit);
        } elseif ($level) {
            $words = $this->wordModel->findByLevel($level, $limit);
        } else {
            $words = $this->wordModel->findAll([], 'lemma ASC', $limit);
        }

        return $this->json([
            'success' => true,
            'data' => $words,
            'count' => count($words)
        ]);
    }

    public function store(Request $request)
    {
        $this->auth->requireAuth();
        
        $data = $request->post();
        $data['created_by'] = $this->auth->id();

        $rules = [
            'lemma' => 'required|min:1|max:100',
            'meaning_en' => 'required',
            'meaning_vn' => 'required',
            'level' => 'required'
        ];

        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            return $this->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 400);
        }

        try {
            $wordId = $this->wordModel->create($data);
            
            if ($wordId) {
                $word = $this->wordModel->find($wordId);
                return $this->json([
                    'success' => true,
                    'message' => 'Word created successfully',
                    'data' => $word
                ], 201);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Failed to create word'
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $word = $this->wordModel->find($id);
        
        if (!$word) {
            return $this->json([
                'success' => false,
                'message' => 'Word not found'
            ], 404);
        }

        $relatedWords = $this->wordModel->getRelatedWords($id);
        $rating = $this->wordModel->getAverageRating($id);

        return $this->json([
            'success' => true,
            'data' => [
                'word' => $word,
                'related_words' => $relatedWords,
                'rating' => $rating
            ]
        ]);
    }

    public function search(Request $request)
    {
        $this->auth->requireAuth();
        
        $query = $request->get('q');
        $limit = (int) $request->get('limit', 10);

        if (empty($query)) {
            return $this->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $words = $this->wordModel->search($query, $limit);

        return $this->json([
            'success' => true,
            'data' => $words,
            'query' => $query,
            'count' => count($words)
        ]);
    }
}
