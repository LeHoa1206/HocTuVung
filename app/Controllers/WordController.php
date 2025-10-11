<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Word;
use App\Models\Deck;

/**
 * Word Controller
 */
class WordController extends Controller
{
    private $wordModel;
    private $deckModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->wordModel = new Word();
        $this->deckModel = new Deck();
    }

    private function processTags($tagsString)
    {
        if (empty($tagsString)) {
            return null;
        }
        
        // Split by comma and clean up
        $tags = array_map('trim', explode(',', $tagsString));
        $tags = array_filter($tags); // Remove empty values
        
        return empty($tags) ? null : json_encode($tags);
    }

    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $user = $this->auth->user();
        $search = $request->get('search');
        $level = $request->get('level');
        $pos = $request->get('pos');
        $sort = $request->get('sort', 'newest');
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        // Build query conditions
        $conditions = [];
        $params = [];
        
        if ($search) {
            $conditions[] = "(lemma LIKE :search OR meaning_vn LIKE :search OR meaning_en LIKE :search)";
            $params['search'] = "%{$search}%";
        }
        
        if ($level) {
            $conditions[] = "level = :level";
            $params['level'] = $level;
        }
        
        if ($pos) {
            $conditions[] = "pos = :pos";
            $params['pos'] = $pos;
        }

        // Build order clause
        $orderBy = 'created_at DESC';
        switch ($sort) {
            case 'oldest':
                $orderBy = 'created_at ASC';
                break;
            case 'alphabetical':
                $orderBy = 'lemma ASC';
                break;
            case 'difficulty':
                $orderBy = 'level ASC';
                break;
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        // Get words with pagination
        $words = $this->wordModel->findAll($params, $orderBy, $limit, $offset);
        
        // Get total count for pagination
        $totalWords = $this->wordModel->count($params);
        $totalPages = ceil($totalWords / $limit);

        return $this->view('words/index', [
            'words' => $words,
            'search' => $search,
            'level' => $level,
            'pos' => $pos,
            'sort' => $sort,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalWords' => $totalWords,
            'user' => $this->auth->user(),
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function create(Request $request)
    {
        $this->auth->requireAuth();
        
        if ($request->isPost()) {
            $user = $this->auth->user();
            
            // Validate input
            $data = [
                'lemma' => trim($request->post('lemma')),
                'pos' => $request->post('pos'),
                'ipa' => trim($request->post('ipa')),
                'meaning_en' => trim($request->post('meaning_en')),
                'meaning_vn' => trim($request->post('meaning_vn')),
                'example_en' => trim($request->post('example_en')),
                'example_vn' => trim($request->post('example_vn')),
                'level' => $request->post('level', 'easy'),
                'tags' => $this->processTags($request->post('tags')),
                'image_url' => trim($request->post('image_url')),
                'created_by' => $user['id']
            ];
            
            // Validation
            $errors = [];
            if (empty($data['lemma'])) {
                $errors[] = 'Từ vựng không được để trống';
            }
            if (empty($data['pos'])) {
                $errors[] = 'Loại từ không được để trống';
            }
            if (empty($data['meaning_vn'])) {
                $errors[] = 'Nghĩa tiếng Việt không được để trống';
            }
            
            // Check if word already exists
            $existingWord = $this->wordModel->findByLemma($data['lemma']);
            if ($existingWord) {
                $errors[] = 'Từ vựng này đã tồn tại trong hệ thống';
            }
            
            if (empty($errors)) {
                try {
                    $wordId = $this->wordModel->create($data);
                    if ($wordId) {
                        $_SESSION['flash_success'] = 'Thêm từ vựng thành công!';
                        return $this->redirect('/words');
                    } else {
                        $errors[] = 'Có lỗi xảy ra khi thêm từ vựng';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
                }
            }
            
            if (!empty($errors)) {
                // Store errors in session or handle differently
                $_SESSION['flash_error'] = implode('<br>', $errors);
            }
        }
        
        return $this->view('words/create', [
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function edit(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $word = $this->wordModel->find($id);
        
        if (!$word) {
            $_SESSION['flash_error'] = 'Không tìm thấy từ vựng';
            return $this->redirect('/words');
        }

        // Check if user can edit (owner or admin)
        if ($word['created_by'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $_SESSION['flash_error'] = 'Bạn không có quyền chỉnh sửa từ vựng này';
            return $this->redirect('/words');
        }
        
        return $this->view('words/edit', [
            'word' => $word,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function update(Request $request)
    {
        $this->auth->requireAuth();
        
        if ($request->isPost()) {
            $id = $request->post('id');
            $user = $this->auth->user();
            
            // Check if word exists and user has permission
            $word = $this->wordModel->find($id);
            if (!$word) {
                $_SESSION['flash_error'] = 'Không tìm thấy từ vựng';
                return $this->redirect('/words');
            }
            
            if ($word['created_by'] != $this->auth->id() && !$this->auth->isAdmin()) {
                $_SESSION['flash_error'] = 'Bạn không có quyền chỉnh sửa từ vựng này';
                return $this->redirect('/words');
            }
            
            // Validate input
            $data = [
                'lemma' => trim($request->post('lemma')),
                'pos' => $request->post('pos'),
                'ipa' => trim($request->post('ipa')),
                'meaning_en' => trim($request->post('meaning_en')),
                'meaning_vn' => trim($request->post('meaning_vn')),
                'example_en' => trim($request->post('example_en')),
                'example_vn' => trim($request->post('example_vn')),
                'level' => $request->post('level', 'easy'),
                'tags' => $this->processTags($request->post('tags')),
                'image_url' => trim($request->post('image_url'))
            ];
            
            // Validation
            $errors = [];
            if (empty($data['lemma'])) {
                $errors[] = 'Từ vựng không được để trống';
            }
            if (empty($data['pos'])) {
                $errors[] = 'Loại từ không được để trống';
            }
            if (empty($data['meaning_vn'])) {
                $errors[] = 'Nghĩa tiếng Việt không được để trống';
            }
            
            // Check if word already exists (excluding current word)
            $existingWord = $this->wordModel->findByLemma($data['lemma']);
            if ($existingWord && $existingWord['id'] != $id) {
                $errors[] = 'Từ vựng này đã tồn tại trong hệ thống';
            }
            
            if (empty($errors)) {
                try {
                    $result = $this->wordModel->update($id, $data);
                    if ($result) {
                        $_SESSION['flash_success'] = 'Cập nhật từ vựng thành công!';
                        return $this->redirect('/words');
                    } else {
                        $errors[] = 'Có lỗi xảy ra khi cập nhật từ vựng';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
                }
            }
            
            if (!empty($errors)) {
                $_SESSION['flash_error'] = implode('<br>', $errors);
            }
        }
        
        return $this->redirect('/words');
    }

    public function store(Request $request)
    {
        $this->auth->requireAuth();
        
        if ($request->isPost()) {
            $user = $this->auth->user();
            
            // Validate input
            $data = [
                'lemma' => trim($request->post('lemma')),
                'pos' => $request->post('pos'),
                'ipa' => trim($request->post('ipa')),
                'meaning_en' => trim($request->post('meaning_en')),
                'meaning_vn' => trim($request->post('meaning_vn')),
                'example_en' => trim($request->post('example_en')),
                'example_vn' => trim($request->post('example_vn')),
                'level' => $request->post('level', 'easy'),
                'tags' => $this->processTags($request->post('tags')),
                'image_url' => trim($request->post('image_url')),
                'created_by' => $user['id']
            ];
            
            // Validation
            $errors = [];
            if (empty($data['lemma'])) {
                $errors[] = 'Từ vựng không được để trống';
            }
            if (empty($data['pos'])) {
                $errors[] = 'Loại từ không được để trống';
            }
            if (empty($data['meaning_vn'])) {
                $errors[] = 'Nghĩa tiếng Việt không được để trống';
            }
            
            // Check if word already exists
            $existingWord = $this->wordModel->findByLemma($data['lemma']);
            if ($existingWord) {
                $errors[] = 'Từ vựng này đã tồn tại trong hệ thống';
            }
            
            if (empty($errors)) {
                try {
                    $wordId = $this->wordModel->create($data);
                    if ($wordId) {
                        $_SESSION['flash_success'] = 'Thêm từ vựng thành công!';
                        return $this->redirect('/words');
                    } else {
                        $errors[] = 'Có lỗi xảy ra khi thêm từ vựng';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
                }
            }
            
            if (!empty($errors)) {
                $_SESSION['flash_error'] = implode('<br>', $errors);
            }
        }
        
        return $this->redirect('/words/create');
    }

    public function show(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $word = $this->wordModel->find($id);
        
        if (!$word) {
            $_SESSION['flash_error'] = 'Không tìm thấy từ vựng';
            return $this->redirect('/words');
        }
        
        // Process tags for display
        $tags = [];
        if (!empty($word['tags'])) {
            $tags = is_string($word['tags']) ? json_decode($word['tags'], true) : $word['tags'];
            $tags = is_array($tags) ? $tags : [];
        }
        
        // Get related words (same level or similar tags)
        $relatedWords = $this->wordModel->getRelatedWords($id);
        
        return $this->view('words/show', [
            'word' => $word,
            'tags' => $tags,
            'relatedWords' => $relatedWords,
            'user' => $this->auth->user(),
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function delete(Request $request)
    {
        $this->auth->requireAuth();
        
        $id = $request->get('id');
        $word = $this->wordModel->find($id);
        
        if (!$word) {
            $_SESSION['flash_error'] = 'Không tìm thấy từ vựng';
            return $this->redirect('/words');
        }
        
        // Check if user has permission to delete
        if ($word['created_by'] != $this->auth->id() && !$this->auth->isAdmin()) {
            $_SESSION['flash_error'] = 'Bạn không có quyền xóa từ vựng này';
            return $this->redirect('/words');
        }
        
        try {
            $result = $this->wordModel->delete($id);
            if ($result) {
                $_SESSION['flash_success'] = 'Xóa từ vựng thành công!';
            } else {
                $_SESSION['flash_error'] = 'Có lỗi xảy ra khi xóa từ vựng';
            }
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
        
        return $this->redirect('/words');
    }





}
