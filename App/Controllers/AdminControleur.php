<?php
namespace App\Controllers;
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /login');
    exit;
}

class AdminControleur {

    public function index() {
        // Affiche le dashboard
        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    // Action pour stats résumé (cards)
    public function stats() {
        $db = \App\Core\BaseDeDonnees::getInstance();

        // Total étudiants
        $etudiants = $db->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

        // Total UE
        $ues = $db->query("SELECT COUNT(*) FROM ue")->fetchColumn();

        // Total EC
        $ecs = $db->query("SELECT COUNT(*) FROM ec")->fetchColumn();

        // Total évaluations
        $evaluations = $db->query("SELECT COUNT(*) FROM evaluations")->fetchColumn();

        // Moyenne générale globale
        $stmt = $db->query("SELECT mds, nef, ec_id FROM evaluations");
        $somme = 0;
        $total = 0;
        while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
            $mue = ($row['mds'] + 2*$row['nef'])/3;
            // On récupère les crédits de l’EC
            $cr = $db->prepare("SELECT credits FROM ec WHERE id = :id");
            $cr->execute([':id'=>$row['ec_id']]);
            $credits = $cr->fetchColumn() ?? 0;
            $somme += $mue * $credits;
            $total += $credits;
        }
        $mg_global = $total ? round($somme/$total,2) : 0;

        echo json_encode([
            'etudiants'=>$etudiants,
            'ues'=>$ues,
            'ecs'=>$ecs,
            'evaluations'=>$evaluations,
            'mg_global'=>$mg_global
        ]);
    }
public function graphUE() {
    $db = \App\Core\BaseDeDonnees::getInstance();

    $stmt = $db->query("
        SELECT ue.nom AS ue, AVG((e.mds + 2*e.nef)/3) AS mue_moy
        FROM evaluations e
        JOIN ec ON e.ec_id = ec.id
        JOIN ue ON ec.ue_id = ue.id
        GROUP BY ue.id
    ");
    $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    echo json_encode($data);
}
public function graphMG() {
    $db = \App\Core\BaseDeDonnees::getInstance();

    // Récupérer tous les étudiants
    $stmt = $db->query("SELECT id, nom, prenoms FROM etudiants");
    $etudiants = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    $data = [];

    foreach($etudiants as $etudiant){
        // Calculer MG pour chaque étudiant
        $stmtEval = $db->prepare("
            SELECT e.mds, e.nef, ec.credits
            FROM evaluations e
            JOIN ec ON e.ec_id = ec.id
            WHERE e.etudiant_id = :id
        ");
        $stmtEval->execute([':id'=>$etudiant['id']]);
        $evaluations = $stmtEval->fetchAll(\PDO::FETCH_ASSOC);

        $somme = 0;
        $totalCr = 0;
        foreach($evaluations as $e){
            $mue = ($e['mds'] + 2*$e['nef'])/3;
            $somme += $mue * $e['credits'];
            $totalCr += $e['credits'];
        }
        $mg = $totalCr ? round($somme/$totalCr,2) : 0;

        $data[] = [
            'nom' => $etudiant['nom'] . ' ' . $etudiant['prenoms'],
            'mg' => $mg
        ];
    }

    echo json_encode($data);
}

    // Dernières évaluations ajoutées
    public function dernieres() {
        $db = \App\Core\BaseDeDonnees::getInstance();
        $stmt = $db->query("
            SELECT e.id, e.mds, e.nef,
                   et.nom, et.prenoms,
                   ec.nom AS ec_nom, ue.nom AS ue_nom
            FROM evaluations e
            JOIN etudiants et ON e.etudiant_id = et.id
            JOIN ec ON e.ec_id = ec.id
            JOIN ue ON ec.ue_id = ue.id
            ORDER BY e.id DESC
            LIMIT 10
        ");
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        echo json_encode($result);
    }
}
