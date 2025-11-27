<?php
namespace App\Models;
use App\Core\BaseDeDonnees;

class Etudiant {
    private $db;

    public function __construct(){
        $this->db = BaseDeDonnees::getInstance();
    }

    private function genererMatricule(){
        $annee = date('Y');
        $stmt = $this->db->query("SELECT COUNT(*) as nb FROM etudiants WHERE YEAR(date_creation)=$annee");
        $count = $stmt->fetch()['nb'] + 1;
        return sprintf("ETU%s-%04d",$annee,$count);
    }
public function listePourSelect() {
    $stmt = $this->db->query("SELECT id, nom, prenoms FROM etudiants ORDER BY nom");
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

    public function ajouter($data){
        $matricule = $this->genererMatricule();
        $photo = $data['photo'] ?? null;
        $sql = "INSERT INTO etudiants 
            (matricule, nom, prenoms, date_naissance, lieu_naissance, serie_bac, annee_bac, niveau_postbac, derniere_ecole, adresse, telephone, whatsapp, email, photo)
            VALUES
            (:matricule,:nom,:prenoms,:date_naissance,:lieu_naissance,:serie_bac,:annee_bac,:niveau_postbac,:derniere_ecole,:adresse,:telephone,:whatsapp,:email,:photo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':matricule'=>$matricule,
            ':nom'=>$data['nom'],
            ':prenoms'=>$data['prenoms'],
            ':date_naissance'=>$data['date_naissance'] ?? null,
            ':lieu_naissance'=>$data['lieu_naissance'] ?? null,
            ':serie_bac'=>$data['serie_bac'] ?? null,
            ':annee_bac'=>$data['annee_bac'] ?? null,
            ':niveau_postbac'=>$data['niveau_postbac'] ?? null,
            ':derniere_ecole'=>$data['derniere_ecole'] ?? null,
            ':adresse'=>$data['adresse'] ?? null,
            ':telephone'=>$data['telephone'] ?? null,
            ':whatsapp'=>$data['whatsapp'] ?? null,
            ':email'=>$data['email'] ?? null,
            ':photo'=>$photo
        ]);
    }

    public function liste(){
        $stmt = $this->db->query("SELECT * FROM etudiants ORDER BY id DESC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

   public function listePaginee($start, $limit, $search=''){
    $sql = "SELECT * FROM etudiants";
    if($search){
        $sql .= " WHERE nom LIKE :s OR prenoms LIKE :s OR matricule LIKE :s";
    }
    $sql .= " ORDER BY id DESC LIMIT :start, :limit";
    $stmt = $this->db->prepare($sql);
    if($search) $stmt->bindValue(':s', "%$search%");
    $stmt->bindValue(':start', (int)$start, \PDO::PARAM_INT);
    $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

public function count($search=''){
    $sql = "SELECT COUNT(*) FROM etudiants";
    if($search){
        $sql .= " WHERE nom LIKE :s OR prenoms LIKE :s OR matricule LIKE :s";
    }
    $stmt = $this->db->prepare($sql);
    if($search) $stmt->bindValue(':s', "%$search%");
    $stmt->execute();
    return $stmt->fetchColumn();
}


    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM etudiants WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function supprimer($id){
        $stmt = $this->db->prepare("DELETE FROM etudiants WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }

    public function modifier($id,$data){
        $photo = $data['photo'] ?? null;
        $sql = "UPDATE etudiants SET nom=:nom, prenoms=:prenoms, date_naissance=:date_naissance, lieu_naissance=:lieu_naissance,
                serie_bac=:serie_bac, annee_bac=:annee_bac, niveau_postbac=:niveau_postbac, derniere_ecole=:derniere_ecole,
                adresse=:adresse, telephone=:telephone, whatsapp=:whatsapp, email=:email".($photo?", photo=:photo":"")." WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        $params = [
            ':id'=>$id,
            ':nom'=>$data['nom'],
            ':prenoms'=>$data['prenoms'],
            ':date_naissance'=>$data['date_naissance'] ?? null,
            ':lieu_naissance'=>$data['lieu_naissance'] ?? null,
            ':serie_bac'=>$data['serie_bac'] ?? null,
            ':annee_bac'=>$data['annee_bac'] ?? null,
            ':niveau_postbac'=>$data['niveau_postbac'] ?? null,
            ':derniere_ecole'=>$data['derniere_ecole'] ?? null,
            ':adresse'=>$data['adresse'] ?? null,
            ':telephone'=>$data['telephone'] ?? null,
            ':whatsapp'=>$data['whatsapp'] ?? null,
            ':email'=>$data['email'] ?? null
        ];
        if($photo) $params[':photo']=$photo;
        return $stmt->execute($params);
    }
}
