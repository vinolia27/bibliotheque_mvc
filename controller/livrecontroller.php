<?php
require_once __DIR__ . '/../model/Livre.php';
require_once __DIR__ . '/../model/Database.php';

class LivreController {
    public function index() {
        $pdo = Database::getConnection();
        $livres = Livre::all($pdo);
        include __DIR__ . '/../view/livres/liste.php';
    }

    public function ajouter() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = Database::getConnection();
            Livre::create($pdo, $_POST['titre'], $_POST['auteur']);
            header("Location: index.php?controller=livre&action=index");
        }
        include __DIR__ . '/../view/livres/formulaire.php';
    }
}
