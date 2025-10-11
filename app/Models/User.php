<?php

namespace App\Models;

/**
 * User Model
 */
class User extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'name', 'email', 'password_hash', 'role', 'avatar_url', 
        'settings', 'email_verified_at', 'last_login'
    ];
    protected $hidden = ['password_hash'];

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email";
        return $this->db->fetch($sql, ['email' => $email]);
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function getDecks($userId, $limit = null)
    {
        $sql = "SELECT d.*, u.name as owner_name 
                FROM decks d 
                JOIN users u ON d.owner_id = u.id 
                WHERE d.owner_id = :user_id 
                ORDER BY d.created_at DESC";
        
        $params = ['user_id' => $userId];
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getSubscribedDecks($userId)
    {
        $sql = "SELECT d.*, u.name as owner_name, ud.subscribed_at
                FROM user_decks ud
                JOIN decks d ON ud.deck_id = d.id
                JOIN users u ON d.owner_id = u.id
                WHERE ud.user_id = :user_id
                ORDER BY ud.subscribed_at DESC";
        
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    public function getStudyStats($userId)
    {
        $sql = "SELECT 
                    COUNT(DISTINCT fp.word_id) as words_learned,
                    COUNT(fp.id) as total_reviews,
                    SUM(fp.correct_count) as correct_answers,
                    COUNT(DISTINCT fp.deck_id) as decks_studied
                FROM flashcards_progress fp
                WHERE fp.user_id = :user_id";
        
        return $this->db->fetch($sql, ['user_id' => $userId]);
    }

    public function subscribeToDeck($userId, $deckId)
    {
        $sql = "INSERT IGNORE INTO user_decks (user_id, deck_id) VALUES (:user_id, :deck_id)";
        return $this->db->query($sql, ['user_id' => $userId, 'deck_id' => $deckId]);
    }

    public function unsubscribeFromDeck($userId, $deckId)
    {
        $sql = "DELETE FROM user_decks WHERE user_id = :user_id AND deck_id = :deck_id";
        return $this->db->query($sql, ['user_id' => $userId, 'deck_id' => $deckId]);
    }

    public function isSubscribedToDeck($userId, $deckId)
    {
        $sql = "SELECT id FROM user_decks WHERE user_id = :user_id AND deck_id = :deck_id";
        return $this->db->fetch($sql, ['user_id' => $userId, 'deck_id' => $deckId]) !== false;
    }
}
