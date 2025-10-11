<?php

namespace App\Models;

/**
 * Flashcard Progress Model - Quản lý tiến trình học SRS
 */
class FlashcardProgress extends Model
{
    protected $table = 'flashcards_progress';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lấy từ cần ôn tập
     */
    public function getWordsForReview($userId, $deckId, $limit = 20)
    {
        $sql = "SELECT w.*, fp.ease, fp.interval_days, fp.repetitions, fp.next_review_date
                FROM words w
                JOIN deck_words dw ON w.id = dw.word_id
                JOIN flashcards_progress fp ON w.id = fp.word_id
                WHERE fp.user_id = :user_id 
                AND fp.deck_id = :deck_id
                AND fp.next_review_date <= CURDATE()
                ORDER BY fp.next_review_date ASC, fp.ease ASC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, [
            'user_id' => $userId,
            'deck_id' => $deckId
        ]);
    }

    /**
     * Lấy từ mới chưa học
     */
    public function getNewWords($userId, $deckId, $limit = 20)
    {
        $sql = "SELECT w.*
                FROM words w
                JOIN deck_words dw ON w.id = dw.word_id
                LEFT JOIN flashcards_progress fp ON w.id = fp.word_id AND fp.user_id = :user_id AND fp.deck_id = :deck_id
                WHERE dw.deck_id = :deck_id
                AND fp.id IS NULL
                ORDER BY dw.position ASC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, [
            'user_id' => $userId,
            'deck_id' => $deckId
        ]);
    }

    /**
     * Lấy tiến trình của user
     */
    public function getProgress($userId, $wordId, $deckId)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id 
                AND word_id = :word_id 
                AND deck_id = :deck_id";
        
        return $this->db->fetch($sql, [
            'user_id' => $userId,
            'word_id' => $wordId,
            'deck_id' => $deckId
        ]);
    }

    /**
     * Tạo tiến trình mới
     */
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} 
                (user_id, word_id, deck_id, ease, interval_days, repetitions, next_review_date, review_count, correct_count) 
                VALUES (:user_id, :word_id, :deck_id, :ease, :interval_days, :repetitions, :next_review_date, :review_count, :correct_count)";
        
        return $this->db->query($sql, $data);
    }

    /**
     * Cập nhật tiến trình
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            $fields[] = "{$key} = :{$key}";
            $params[$key] = $value;
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Lấy thống kê user
     */
    public function getUserStats($userId, $deckId = null)
    {
        $whereClause = "WHERE fp.user_id = :user_id";
        $params = ['user_id' => $userId];
        
        if ($deckId) {
            $whereClause .= " AND fp.deck_id = :deck_id";
            $params['deck_id'] = $deckId;
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_words,
                    SUM(fp.review_count) as total_reviews,
                    SUM(fp.correct_count) as correct_answers,
                    AVG(fp.ease) as avg_ease,
                    COUNT(CASE WHEN fp.next_review_date <= CURDATE() THEN 1 END) as due_reviews,
                    COUNT(CASE WHEN fp.repetitions = 0 THEN 1 END) as new_words
                FROM flashcards_progress fp
                {$whereClause}";
        
        return $this->db->fetch($sql, $params);
    }

    /**
     * Lấy streak học tập
     */
    public function getStudyStreak($userId)
    {
        $sql = "SELECT COUNT(DISTINCT DATE(last_reviewed)) as streak_days
                FROM {$this->table}
                WHERE user_id = :user_id
                AND last_reviewed >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                ORDER BY last_reviewed DESC";
        
        $result = $this->db->fetch($sql, ['user_id' => $userId]);
        return $result['streak_days'] ?? 0;
    }

    /**
     * Lấy từ khó nhất
     */
    public function getHardestWords($userId, $limit = 10)
    {
        $sql = "SELECT w.lemma, w.meaning_vn, fp.ease, fp.review_count, fp.correct_count
                FROM words w
                JOIN flashcards_progress fp ON w.id = fp.word_id
                WHERE fp.user_id = :user_id
                AND fp.review_count > 0
                ORDER BY fp.ease ASC, (fp.correct_count / fp.review_count) ASC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    /**
     * Reset tiến trình
     */
    public function resetProgress($userId, $deckId = null)
    {
        $whereClause = "WHERE user_id = :user_id";
        $params = ['user_id' => $userId];
        
        if ($deckId) {
            $whereClause .= " AND deck_id = :deck_id";
            $params['deck_id'] = $deckId;
        }
        
        $sql = "DELETE FROM {$this->table} {$whereClause}";
        return $this->db->query($sql, $params);
    }
}
