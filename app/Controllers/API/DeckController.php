<?php

namespace App\Controllers\API;

use App\Controllers\Controller;
use App\Core\Request;
use App\Models\Deck;

/**
 * API Deck Controller
 */
class DeckController extends Controller
{
    private $deckModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->deckModel = new Deck();
    }

    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $search = $request->get('search');
        $category = $request->get('category');
        $limit = (int) $request->get('limit', 20);

        if ($search) {
            $decks = $this->deckModel->search($search, $limit);
        } elseif ($category) {
            $decks = $this->deckModel->getPublicDecks($limit, $category);
        } else {
            $decks = $this->deckModel->getPublicDecks($limit);
        }

        return $this->json([
            'success' => true,
            'data' => $decks,
            'count' => count($decks)
        ]);
    }

    public function store(Request $request)
    {
        $this->auth->requireAuth();
        
        $data = $request->post();
        $data['owner_id'] = $this->auth->id();

        $rules = [
            'title' => 'required|min:1|max:200',
            'description' => 'max:1000',
            'visibility' => 'required'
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
            $deckId = $this->deckModel->create($data);
            
            if ($deckId) {
                $deck = $this->deckModel->find($deckId);
                return $this->json([
                    'success' => true,
                    'message' => 'Deck created successfully',
                    'data' => $deck
                ], 201);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Failed to create deck'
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
        $deck = $this->deckModel->getDeckWithWords($id);
        
        if (!$deck) {
            return $this->json([
                'success' => false,
                'message' => 'Deck not found'
            ], 404);
        }

        // Check visibility
        if ($deck['visibility'] === 'private' && $deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            return $this->json([
                'success' => false,
                'message' => 'Access denied'
            ], 403);
        }

        $isSubscribed = $this->deckModel->isSubscribedToDeck($this->auth->id(), $id);
        $rating = $this->deckModel->getAverageRating($id);

        return $this->json([
            'success' => true,
            'data' => [
                'deck' => $deck,
                'is_subscribed' => $isSubscribed,
                'rating' => $rating
            ]
        ]);
    }

    public function subscribe(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $userId = $this->auth->id();

        if (empty($deckId)) {
            return $this->json([
                'success' => false,
                'message' => 'Deck ID is required'
            ], 400);
        }

        try {
            $this->deckModel->subscribeToDeck($userId, $deckId);
            return $this->json([
                'success' => true,
                'message' => 'Subscribed to deck successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function unsubscribe(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $userId = $this->auth->id();

        if (empty($deckId)) {
            return $this->json([
                'success' => false,
                'message' => 'Deck ID is required'
            ], 400);
        }

        try {
            $this->deckModel->unsubscribeFromDeck($userId, $deckId);
            return $this->json([
                'success' => true,
                'message' => 'Unsubscribed from deck successfully'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
