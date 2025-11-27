<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class UE {
    private $db;
    public function __construct() {
        $this->db = BaseDeDonnees::getInstance();
    }

    // Ajouter une UE
    public function ajouter($data) {
        $sql = "INSERT INTO ue (programme_id, nom, semestre) 
                VALUES (:programme_id, :nom, :semestre)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':programme_id' => $data['programme_id'],
            ':nom' => $data['nom'],
            ':semestre' => $data['semestre']
        ]);
    }

    // Lister les UE avec pagination
    public function liste($page = 1, $limit = 5) {
        $offset = ($page - 1) * $limit;

        // Total
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM ue");
        $total = $stmt->fetch()['total'];

        // Liste des UE
        $stmt = $this->db->prepare(
            "SELECT ue.*, programmes.domaine, programmes.mention 
             FROM ue 
             JOIN programmes ON ue.programme_id = programmes.id
             ORDER BY ue.id DESC 
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        $ues = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return ['ues' => $ues, 'total' => $total];
    }

    // Supprimer une UE
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM ue WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Modifier une UE
    public function modifier($data) {
        $sql = "UPDATE ue SET programme_id=:programme_id, nom=:nom, semestre=:semestre WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id'],
            ':programme_id' => $data['programme_id'],
            ':nom' => $data['nom'],
            ':semestre' => $data['semestre']
        ]);
    }

    // Lister les programmes pour dropdown
    public function listeProgrammes() {
        $stmt = $this->db->query("SELECT * FROM programmes ORDER BY domaine ASC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function listeToutes() {
    $stmt = $this->db->query("SELECT id, nom, semestre FROM ue ORDER BY nom ASC");
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

}
