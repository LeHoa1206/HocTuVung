<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

/**
 * Authentication Controller
 */
class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($this->auth->check()) {
            return $this->redirect('/dashboard');
        }

        $error = $this->getFlash('error');
        $success = $this->getFlash('success');
        
        return $this->view('auth/login', [
            'error' => $error,
            'success' => $success,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function login(Request $request)
    {
        if ($this->auth->check()) {
            return $this->redirect('/dashboard');
        }

        $email = $request->post('email');
        $password = $request->post('password');
        $csrfToken = $request->post('csrf_token');

        // Verify CSRF token
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            $this->flash('error', 'Invalid security token');
            return $this->redirect('/auth/login');
        }

        if (empty($email) || empty($password)) {
            $this->flash('error', 'Email and password are required');
            return $this->redirect('/auth/login');
        }

        $user = $this->auth->login($email, $password);
        
        if ($user) {
            $this->flash('success', 'Welcome back, ' . $user['name'] . '!');
            return $this->redirect('/dashboard');
        } else {
            $this->flash('error', 'Invalid email or password');
            return $this->redirect('/auth/login');
        }
    }

    public function showRegister(Request $request)
    {
        if ($this->auth->check()) {
            return $this->redirect('/dashboard');
        }

        $error = $this->getFlash('error');
        $success = $this->getFlash('success');
        
        return $this->view('auth/register', [
            'error' => $error,
            'success' => $success,
            'csrf_token' => $this->auth->generateCSRFToken()
        ]);
    }

    public function register(Request $request)
    {
        if ($this->auth->check()) {
            return $this->redirect('/dashboard');
        }

        $data = $request->post();
        $csrfToken = $request->post('csrf_token');

        // Verify CSRF token
        if (!$this->auth->verifyCSRFToken($csrfToken)) {
            $this->flash('error', 'Invalid security token');
            return $this->redirect('/auth/register');
        }

        // Validate input
        $rules = [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required'
        ];

        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->flash('error', implode(', ', array_merge(...array_values($errors))));
            return $this->redirect('/auth/register');
        }

        try {
            $user = $this->auth->register($data);
            
            if ($user) {
                $this->flash('success', 'Registration successful! Welcome to HocTuVung!');
                return $this->redirect('/dashboard');
            } else {
                $this->flash('error', 'Registration failed. Please try again.');
                return $this->redirect('/auth/register');
            }
        } catch (\Exception $e) {
            $this->flash('error', $e->getMessage());
            return $this->redirect('/auth/register');
        }
    }

    public function logout(Request $request)
    {
        $this->auth->logout();
        $this->flash('success', 'You have been logged out successfully');
        return $this->redirect('/');
    }
}
