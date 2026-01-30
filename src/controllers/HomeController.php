<?php
namespace controllers;

use core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $this->render('accueil', [
            'title' => 'Accueil'
        ]);
    }
}
