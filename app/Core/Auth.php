<?php

namespace App\Core;

use App\Models\User;

/**
 * Authentication Class
 */
class Auth
{
    private $db;
    private $session;
    private $userModel;

    public function __construct(Database $db, Session $session)
    {
        $this->db = $db;
        $this->session = $session;
        $this->userModel = new User();
    }

    public function login($email, $password)
    {
        $user = $this->userModel->findByEmail($email);
        
        if (!$user || !$this->userModel->verifyPassword($password, $user['password_hash'])) {
            return false;
        }

        // Update last login
        $this->userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        // Set session
        $this->session->set('user_id', $user['id']);
        $this->session->set('user_name', $user['name']);
        $this->session->set('user_email', $user['email']);
        $this->session->set('user_role', $user['role']);
        
        // Regenerate session ID for security
        $this->session->regenerate();

        return $user;
    }

    public function register($data)
    {
        // Validate required fields
        $required = ['name', 'email', 'password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field '{$field}' is required");
            }
        }

        // Check if email already exists
        if ($this->userModel->findByEmail($data['email'])) {
            throw new \Exception('Email already exists');
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        // Validate password strength
        if (strlen($data['password']) < 6) {
            throw new \Exception('Password must be at least 6 characters');
        }

        // Hash password
        $data['password_hash'] = $this->userModel->hashPassword($data['password']);
        unset($data['password']);

        // Create user
        $userId = $this->userModel->create($data);
        
        if ($userId) {
            // Auto login after registration
            $user = $this->userModel->find($userId);
            $this->session->set('user_id', $user['id']);
            $this->session->set('user_name', $user['name']);
            $this->session->set('user_email', $user['email']);
            $this->session->set('user_role', $user['role']);
            
            return $user;
        }

        return false;
    }

    public function logout()
    {
        $this->session->destroy();
    }

    public function check()
    {
        return $this->session->has('user_id');
    }

    public function user()
    {
        if (!$this->check()) {
            return null;
        }

        $userId = $this->session->get('user_id');
        return $this->userModel->find($userId);
    }

    public function id()
    {
        return $this->session->get('user_id');
    }

    public function isAdmin()
    {
        return $this->session->get('user_role') === 'admin';
    }

    public function requireAuth()
    {
        if (!$this->check()) {
            header('Location: /auth/login');
            exit;
        }
    }

    public function requireAdmin()
    {
        $this->requireAuth();
        
        if (!$this->isAdmin()) {
            header('Location: /dashboard');
            exit;
        }
    }

    public function guest()
    {
        return !$this->check();
    }

    public function generateCSRFToken()
    {
        $token = bin2hex(random_bytes(32));
        $this->session->set(CSRF_TOKEN_NAME, $token);
        return $token;
    }

    public function verifyCSRFToken($token)
    {
        $sessionToken = $this->session->get(CSRF_TOKEN_NAME);
        return $token && $sessionToken && hash_equals($sessionToken, $token);
    }
}
