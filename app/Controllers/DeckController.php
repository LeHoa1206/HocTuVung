<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Deck;
use App\Models\Word;

/**
 * Deck Controller
 */
class DeckController extends Controller
{
    private $deckModel;
    private $wordModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->deckModel = new Deck();
        $this->wordModel = new Word();
    }

    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $search = $request->get('search');
        $category = $request->get('category');
        $page = (int) $request->get('page', 1);
        $limit = 20;

        if ($search) {
            $decks = $this->deckModel->search($search, $limit);
        } elseif ($category) {
            $decks = $this->deckModel->getPublicDecks($limit, $category);
        } else {
            $decks = $this->deckModel->getPublicDecks($limit);
        }

        $categories = $this->deckModel->getCategories();

        return $this->view('decks/index', [
            'decks' => $decks,
            'search' => $search,
            'category' => $category,
            'categories' => $categories,
            'page' => $page
        ]);
    }

    public function create(Request $request)
    {
        $this->auth->requireAuth();
        
        return $this->view('decks/create', [
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function store(Request $request)
    {
        $this->auth->requireAuth();
        
        $csrfToken = $request->post('csrf_token');
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            $this->flash('error', 'Invalid security token');
            return $this->redirect('/decks/create');
        }

        $data = $request->post();
        $data['owner_id'] = $this->auth->id();

        $rules = [
            'title' => 'required|min:1|max:200',
            'description' => 'max:1000',
            'visibility' => 'required'
        ];

        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->flash('error', implode(', ', array_merge(...array_values($errors))));
            return $this->redirect('/decks/create');
        }

        try {
            $deckId = $this->deckModel->create($data);
            
            if ($deckId) {
                $this->flash('success', 'Deck đã được tạo thành công!');
                return $this->redirect('/decks/' . $deckId);
            } else {
                $this->flash('error', 'Có lỗi xảy ra khi tạo deck');
                return $this->redirect('/decks/create');
            }
        } catch (\Exception $e) {
            $this->flash('error', $e->getMessage());
            return $this->redirect('/decks/create');
        }
    }

    public function show(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $deck = $this->deckModel->getDeckWithWords($id);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        // Check visibility
        if ($deck['visibility'] === 'private' && $deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $this->flash('error', 'Deck này là riêng tư');
            return $this->redirect('/decks');
        }

        $isSubscribed = $this->deckModel->isSubscribedToDeck($this->auth->id(), $id);
        $ratings = $this->deckModel->getRatings($id);
        $rating = $this->deckModel->getAverageRating($id);

        return $this->view('decks/show', [
            'deck' => $deck,
            'isSubscribed' => $isSubscribed,
            'ratings' => $ratings,
            'rating' => $rating,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function edit(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $deck = $this->deckModel->find($id);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        // Check if user can edit
        if ($deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $this->flash('error', 'Bạn không có quyền chỉnh sửa deck này');
            return $this->redirect('/decks');
        }

        return $this->view('decks/edit', [
            'deck' => $deck,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function update(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $deck = $this->deckModel->find($id);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        // Check if user can edit
        if ($deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $this->flash('error', 'Bạn không có quyền chỉnh sửa deck này');
            return $this->redirect('/decks');
        }

        $csrfToken = $request->post('csrf_token');
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            $this->flash('error', 'Invalid security token');
            return $this->redirect('/decks/' . $id . '/edit');
        }

        $data = $request->post();
        unset($data['csrf_token']);

        $rules = [
            'title' => 'required|min:1|max:200',
            'description' => 'max:1000',
            'visibility' => 'required'
        ];

        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->flash('error', implode(', ', array_merge(...array_values($errors))));
            return $this->redirect('/decks/' . $id . '/edit');
        }

        try {
            $result = $this->deckModel->update($id, $data);
            
            if ($result) {
                $this->flash('success', 'Deck đã được cập nhật thành công!');
                return $this->redirect('/decks/' . $id);
            } else {
                $this->flash('error', 'Có lỗi xảy ra khi cập nhật deck');
                return $this->redirect('/decks/' . $id . '/edit');
            }
        } catch (\Exception $e) {
            $this->flash('error', $e->getMessage());
            return $this->redirect('/decks/' . $id . '/edit');
        }
    }

    public function destroy(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $deck = $this->deckModel->find($id);
        
        if (!$deck) {
            $this->flash('error', 'Deck không tồn tại');
            return $this->redirect('/decks');
        }

        // Check if user can delete
        if ($deck['owner_id'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $this->flash('error', 'Bạn không có quyền xóa deck này');
            return $this->redirect('/decks');
        }

        $csrfToken = $request->post('csrf_token');
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            $this->flash('error', 'Invalid security token');
            return $this->redirect('/decks');
        }

        try {
            $result = $this->deckModel->delete($id);
            
            if ($result) {
                $this->flash('success', 'Deck đã được xóa thành công!');
            } else {
                $this->flash('error', 'Có lỗi xảy ra khi xóa deck');
            }
        } catch (\Exception $e) {
            $this->flash('error', $e->getMessage());
        }

        return $this->redirect('/decks');
    }

    public function subscribe(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $userId = $this->auth->id();
        
        $csrfToken = $request->post('csrf_token');
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json(['success' => false, 'message' => 'Invalid security token']);
        }

        try {
            $this->deckModel->subscribeToDeck($userId, $deckId);
            return $this->json(['success' => true, 'message' => 'Đã đăng ký deck thành công!']);
        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function unsubscribe(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->post('deck_id');
        $userId = $this->auth->id();
        
        $csrfToken = $request->post('csrf_token');
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json(['success' => false, 'message' => 'Invalid security token']);
        }

        try {
            $this->deckModel->unsubscribeFromDeck($userId, $deckId);
            return $this->json(['success' => true, 'message' => 'Đã hủy đăng ký deck!']);
        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
