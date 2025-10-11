<?php

namespace App\Core;

/**
 * Container Class for Dependency Injection
 */
class Container
{
    private $services = [];

    public function set($name, $factory)
    {
        $this->services[$name] = $factory;
    }

    public function get($name)
    {
        if (!isset($this->services[$name])) {
            throw new \Exception("Service '{$name}' not found");
        }

        $factory = $this->services[$name];
        
        if (is_callable($factory)) {
            return $factory();
        }
        
        return $factory;
    }

    public function has($name)
    {
        return isset($this->services[$name]);
    }
}
