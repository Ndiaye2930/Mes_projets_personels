<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class ParentModel {
    private $db;
    public function __construct() {
        $this->db = BaseDeDonnees::getInstance();
    }

    public function ajouter($data) {
        $sql = "INSERT INTO parents (etudiant_id, nom, telephone, whatsapp, email)
                VALUES (:etudiant_id, :nom, :telephone, :whatsapp, :email)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':etudiant_id' => $data['etudiant_id'],
            ':nom' => $data['nom'],
            ':telephone' => $data['telephone'],
            ':whatsapp' => $data['whatsapp'],
            ':email' => $data['email']
        ]);
    }

    public function liste($etudiant_id) {
        $stmt = $this->db->prepare("SELECT * FROM parents WHERE etudiant_id = :etudiant_id ORDER BY id DESC");
        $stmt->execute([':etudiant_id' => $etudiant_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM parents WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function modifier($data) {
        $sql = "UPDATE parents SET nom=:nom, telephone=:telephone, whatsapp=:whatsapp, email=:email WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id'],
            ':nom' => $data['nom'],
            ':telephone' => $data['telephone'],
            ':whatsapp' => $data['whatsapp'],
            ':email' => $data['email']
        ]);
    }
}
