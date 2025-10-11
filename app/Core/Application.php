<?php

namespace App\Core;

/**
 * Main Application Class
 */
class Application
{
    private $router;
    private $container;

    public function __construct()
    {
        $this->container = new Container();
        $this->router = new Router();
        $this->setupServices();
        $this->setupRoutes();
    }

    private function setupServices()
    {
        // Database
        $this->container->set('database', function() {
            return new Database();
        });

        // Session
        $this->container->set('session', function() {
            return new Session();
        });

        // Auth
        $this->container->set('auth', function() {
            return new Auth($this->container->get('database'), $this->container->get('session'));
        });

        // AI Service
        $this->container->set('ai', function() {
            return new AIService();
        });
    }

    private function setupRoutes()
    {
        // Auth routes
        $this->router->get('/auth/login', 'AuthController@showLogin');
        $this->router->post('/auth/login', 'AuthController@login');
        $this->router->get('/auth/register', 'AuthController@showRegister');
        $this->router->post('/auth/register', 'AuthController@register');
        $this->router->post('/auth/logout', 'AuthController@logout');

        // Home
        $this->router->get('/', 'HomeController@index');
        
        // Dashboard
        $this->router->get('/dashboard', 'DashboardController@index');

        // Words
        $this->router->get('/words', 'WordController@index');
        $this->router->get('/words/create', 'WordController@create');
        $this->router->post('/words', 'WordController@store');
        $this->router->get('/words/{id}', 'WordController@show');
        $this->router->get('/words/{id}/edit', 'WordController@edit');
        $this->router->put('/words/{id}', 'WordController@update');
        $this->router->delete('/words/{id}', 'WordController@destroy');

        // Decks
        $this->router->get('/decks', 'DeckController@index');
        $this->router->get('/decks/create', 'DeckController@create');
        $this->router->post('/decks', 'DeckController@store');
        $this->router->get('/decks/{id}', 'DeckController@show');
        $this->router->get('/decks/{id}/edit', 'DeckController@edit');
        $this->router->put('/decks/{id}', 'DeckController@update');
        $this->router->delete('/decks/{id}', 'DeckController@destroy');

        // Flashcards
        $this->router->get('/flashcards', 'FlashcardController@index');
        $this->router->get('/flashcards/study', 'FlashcardController@study');
        $this->router->post('/flashcards/submit', 'FlashcardController@submitResult');
        $this->router->get('/flashcards/stats', 'FlashcardController@stats');

        // Learning
        $this->router->get('/learn/{deck_id}', 'LearnController@start');
        $this->router->post('/learn/flashcard', 'LearnController@reviewFlashcard');
        $this->router->post('/learn/quiz', 'LearnController@submitQuiz');

        // Dictionary
        $this->router->get('/dictionary', 'DictionaryController@index');
        $this->router->get('/dictionary/search', 'DictionaryController@search');

        // AI Chat
        $this->router->post('/api/ai/chat', 'AIController@chat');
        $this->router->post('/api/ai/generate-quiz', 'AIController@generateQuiz');

        // API Routes
        $this->router->get('/api/words', 'API\WordController@index');
        $this->router->post('/api/words', 'API\WordController@store');
        $this->router->get('/api/decks', 'API\DeckController@index');
        $this->router->post('/api/decks', 'API\DeckController@store');

        // Admin routes
        $this->router->get('/admin', 'AdminController@index');
        $this->router->get('/admin/users', 'AdminController@users');
        $this->router->get('/admin/words', 'AdminController@words');
        $this->router->get('/admin/decks', 'AdminController@decks');
    }

    public function run()
    {
        $request = new Request();
        $response = $this->router->dispatch($request, $this->container);
        $response->send();
    }
}
