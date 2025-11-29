<?php
class Emprunt {
    public static function actifs($pdo) {
        return $pdo->query("SELECT * FROM emprunts WHERE date_retour IS NULL")->fetchAll();
    }

    public static function create($pdo, $utilisateur_id, $livre_id) {
        $stmt = $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt) VALUES (:uid, :lid, CURDATE())");
        $stmt->execute([':uid' => $utilisateur_id, ':lid' => $livre_id]);
    }

    public static function retour($pdo, $id) {
        $stmt = $pdo->prepare("UPDATE emprunts SET date_retour = CURDATE() WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
