<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class Programme {
    private $db;
    public function __construct() {
        $this->db = BaseDeDonnees::getInstance();
    }
public function listePage($page = 1, $limit = 5) {
    $offset = ($page - 1) * $limit;
    
    // Récupérer les programmes pour la page
    $stmt = $this->db->prepare("SELECT * FROM programmes ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
    $stmt->execute();
    $programmes = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    // Compter le nombre total de programmes pour la pagination
    $totalStmt = $this->db->query("SELECT COUNT(*) as total FROM programmes");
    $total = $totalStmt->fetch()['total'];

    return [
        'programmes' => $programmes,
        'total' => $total
    ];
}

    // Ajouter un programme
    public function ajouter($data) {
        $sql = "INSERT INTO programmes (domaine, mention, specialite, grade, niveau)
                VALUES (:domaine, :mention, :specialite, :grade, :niveau)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':domaine'=>$data['domaine'],
            ':mention'=>$data['mention'],
            ':specialite'=>$data['specialite'],
            ':grade'=>$data['grade'],
            ':niveau'=>$data['niveau']
        ]);
    }

    // Lister tous les programmes
    public function liste() {
        $stmt = $this->db->query("SELECT * FROM programmes ORDER BY id DESC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Supprimer
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM programmes WHERE id = :id");
        return $stmt->execute([':id'=>$id]);
    }

    // Modifier
    public function modifier($data) {
        $sql = "UPDATE programmes SET domaine=:domaine, mention=:mention, specialite=:specialite,
                grade=:grade, niveau=:niveau WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}
