<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class EC {
    private $db;
    public function __construct() {
        $this->db = BaseDeDonnees::getInstance();
    }

    // Ajouter un EC
    public function ajouter($data) {
        $sql = "INSERT INTO ec (ue_id, nom, vht, vhp, vhtp, credits)
                VALUES (:ue_id, :nom, :vht, :vhp, :vhtp, :credits)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':ue_id' => $data['ue_id'],
            ':nom' => $data['nom'],
            ':vht' => $data['vht'],
            ':vhp' => $data['vhp'],
            ':vhtp' => $data['vhtp'],
            ':credits' => $data['credits']
        ]);
    }

    // Lister les EC avec pagination
    public function liste($page=1, $limit=5) {
        $offset = ($page - 1) * $limit;

        // Total
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM ec");
        $total = $stmt->fetch()['total'];

        // Liste des EC avec join sur UE
        $stmt = $this->db->prepare(
            "SELECT ec.*, ue.nom as ue_nom, ue.semestre 
             FROM ec 
             JOIN ue ON ec.ue_id = ue.id
             ORDER BY ec.id DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        $ecs = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return ['ecs' => $ecs, 'total' => $total];
    }

    // Supprimer un EC
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM ec WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Modifier un EC
    public function modifier($data) {
        $sql = "UPDATE ec SET ue_id=:ue_id, nom=:nom, vht=:vht, vhp=:vhp, vhtp=:vhtp, credits=:credits WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id'],
            ':ue_id' => $data['ue_id'],
            ':nom' => $data['nom'],
            ':vht' => $data['vht'],
            ':vhp' => $data['vhp'],
            ':vhtp' => $data['vhtp'],
            ':credits' => $data['credits']
        ]);
    }

    // Lister les UE pour dropdown
   
    // Liste des EC par UE
    public function listeParUE($ue_id) {
        $stmt = $this->db->prepare("SELECT id, nom FROM ec WHERE ue_id=:ue_id ORDER BY nom");
        $stmt->execute([':ue_id'=>$ue_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
