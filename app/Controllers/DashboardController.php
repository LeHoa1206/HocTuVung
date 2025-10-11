<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Deck;
use App\Models\Word;
use App\Models\User;

/**
 * Dashboard Controller
 */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $this->auth->requireAuth();
        
        $user = $this->auth->user();
        $deckModel = new Deck();
        $wordModel = new Word();
        $userModel = new User();
        
        // Get user's decks
        $userDecks = $deckModel->getDecksByOwner($user['id']);
        
        // Get subscribed decks
        $subscribedDecks = $deckModel->getSubscribedDecks($user['id']);
        
        // Get popular decks
        $popularDecks = $deckModel->getPopularDecks(5);
        
        // Get study stats
        $studyStats = $userModel->getStudyStats($user['id']);
        
        // Get recent activity (if we have activity log)
        $recentActivity = [];
        
        return $this->view('dashboard/index', [
            'user' => $user,
            'userDecks' => $userDecks,
            'subscribedDecks' => $subscribedDecks,
            'popularDecks' => $popularDecks,
            'studyStats' => $studyStats,
            'recentActivity' => $recentActivity
        ]);
    }
}
