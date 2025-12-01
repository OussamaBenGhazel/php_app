<?php
require_once __DIR__ . '/../core/Controller.php';

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            'Gestion des rôles (admin, entraîneur, adhérent)',
            'CRUD complet sur utilisateurs, activités et inscriptions',
            'Planning des activités et suivi des inscriptions',
            'Templates séparés front-office/back-office',
        ];

        $this->view('home/index', ['features' => $features], 'front/layout');
    }
}

