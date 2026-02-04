<?php

namespace App;



class Route
{

    private static $routes = [];


    public static function get($url, $controllerMethod)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            self::$routes[$url] = $controllerMethod;
        }
    }

    public static function post($url, $controllerMethod)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::$routes[$url] = $controllerMethod;
        }
    }



    public static function put($url, $controllerMethod)
    {
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            ($_POST['method'] ?? '') === 'PUT'
        ) {
            self::$routes[$url] = $controllerMethod;
        }
    }


    public static function delete($url, $controllerMethod)
    {
        if (
            $_SERVER['REQUEST_METHOD'] === 'DELETE'
            || ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['method'] ?? '') === 'DELETE')
        ) {
            self::$routes[$url] = $controllerMethod;
        }
    }


    private static function mapAction($method)
    {
        return match (true) {
            preg_match('/^(store|create|createAction)$/i', $method) => "create",
            preg_match('/^(update|updateAction)$/i', $method) => "update",
            preg_match('/^(delete|remove)$/i', $method) => "delete",
            default => null,
        };
    }


    private static function autoLog($uri, $controller, $method, $extra = [])
    {
        $action = self::mapAction($method);

        if ($action === null)
            return;

        if (!isset($_SESSION['user']))
            return;
        if (strpos($uri, '/admin') !== 0)
            return;

        $controllerName = strtolower((new \ReflectionClass($controller))->getShortName());
        $controllerName = str_ireplace("controller", "", $controllerName);


    }


    public static function dispatch($uri)
    {
        $uri = explode('?', $uri)[0];

        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }


        if (preg_match('#^/product/[\w-]+-(\d+)$#', $uri, $matches)) {
            if (isset(self::$routes['/product/{slug}-{id}'])) {
                list($controller, $method) = explode("@", self::$routes['/product/{slug}-{id}']);
                $instance = new $controller();
                // log với id sản phẩm
                self::autoLog($uri, $controller, $method, ['id' => $matches[1]]);
                return $instance->$method($matches[1]);
            }
        }



        if (array_key_exists($uri, self::$routes)) {
            list($controller, $method) = explode("@", self::$routes[$uri]);
            $instance = new $controller();
            self::autoLog($uri, $controller, $method);
            return $instance->$method();
        }


        $parts = explode('/', $uri);
        $lastPart = end($parts);
        $part1 = implode('/', array_slice($parts, 0, -1));
        $part2 = is_numeric($lastPart) ? (int) $lastPart : null;

        if ($part2 !== null && array_key_exists($part1 . '/{id}', self::$routes)) {
            list($controller, $method) = explode("@", self::$routes[$part1 . '/{id}']);
            $instance = new $controller();
            self::autoLog($uri, $controller, $method, ['id' => $part2]);
            return $instance->$method($part2);
        }

        echo "not found";
    }


}
