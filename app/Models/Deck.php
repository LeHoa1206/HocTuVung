<?php

namespace App\Models;

/**
 * Deck Model
 */
class Deck extends Model
{
    protected $table = 'decks';
    protected $fillable = [
        'title', 'description', 'owner_id', 'visibility', 
        'category', 'tags', 'word_count', 'study_count', 'rating'
    ];

    public function getPublicDecks($limit = 20, $category = null)
    {
        $sql = "SELECT d.*, u.name as owner_name, 
                       COUNT(dw.word_id) as actual_word_count
                FROM decks d
                JOIN users u ON d.owner_id = u.id
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                WHERE d.visibility = 'public'";
        
        $params = [];
        
        if ($category) {
            $sql .= " AND d.category = :category";
            $params['category'] = $category;
        }
        
        $sql .= " GROUP BY d.id ORDER BY d.created_at DESC LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getDecksByOwner($ownerId)
    {
        $sql = "SELECT d.*, COUNT(dw.word_id) as actual_word_count
                FROM decks d
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                WHERE d.owner_id = :owner_id
                GROUP BY d.id
                ORDER BY d.created_at DESC";
        
        return $this->db->fetchAll($sql, ['owner_id' => $ownerId]);
    }

    public function getSubscribedDecks($userId)
    {
        $sql = "SELECT d.*, u.name as owner_name, COUNT(dw.word_id) as actual_word_count
                FROM decks d
                JOIN users u ON d.owner_id = u.id
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                JOIN user_decks ud ON d.id = ud.deck_id
                WHERE ud.user_id = :user_id
                GROUP BY d.id
                ORDER BY d.created_at DESC";
        
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }


    public function getDeckWithWords($deckId)
    {
        $sql = "SELECT d.*, u.name as owner_name
                FROM decks d
                JOIN users u ON d.owner_id = u.id
                WHERE d.id = :deck_id";
        
        $deck = $this->db->fetch($sql, ['deck_id' => $deckId]);
        
        if ($deck) {
            $wordModel = new Word();
            $deck['words'] = $wordModel->getWordsInDeck($deckId);
        }
        
        return $deck;
    }

    public function updateWordCount($deckId)
    {
        $sql = "UPDATE decks SET word_count = (
                    SELECT COUNT(*) FROM deck_words WHERE deck_id = :deck_id
                ) WHERE id = :deck_id";
        
        return $this->db->query($sql, ['deck_id' => $deckId]);
    }

    public function incrementStudyCount($deckId)
    {
        $sql = "UPDATE decks SET study_count = study_count + 1 WHERE id = :deck_id";
        return $this->db->query($sql, ['deck_id' => $deckId]);
    }

    public function getPopularDecks($limit = 10)
    {
        $sql = "SELECT d.*, u.name as owner_name,
                       COUNT(dw.word_id) as actual_word_count
                FROM decks d
                JOIN users u ON d.owner_id = u.id
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                WHERE d.visibility = 'public'
                GROUP BY d.id
                ORDER BY d.study_count DESC, d.rating DESC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql);
    }

    public function search($query, $limit = 20)
    {
        $sql = "SELECT d.*, u.name as owner_name,
                       COUNT(dw.word_id) as actual_word_count
                FROM decks d
                JOIN users u ON d.owner_id = u.id
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                WHERE d.visibility = 'public'
                  AND (d.title LIKE :query OR d.description LIKE :query)
                GROUP BY d.id
                ORDER BY 
                    CASE 
                        WHEN d.title = :exact_query THEN 1
                        WHEN d.title LIKE :prefix_query THEN 2
                        ELSE 3
                    END,
                    d.title ASC
                LIMIT {$limit}";
        
        $params = [
            'query' => "%{$query}%",
            'exact_query' => $query,
            'prefix_query' => "{$query}%"
        ];
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getCategories()
    {
        $sql = "SELECT DISTINCT category FROM decks WHERE category IS NOT NULL ORDER BY category";
        $results = $this->db->fetchAll($sql);
        
        return array_column($results, 'category');
    }

    public function getRatings($deckId)
    {
        $sql = "SELECT dr.*, u.name as user_name
                FROM deck_ratings dr
                JOIN users u ON dr.user_id = u.id
                WHERE dr.deck_id = :deck_id
                ORDER BY dr.created_at DESC";
        
        return $this->db->fetchAll($sql, ['deck_id' => $deckId]);
    }

    public function getAverageRating($deckId)
    {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as rating_count
                FROM deck_ratings 
                WHERE deck_id = :deck_id";
        
        return $this->db->fetch($sql, ['deck_id' => $deckId]);
    }

    public function updateRating($deckId)
    {
        $rating = $this->getAverageRating($deckId);
        $avgRating = $rating['avg_rating'] ? round($rating['avg_rating'], 2) : 0.00;
        
        $sql = "UPDATE decks SET rating = :rating WHERE id = :deck_id";
        return $this->db->query($sql, ['rating' => $avgRating, 'deck_id' => $deckId]);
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

    public function getUserDecks($userId)
    {
        $sql = "SELECT d.*, COUNT(dw.word_id) as actual_word_count
                FROM decks d
                LEFT JOIN deck_words dw ON d.id = dw.deck_id
                WHERE d.owner_id = :user_id
                GROUP BY d.id
                ORDER BY d.created_at DESC";
        
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }
}
