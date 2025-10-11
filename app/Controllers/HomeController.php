<?php

namespace App\Controllers;

use App\Core\Request;

/**
 * Home Controller
 */
class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($this->auth->check()) {
            return $this->redirect('/dashboard');
        }

        return $this->view('home/index');
    }
}
