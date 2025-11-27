<?php
namespace App\Models;

class Utilisateur {
    private $db;

    public function __construct() {
        $this->db = \App\Core\BaseDeDonnees::getInstance();
    }

    public function trouverParEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function creer($nom, $email, $mot_de_passe) {
        $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :mot_de_passe)");
        return $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
        ]);
    }
}
