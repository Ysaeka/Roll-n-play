<?php
namespace core;

class Router
{
    public function handleRequest()
    {
        $url = $_GET['url'] ?? '/';

        // Route racine = accueil
        if ($url === '/' || $url === '') {
            $controller = new \controllers\HomeController();
            $controller->index();
            return;
        }

        // 404 simple pour l'instant
        http_response_code(404);
        echo "Page non trouvée";
    }
}
