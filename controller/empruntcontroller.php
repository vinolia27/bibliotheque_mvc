<?php
require_once __DIR__ . '/../model/Emprunt.php';
require_once __DIR__ . '/../model/Database.php';

class EmpruntController {
    public function index() {
        $pdo = Database::getConnection();
        $emprunts = Emprunt::actifs($pdo);
        include __DIR__ . '/../view/emprunts/liste.php';
    }

    public function emprunter() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = Database::getConnection();
            Emprunt::create($pdo, $_POST['utilisateur_id'], $_POST['livre_id']);
            header("Location: index.php?controller=emprunt&action=index");
        }
        include __DIR__ . '/../view/emprunts/formulaire.php';
    }

    public function retour() {
        if (isset($_GET['id'])) {
            $pdo = Database::getConnection();
            Emprunt::retour($pdo, $_GET['id']);
            header("Location: index.php?controller=emprunt&action=index");
        }
    }
}
