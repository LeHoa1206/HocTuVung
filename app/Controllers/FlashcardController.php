<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Word;
use App\Models\Deck;
use App\Models\FlashcardProgress;

/**
 * Flashcard Controller - Hệ thống học flashcard siêu đỉnh
 */
class FlashcardController extends Controller
{
    private $wordModel;
    private $deckModel;
    private $progressModel;

    public function __construct($container)
    {
        parent::__construct($container);
        $this->wordModel = new Word();
        $this->deckModel = new Deck();
        $this->progressModel = new FlashcardProgress();
    }

    /**
     * Chọn deck để học
     */
    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $user = $this->auth->user();
        
        // Lấy decks của user
        $ownedDecks = $this->deckModel->getUserDecks($user['id']);
        $subscribedDecks = $this->deckModel->getSubscribedDecks($user['id']);
        $popularDecks = $this->deckModel->getPopularDecks(10);
        
        return $this->view('flashcards/index', [
            'ownedDecks' => $ownedDecks,
            'subscribedDecks' => $subscribedDecks,
            'popularDecks' => $popularDecks,
            'user' => $user
        ]);
    }

    /**
     * Bắt đầu học flashcard
     */
    public function study(Request $request)
    {
        $this->auth->requireAuth();
        
        $deckId = $request->get('deck_id');
        $mode = $request->get('mode', 'normal'); // normal, review, new
        
        if (!$deckId) {
            $_SESSION['flash_error'] = 'Vui lòng chọn deck để học';
            return $this->redirect('/flashcards');
        }
        
        $deck = $this->deckModel->find($deckId);
        if (!$deck) {
            $_SESSION['flash_error'] = 'Deck không tồn tại';
            return $this->redirect('/flashcards');
        }
        
        // Lấy từ vựng cần học
        $words = $this->getWordsToStudy($deckId, $mode);
        
        if (empty($words)) {
            $_SESSION['flash_info'] = 'Không có từ vựng nào để học trong deck này';
            return $this->redirect('/flashcards');
        }
        
        return $this->view('flashcards/study', [
            'deck' => $deck,
            'words' => $words,
            'mode' => $mode,
            'user' => $this->auth->user()
        ]);
    }

    /**
     * Xử lý kết quả học
     */
    public function submitResult(Request $request)
    {
        $this->auth->requireAuth();
        
        if (!$request->isPost()) {
            return $this->redirect('/flashcards');
        }
        
        $user = $this->auth->user();
        $wordId = $request->post('word_id');
        $deckId = $request->post('deck_id');
        $result = $request->post('result'); // correct, incorrect, easy, hard
        $timeSpent = $request->post('time_spent', 0);
        
        // Cập nhật tiến trình SRS
        $this->updateProgress($user['id'], $wordId, $deckId, $result, $timeSpent);
        
        return $this->json([
            'success' => true,
            'message' => 'Kết quả đã được lưu'
        ]);
    }

    /**
     * Lấy từ vựng cần học
     */
    private function getWordsToStudy($deckId, $mode)
    {
        $user = $this->auth->user();
        
        switch ($mode) {
            case 'review':
                // Từ cần ôn tập (SRS)
                return $this->progressModel->getWordsForReview($user['id'], $deckId);
            case 'new':
                // Từ mới chưa học
                return $this->progressModel->getNewWords($user['id'], $deckId);
            default:
                // Tất cả từ trong deck
                return $this->wordModel->getWordsByDeck($deckId);
        }
    }

    /**
     * Cập nhật tiến trình học
     */
    private function updateProgress($userId, $wordId, $deckId, $result, $timeSpent)
    {
        $progress = $this->progressModel->getProgress($userId, $wordId, $deckId);
        
        if (!$progress) {
            // Tạo progress mới
            $this->progressModel->create([
                'user_id' => $userId,
                'word_id' => $wordId,
                'deck_id' => $deckId,
                'ease' => 2.5,
                'interval_days' => 1,
                'repetitions' => 0,
                'next_review_date' => date('Y-m-d'),
                'review_count' => 0,
                'correct_count' => 0
            ]);
            $progress = $this->progressModel->getProgress($userId, $wordId, $deckId);
        }
        
        // Tính toán SRS
        $newEase = $this->calculateEase($progress['ease'], $result);
        $newInterval = $this->calculateInterval($progress['interval_days'], $newEase, $result);
        $newRepetitions = $result === 'correct' ? $progress['repetitions'] + 1 : 0;
        $nextReview = date('Y-m-d', strtotime("+{$newInterval} days"));
        
        // Cập nhật progress
        $this->progressModel->update($progress['id'], [
            'ease' => $newEase,
            'interval_days' => $newInterval,
            'repetitions' => $newRepetitions,
            'next_review_date' => $nextReview,
            'last_reviewed' => date('Y-m-d H:i:s'),
            'review_count' => $progress['review_count'] + 1,
            'correct_count' => $result === 'correct' ? $progress['correct_count'] + 1 : $progress['correct_count']
        ]);
    }

    /**
     * Tính toán ease factor (SM-2 algorithm)
     */
    private function calculateEase($currentEase, $result)
    {
        switch ($result) {
            case 'easy':
                return $currentEase + 0.15;
            case 'correct':
                return $currentEase;
            case 'hard':
                return max(1.3, $currentEase - 0.15);
            case 'incorrect':
                return max(1.3, $currentEase - 0.2);
            default:
                return $currentEase;
        }
    }

    /**
     * Tính toán interval
     */
    private function calculateInterval($currentInterval, $ease, $result)
    {
        if ($result === 'incorrect') {
            return 1; // Ôn lại ngay hôm sau
        }
        
        if ($currentInterval === 1) {
            return 6; // Lần đầu đúng -> 6 ngày
        }
        
        return round($currentInterval * $ease);
    }

    /**
     * Thống kê học tập
     */
    public function stats(Request $request)
    {
        $this->auth->requireAuth();
        
        $user = $this->auth->user();
        $deckId = $request->get('deck_id');
        
        $stats = $this->progressModel->getUserStats($user['id'], $deckId);
        
        return $this->view('flashcards/stats', [
            'stats' => $stats,
            'user' => $user
        ]);
    }
}
