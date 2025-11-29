<?php
require_once __DIR__ . '/../model/Utilisateur.php';
require_once __DIR__ . '/../model/Database.php';

class UtilisateurController {
    public function index() {
        $pdo = Database::getConnection();
        $utilisateurs = Utilisateur::all($pdo);
        include __DIR__ . '/../view/utilisateurs/liste.php';
    }

    public function inscrire() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = Database::getConnection();
            Utilisateur::create($pdo, $_POST['nom'], $_POST['email']);
            header("Location: index.php?controller=utilisateur&action=index");
        }
        include __DIR__ . '/../view/utilisateurs/formulaire.php';
    }
}
