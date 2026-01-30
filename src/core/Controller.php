<?php

namespace core;

class Controller
{
    public function render(string $view, array $data = [])
    {
        extract($data); // transforme ['title'=>'Accueil'] en $title

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}

