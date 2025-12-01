<?php

class Router
{
    public static function route($request)
    {
        $controllerName = !empty($request['controller']) ? ucfirst($request['controller']) . 'Controller' : 'HomeController';
        $methodName = !empty($request['action']) ? $request['action'] : 'index';

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            die("Controller $controllerName not found.");
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            die("Method $methodName not found in controller $controllerName.");
        }

        $controller->$methodName();
    }
}
