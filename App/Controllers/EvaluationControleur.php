<?php
namespace App\Controllers;

use App\Models\Evaluation;
use App\Models\UE;
use App\Models\EC;

class EvaluationControleur {

    public function index() {
        require __DIR__.'/../Views/evaluations/liste.php';
    }

    // Liste AJAX filtrée par étudiant
    public function listeAjax() {
        $etudiant_id = $_GET['etudiant_id'] ?? 0;
        $modele = new Evaluation();
        echo json_encode($modele->liste($etudiant_id));
    }

    // Récupérer EC par UE pour select dynamique
    public function ecParUE() {
        $ue_id = $_GET['ue_id'] ?? 0;
        $modele = new EC();
        echo json_encode($modele->listeParUE($ue_id));
    }

   public function ajouter() {
    $data = [
        'etudiant_id'=>$_POST['etudiant_id'],
        'ec_id'=>$_POST['ec_id'],
        'mds'=>$_POST['mds'],
        'nef'=>$_POST['nef'],
        'presence'=>$_POST['presence'] ?? 'Présent',
        'commentaire'=>$_POST['commentaire'] ?? null
    ];
    $modele = new Evaluation();
    $modele->ajouter($data);
    echo "ok";
}

    public function supprimer() {
        $id = $_POST['id'];
        $modele = new Evaluation();
        $modele->supprimer($id);
        echo "ok";
    }
// Liste des étudiants pour dropdown
public function etudiants() {
    $modele = new \App\Models\Etudiant();
    echo json_encode($modele->liste());
}
public function ues() {
    $modele = new UE();
    echo json_encode($modele->listeProgrammes());
}

    public function modifier() {
    $data = [
        'id'=>$_POST['id'],
        'ec_id'=>$_POST['ec_id'],
        'mds'=>$_POST['mds'],
        'nef'=>$_POST['nef'],
        'presence'=>$_POST['presence'] ?? 'Présent',
        'commentaire'=>$_POST['commentaire'] ?? null
    ];
    $modele = new Evaluation();
    $modele->modifier($data);
    echo "ok";
}


   public function calculSemestre() {
    $etudiant_id = $_GET['etudiant_id'] ?? 0;

    if (!$etudiant_id) {
        echo json_encode(['error' => 'ID étudiant manquant']);
        return;
    }

    $db = \App\Core\BaseDeDonnees::getInstance();

    // 🔹 Récupérer toutes les UE avec ce même étudiant
    $stmt = $db->prepare("
        SELECT ue.id AS ue_id, ue.nom AS ue_nom, ue.semestre, 
               programmes.domaine, programmes.mention
        FROM ue
        JOIN programmes ON ue.programme_id = programmes.id
        JOIN ec ON ec.ue_id = ue.id
        JOIN evaluations ON evaluations.ec_id = ec.id
        WHERE evaluations.etudiant_id = :etudiant_id
        GROUP BY ue.id
    ");
    $stmt->execute([':etudiant_id' => $etudiant_id]);
    $ues = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    $ncc = 0;
    $mg_numerateur = 0;
    $mg_denominateur = 0;
    $resultats = [];

    foreach($ues as $ue){
        // 🔹 Ajout de evaluations.id AS eval_id
        $stmt_ec = $db->prepare("
            SELECT ec.id, ec.nom, ec.credits, ec.vht, ec.vhp, ec.vhtp,
                   evaluations.id AS eval_id, evaluations.mds, evaluations.nef
            FROM ec
            JOIN evaluations ON evaluations.ec_id = ec.id
            WHERE ec.ue_id = :ue_id AND evaluations.etudiant_id = :etudiant_id
        ");
        $stmt_ec->execute([':ue_id'=>$ue['ue_id'], ':etudiant_id'=>$etudiant_id]);
        $ecs = $stmt_ec->fetchAll(\PDO::FETCH_ASSOC);

        $credits_total = 0;
        $mue_ponderee = 0;

        foreach($ecs as &$ec){
            $credits_total += $ec['credits'];
            $mue = ($ec['mds'] + 2 * $ec['nef']) / 3;
            $ec['mue'] = round($mue, 2);
            $mue_ponderee += $mue * $ec['credits'];
        }

        $mue_finale = $credits_total ? round($mue_ponderee / $credits_total, 2) : 0;

        if($mue_finale >= 10){
            $ncc += $credits_total;
        }

        $mg_numerateur += $mue_finale * $credits_total;
        $mg_denominateur += $credits_total;

        $resultats[] = [
            'ue_id' => $ue['ue_id'],
            'ue_nom' => $ue['ue_nom'],
            'domaine' => $ue['domaine'],
            'mention' => $ue['mention'],
            'mue' => $mue_finale,
            'credits_total' => $credits_total,
            'ecs' => $ecs
        ];
    }

    $mg = $mg_denominateur ? round($mg_numerateur / $mg_denominateur, 2) : 0;

    echo json_encode([
        'ues' => $resultats,
        'NCC' => $ncc,
        'MG' => $mg
    ]);
}



}
