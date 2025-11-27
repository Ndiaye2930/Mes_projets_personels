<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class Evaluation {
    private $db;
    public function __construct() {
        $this->db = BaseDeDonnees::getInstance();
    }
public function listeAjax() {
    $page = $_GET['page'] ?? 1;
    $etudiant_id = $_GET['etudiant_id'] ?? '';

    $limit = 5;
    $offset = ($page - 1) * $limit;

    $sql = "SELECT e.id, e.mds, e.nef, et.nom as etudiant_nom, ue.nom as ue_nom, ec.nom as ec_nom
            FROM evaluations e
            JOIN etudiants et ON e.etudiant_id = et.id
            JOIN ec ON e.ec_id = ec.id
            JOIN ue ON ec.ue_id = ue.id";
    
    $params = [];
    if($etudiant_id){
        $sql .= " WHERE et.id = :etudiant_id";
        $params[':etudiant_id'] = $etudiant_id;
    }
    $sql .= " ORDER BY e.id DESC LIMIT :limit OFFSET :offset";

    $stmt = BaseDeDonnees::getInstance()->prepare($sql);
    foreach($params as $k=>$v) $stmt->bindValue($k,$v);
    $stmt->bindValue(':limit',$limit,\PDO::PARAM_INT);
    $stmt->bindValue(':offset',$offset,\PDO::PARAM_INT);
    $stmt->execute();
    $evaluations = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    // Total count
    $count_sql = "SELECT COUNT(*) FROM evaluations e";
    if($etudiant_id) $count_sql .= " WHERE e.etudiant_id = $etudiant_id";
    $total = BaseDeDonnees::getInstance()->query($count_sql)->fetchColumn();

    echo json_encode(['evaluations'=>$evaluations,'total'=>$total]);
}

    // Ajouter une évaluation
    public function ajouter($data) {
    if (empty($data['etudiant_id']) || empty($data['ec_id'])) {
        return false;
    }

    $sql = "INSERT INTO evaluations (ec_id, etudiant_id, mds, nef, presence, commentaire)
            VALUES (:ec_id, :etudiant_id, :mds, :nef, :presence, :commentaire)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':ec_id' => $data['ec_id'],
        ':etudiant_id' => $data['etudiant_id'],
        ':mds' => $data['mds'],
        ':nef' => $data['nef'],
        ':presence' => $data['presence'] ?? 'Présent',
        ':commentaire' => $data['commentaire'] ?? null
    ]);
}



    // Lister toutes les évaluations d’un étudiant
  public function liste($etudiant_id = 0) {
    $sql = "SELECT e.id, e.mds, e.nef,
                   et.id AS etudiant_id, et.nom AS etudiant_nom, et.prenoms AS etudiant_prenoms,
                   ue.id AS ue_id, ue.nom AS ue_nom,
                   ec.id AS ec_id, ec.nom AS ec_nom
            FROM evaluations e
            JOIN etudiants et ON e.etudiant_id = et.id
            JOIN ec ON e.ec_id = ec.id
            JOIN ue ON ec.ue_id = ue.id";
    
    if($etudiant_id) {
        $sql .= " WHERE et.id = :etudiant_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':etudiant_id'=>$etudiant_id]);
    } else {
        $stmt = $this->db->query($sql);
    }

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}


    // Supprimer une évaluation
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM evaluations WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Modifier une évaluation
   public function modifier($data) {
    $sql = "UPDATE evaluations
            SET mds = :mds, nef = :nef, presence = :presence, commentaire = :commentaire
            WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':id' => $data['id'],
        ':mds' => $data['mds'],
        ':nef' => $data['nef'],
        ':presence' => $data['presence'] ?? 'Présent',
        ':commentaire' => $data['commentaire'] ?? null
    ]);
}

    // Calcul de la MUE pour un EC
    public function calculMUE($mds, $nef) {
        return ($mds + 2*$nef)/3;
    }

    // Calcul du nombre de crédits capitalisés (NCC)
    public function calculNCC($evaluations) {
        $totalCr = 0;
        foreach($evaluations as $e){
            $mue = $this->calculMUE($e['mds'], $e['nef']);
            if($mue >= 10){ // validation
                $totalCr += $e['credits'];
            }
        }
        return $totalCr;
    }

    // Calcul de la moyenne générale (MG)
    public function calculMG($evaluations) {
        $somme = 0;
        $totalCr = 0;
        foreach($evaluations as $e){
            $mue = $this->calculMUE($e['mds'], $e['nef']);
            $somme += $mue * $e['credits'];
            $totalCr += $e['credits'];
        }
        return $totalCr>0 ? round($somme/$totalCr, 2) : 0;
    }
}
