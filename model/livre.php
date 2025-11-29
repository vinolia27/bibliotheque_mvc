<?php
class Livre {
    public static function all($pdo) {
        return $pdo->query("SELECT * FROM livres")->fetchAll();
    }

    public static function create($pdo, $titre, $auteur) {
        $stmt = $pdo->prepare("INSERT INTO livres (titre, auteur) VALUES (:titre, :auteur)");
        $stmt->execute([':titre' => htmlspecialchars($titre), ':auteur' => htmlspecialchars($auteur)]);
    }

    public static function delete($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
