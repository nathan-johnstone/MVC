<?php
//SESSION
session_start();

//TOOLS
include('../tools/env.php');
include('../tools/tools.php');

//PATHS
/* Home */
$_ENV['home'] = "/";

//AUTOLOADER
spl_autoload_register(function (string $class) {
    if (str_starts_with($class, 'Controller')) {
        $class = explode('\\', $class);
        include(dirname(__DIR__) . "/controller/" . $class[1] . ".php");
    } elseif (str_starts_with($class, 'Model')) {
        $class = explode('\\', $class);
        include(dirname(__DIR__) . "/model/" . $class[1] . ".php");
    } elseif (str_starts_with($class, 'View')) {
        $class = explode('\\', $class);
        include(dirname(__DIR__) . "/view/" . $class[1] . ".php");
    }
});

//ROUTEUR
$url = parse_url($_SERVER['REQUEST_URI']);
$path = isset($url['path']) ? $url['path'] : '/';
switch ($path) {
/* Home */
    case $_ENV['home']:
        $controller = new Controller\Controller(new Model\Model, new View\ViewHome("Accueil"));
        $controller->render();
        break;

/* 404 */
    default:
        header('HTTP/1.0 404 Not Found', true, 404);
        $controller = new Controller\Controller(new Model\Model, new View\View("Erreur 404"));
        $controller->render();
        break;
};
