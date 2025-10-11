<?php

namespace App\Controllers;

use App\Core\Container;
use App\Core\Request;
use App\Core\Response;
use App\Core\Auth;

/**
 * Base Controller Class
 */
abstract class Controller
{
    protected $container;
    protected $auth;

    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->auth = $container->get('auth');
    }

    protected function view($template, $data = [])
    {
        $data['auth'] = $this->auth;
        $data['user'] = $this->auth->user();
        
        extract($data);
        
        $templatePath = ROOT_PATH . "/app/Views/{$template}.php";
        
        if (!file_exists($templatePath)) {
            throw new \Exception("View template '{$template}' not found");
        }
        
        ob_start();
        include $templatePath;
        $content = ob_get_clean();
        
        return new Response($content);
    }

    protected function json($data, $statusCode = 200)
    {
        return new Response(json_encode($data), $statusCode, ['Content-Type' => 'application/json']);
    }

    protected function redirect($url, $statusCode = 302)
    {
        return new Response('', $statusCode, ['Location' => $url]);
    }

    protected function validate($data, $rules)
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            $ruleParts = explode('|', $rule);
            
            foreach ($ruleParts as $rulePart) {
                $ruleName = $rulePart;
                $ruleValue = null;
                
                if (strpos($rulePart, ':') !== false) {
                    list($ruleName, $ruleValue) = explode(':', $rulePart, 2);
                }
                
                switch ($ruleName) {
                    case 'required':
                        if (empty($value)) {
                            $errors[$field][] = "The {$field} field is required";
                        }
                        break;
                        
                    case 'email':
                        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = "The {$field} field must be a valid email";
                        }
                        break;
                        
                    case 'min':
                        if (!empty($value) && strlen($value) < $ruleValue) {
                            $errors[$field][] = "The {$field} field must be at least {$ruleValue} characters";
                        }
                        break;
                        
                    case 'max':
                        if (!empty($value) && strlen($value) > $ruleValue) {
                            $errors[$field][] = "The {$field} field must not exceed {$ruleValue} characters";
                        }
                        break;
                        
                    case 'confirmed':
                        $confirmField = $field . '_confirmation';
                        if (!isset($data[$confirmField]) || $value !== $data[$confirmField]) {
                            $errors[$field][] = "The {$field} confirmation does not match";
                        }
                        break;
                }
            }
        }
        
        return $errors;
    }

    protected function flash($key, $value)
    {
        $session = $this->container->get('session');
        $session->set($key, $value);
    }

    protected function getFlash($key, $default = null)
    {
        $session = $this->container->get('session');
        return $session->getFlash($key, $default);
    }
}
