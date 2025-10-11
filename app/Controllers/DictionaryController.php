<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Word;
use App\Models\Deck;

/**
 * Dictionary Controller
 */
class DictionaryController extends Controller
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
        
        $search = $request->get('search');
        $words = [];

        if ($search) {
            $words = $this->wordModel->search($search, 20);
        }

        return $this->view('dictionary/index', [
            'words' => $words,
            'search' => $search
        ]);
    }

    public function search(Request $request)
    {
        $this->auth->requireAuth();
        
        $query = $request->get('q');
        
        if (empty($query)) {
            return $this->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $words = $this->wordModel->search($query, 10);

        return $this->json([
            'success' => true,
            'data' => $words,
            'query' => $query
        ]);
    }
}
