<?php
class Utilisateur {
    public static function all($pdo) {
        return $pdo->query("SELECT * FROM utilisateurs")->fetchAll();
    }

    public static function create($pdo, $nom, $email) {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email) VALUES (:nom, :email)");
        $stmt->execute([':nom' => htmlspecialchars($nom), ':email' => htmlspecialchars($email)]);
    }
}
