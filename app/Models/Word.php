<?php

namespace App\Models;

/**
 * Word Model
 */
class Word extends Model
{
    protected $table = 'words';
    protected $fillable = [
        'lemma', 'pos', 'ipa', 'meaning_en', 'meaning_vn', 
        'example_en', 'example_vn', 'audio_url', 'image_url', 
        'tags', 'level', 'difficulty_score', 'created_by'
    ];

    public function search($query, $limit = 20)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE lemma LIKE :query 
                   OR meaning_en LIKE :query 
                   OR meaning_vn LIKE :query
                ORDER BY 
                    CASE 
                        WHEN lemma = :exact_query THEN 1
                        WHEN lemma LIKE :prefix_query THEN 2
                        ELSE 3
                    END,
                    lemma ASC
                LIMIT {$limit}";
        
        $params = [
            'query' => "%{$query}%",
            'exact_query' => $query,
            'prefix_query' => "{$query}%"
        ];
        
        return $this->db->fetchAll($sql, $params);
    }

    public function findByLevel($level, $limit = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE level = :level ORDER BY lemma ASC";
        $params = ['level' => $level];
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getRandomWords($limit = 10, $level = null)
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        
        if ($level) {
            $sql .= " WHERE level = :level";
            $params['level'] = $level;
        }
        
        $sql .= " ORDER BY RAND() LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getWordsInDeck($deckId)
    {
        $sql = "SELECT w.*, dw.position 
                FROM words w
                JOIN deck_words dw ON w.id = dw.word_id
                WHERE dw.deck_id = :deck_id
                ORDER BY dw.position ASC";
        
        return $this->db->fetchAll($sql, ['deck_id' => $deckId]);
    }

    public function findByLemma($lemma)
    {
        $sql = "SELECT * FROM {$this->table} WHERE lemma = :lemma LIMIT 1";
        return $this->db->fetch($sql, ['lemma' => $lemma]);
    }

    public function count($conditions = [])
    {
        $whereClause = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereParts = [];
            foreach ($conditions as $key => $value) {
                if (strpos($key, 'search') !== false) {
                    $whereParts[] = "(lemma LIKE :{$key} OR meaning_vn LIKE :{$key} OR meaning_en LIKE :{$key})";
                } else {
                    $whereParts[] = "{$key} = :{$key}";
                }
                $params[$key] = $value;
            }
            $whereClause = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $sql = "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}";
        $result = $this->db->fetch($sql, $params);
        return $result['total'] ?? 0;
    }

    public function getWordsByTags($tags, $limit = 20)
    {
        $tagArray = is_array($tags) ? $tags : explode(',', $tags);
        $tagConditions = [];
        $params = [];
        
        foreach ($tagArray as $index => $tag) {
            $tagConditions[] = "tags LIKE :tag{$index}";
            $params["tag{$index}"] = "%{$tag}%";
        }
        
        $whereClause = 'WHERE ' . implode(' OR ', $tagConditions);
        $sql = "SELECT * FROM {$this->table} {$whereClause} ORDER BY lemma ASC LIMIT {$limit}";
        return $this->db->fetchAll($sql, $params);
    }

    public function addToDeck($wordId, $deckId, $position = null)
    {
        if ($position === null) {
            $sql = "SELECT COALESCE(MAX(position), 0) + 1 as next_position FROM deck_words WHERE deck_id = :deck_id";
            $result = $this->db->fetch($sql, ['deck_id' => $deckId]);
            $position = $result['next_position'];
        }
        
        $sql = "INSERT IGNORE INTO deck_words (deck_id, word_id, position) VALUES (:deck_id, :word_id, :position)";
        return $this->db->query($sql, [
            'deck_id' => $deckId,
            'word_id' => $wordId,
            'position' => $position
        ]);
    }

    public function removeFromDeck($wordId, $deckId)
    {
        $sql = "DELETE FROM deck_words WHERE word_id = :word_id AND deck_id = :deck_id";
        return $this->db->query($sql, ['word_id' => $wordId, 'deck_id' => $deckId]);
    }

    public function getRelatedWords($wordId, $limit = 5)
    {
        $word = $this->find($wordId);
        if (!$word) {
            return [];
        }
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE id != :word_id 
                  AND (pos = :pos OR level = :level)
                ORDER BY RAND() 
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, [
            'word_id' => $wordId,
            'pos' => $word['pos'],
            'level' => $word['level']
        ]);
    }

    public function getWordsByDeck($deckId, $limit = 50)
    {
        $sql = "SELECT w.*, dw.position
                FROM words w
                JOIN deck_words dw ON w.id = dw.word_id
                WHERE dw.deck_id = :deck_id
                ORDER BY dw.position ASC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, ['deck_id' => $deckId]);
    }

    public function getReviews($wordId)
    {
        $sql = "SELECT wr.*, u.name as user_name
                FROM word_reviews wr
                JOIN users u ON wr.user_id = u.id
                WHERE wr.word_id = :word_id
                ORDER BY wr.created_at DESC";
        
        return $this->db->fetchAll($sql, ['word_id' => $wordId]);
    }

    public function getAverageRating($wordId)
    {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count
                FROM word_reviews 
                WHERE word_id = :word_id";
        
        return $this->db->fetch($sql, ['word_id' => $wordId]);
    }

}
