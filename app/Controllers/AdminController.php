<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\User;
use App\Models\Word;
use App\Models\Deck;

/**
 * Admin Controller
 */
class AdminController extends Controller
{
    private $userModel;
    private $wordModel;
    private $deckModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->auth->requireAdmin();
        $this->userModel = new User();
        $this->wordModel = new Word();
        $this->deckModel = new Deck();
    }

    public function index(Request $request)
    {
        $db = $this->container->get('database');
        
        // Get statistics
        $stats = [
            'total_users' => $db->fetch("SELECT COUNT(*) as count FROM users")['count'],
            'total_words' => $db->fetch("SELECT COUNT(*) as count FROM words")['count'],
            'total_decks' => $db->fetch("SELECT COUNT(*) as count FROM decks")['count'],
            'total_quizzes' => $db->fetch("SELECT COUNT(*) as count FROM quizzes")['count'],
            'active_users_today' => $db->fetch("SELECT COUNT(DISTINCT user_id) as count FROM activity_log WHERE DATE(created_at) = CURDATE()")['count'],
            'words_learned_today' => $db->fetch("SELECT COUNT(*) as count FROM flashcards_progress WHERE DATE(last_reviewed) = CURDATE()")['count']
        ];

        // Get recent activity
        $recentActivity = $db->fetchAll(
            "SELECT al.*, u.name as user_name 
             FROM activity_log al 
             LEFT JOIN users u ON al.user_id = u.id 
             ORDER BY al.created_at DESC 
             LIMIT 10"
        );

        return $this->view('admin/index', [
            'stats' => $stats,
            'recentActivity' => $recentActivity
        ]);
    }

    public function users(Request $request)
    {
        $db = $this->container->get('database');
        
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $search = $request->get('search');
        $role = $request->get('role');
        
        $whereConditions = [];
        $params = [];
        
        if ($search) {
            $whereConditions[] = "(name LIKE :search OR email LIKE :search)";
            $params['search'] = "%{$search}%";
        }
        
        if ($role) {
            $whereConditions[] = "role = :role";
            $params['role'] = $role;
        }
        
        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        
        $users = $db->fetchAll(
            "SELECT u.*, 
                    COUNT(DISTINCT d.id) as deck_count,
                    COUNT(DISTINCT fp.word_id) as words_learned
             FROM users u
             LEFT JOIN decks d ON u.id = d.owner_id
             LEFT JOIN flashcards_progress fp ON u.id = fp.user_id
             {$whereClause}
             GROUP BY u.id
             ORDER BY u.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );

        $totalUsers = $db->fetch(
            "SELECT COUNT(*) as count FROM users {$whereClause}",
            $params
        )['count'];

        return $this->view('admin/users', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'page' => $page,
            'totalUsers' => $totalUsers,
            'totalPages' => ceil($totalUsers / $limit)
        ]);
    }

    public function words(Request $request)
    {
        $db = $this->container->get('database');
        
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $search = $request->get('search');
        $level = $request->get('level');
        
        $whereConditions = [];
        $params = [];
        
        if ($search) {
            $whereConditions[] = "(lemma LIKE :search OR meaning_en LIKE :search OR meaning_vn LIKE :search)";
            $params['search'] = "%{$search}%";
        }
        
        if ($level) {
            $whereConditions[] = "level = :level";
            $params['level'] = $level;
        }
        
        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        
        $words = $db->fetchAll(
            "SELECT w.*, u.name as creator_name,
                    COUNT(DISTINCT dw.deck_id) as deck_count,
                    COUNT(DISTINCT fp.user_id) as learner_count
             FROM words w
             LEFT JOIN users u ON w.created_by = u.id
             LEFT JOIN deck_words dw ON w.id = dw.word_id
             LEFT JOIN flashcards_progress fp ON w.id = fp.word_id
             {$whereClause}
             GROUP BY w.id
             ORDER BY w.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );

        $totalWords = $db->fetch(
            "SELECT COUNT(*) as count FROM words {$whereClause}",
            $params
        )['count'];

        return $this->view('admin/words', [
            'words' => $words,
            'search' => $search,
            'level' => $level,
            'page' => $page,
            'totalWords' => $totalWords,
            'totalPages' => ceil($totalWords / $limit)
        ]);
    }

    public function decks(Request $request)
    {
        $db = $this->container->get('database');
        
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $search = $request->get('search');
        $category = $request->get('category');
        
        $whereConditions = [];
        $params = [];
        
        if ($search) {
            $whereConditions[] = "(d.title LIKE :search OR d.description LIKE :search)";
            $params['search'] = "%{$search}%";
        }
        
        if ($category) {
            $whereConditions[] = "d.category = :category";
            $params['category'] = $category;
        }
        
        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        
        $decks = $db->fetchAll(
            "SELECT d.*, u.name as owner_name,
                    COUNT(DISTINCT dw.word_id) as word_count,
                    COUNT(DISTINCT ud.user_id) as subscriber_count,
                    COUNT(DISTINCT q.id) as quiz_count
             FROM decks d
             LEFT JOIN users u ON d.owner_id = u.id
             LEFT JOIN deck_words dw ON d.id = dw.deck_id
             LEFT JOIN user_decks ud ON d.id = ud.deck_id
             LEFT JOIN quizzes q ON d.id = q.deck_id
             {$whereClause}
             GROUP BY d.id
             ORDER BY d.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );

        $totalDecks = $db->fetch(
            "SELECT COUNT(*) as count FROM decks d {$whereClause}",
            $params
        )['count'];

        $categories = $this->deckModel->getCategories();

        return $this->view('admin/decks', [
            'decks' => $decks,
            'search' => $search,
            'category' => $category,
            'categories' => $categories,
            'page' => $page,
            'totalDecks' => $totalDecks,
            'totalPages' => ceil($totalDecks / $limit)
        ]);
    }

    public function deleteUser(Request $request)
    {
        $userId = $request->post('user_id');
        $csrfToken = $request->post('csrf_token');

        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token'
            ], 400);
        }

        try {
            $db = $this->container->get('database');
            
            // Don't allow deleting admin users
            $user = $this->userModel->find($userId);
            if ($user && $user['role'] === 'admin') {
                return $this->json([
                    'success' => false,
                    'message' => 'Cannot delete admin users'
                ], 400);
            }

            $result = $this->userModel->delete($userId);
            
            if ($result) {
                return $this->json([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Failed to delete user'
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteWord(Request $request)
    {
        $wordId = $request->post('word_id');
        $csrfToken = $request->post('csrf_token');

        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token'
            ], 400);
        }

        try {
            $result = $this->wordModel->delete($wordId);
            
            if ($result) {
                return $this->json([
                    'success' => true,
                    'message' => 'Word deleted successfully'
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Failed to delete word'
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteDeck(Request $request)
    {
        $deckId = $request->post('deck_id');
        $csrfToken = $request->post('csrf_token');

        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid security token'
            ], 400);
        }

        try {
            $result = $this->deckModel->delete($deckId);
            
            if ($result) {
                return $this->json([
                    'success' => true,
                    'message' => 'Deck deleted successfully'
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Failed to delete deck'
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
