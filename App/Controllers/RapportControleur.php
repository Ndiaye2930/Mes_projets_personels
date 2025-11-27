<?php
namespace App\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
class RapportControleur {

    public function index() {
    // Affiche la page principale du module Rapport
    require __DIR__ . '/../Views/Rapport/liste.php';
}

    // 📘 Liste des étudiants
    public function listeEtudiants() {
        $db = \App\Core\BaseDeDonnees::getInstance();
        $stmt = $db->query("SELECT id, nom, prenoms FROM etudiants ORDER BY nom ASC");
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    // 📘 Liste des UEs
    public function listeUE() {
        $db = \App\Core\BaseDeDonnees::getInstance();
        $stmt = $db->query("SELECT id, nom FROM ue ORDER BY nom ASC");
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    // 📊 Générer les rapports selon les filtres
    public function generer() {
        $db = \App\Core\BaseDeDonnees::getInstance();

        $etudiant = $_GET['etudiant'] ?? null;
        $ue = $_GET['ue'] ?? null;

        $sql = "
            SELECT e.id, e.mds, e.nef, 
                   et.nom, et.prenoms, 
                   ec.nom AS ec_nom, 
                   ue.nom AS ue_nom
            FROM evaluations e
            JOIN etudiants et ON e.etudiant_id = et.id
            JOIN ec ON e.ec_id = ec.id
            JOIN ue ON ec.ue_id = ue.id
            WHERE 1=1
        ";

        $params = [];

        if ($etudiant) {
            $sql .= " AND et.id = :etudiant";
            $params[':etudiant'] = $etudiant;
        }

        if ($ue) {
            $sql .= " AND ue.id = :ue";
            $params[':ue'] = $ue;
        }

        $sql .= " ORDER BY et.nom, ue.nom";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    // 📄 Exporter un rapport individuel en PDF avec Dompdf
    public function exportPDF() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo "Aucun identifiant fourni.";
            return;
        }

        $db = \App\Core\BaseDeDonnees::getInstance();

        $stmt = $db->prepare("
            SELECT e.id, e.mds, e.nef, 
                   et.nom, et.prenoms, 
                   ec.nom AS ec_nom, 
                   ue.nom AS ue_nom
            FROM evaluations e
            JOIN etudiants et ON e.etudiant_id = et.id
            JOIN ec ON e.ec_id = ec.id
            JOIN ue ON ec.ue_id = ue.id
            WHERE e.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $rapport = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($rapport) {
            $mue = ($rapport['mds'] + 2 * $rapport['nef']) / 3;

            // 🧾 Préparer le contenu HTML du rapport
            $html = "
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
                h2 { text-align: center; color: #333; }
                .box { border: 1px solid #ccc; padding: 15px; border-radius: 8px; }
                p strong { color: #222; }
                .footer { text-align: right; margin-top: 40px; font-size: 12px; color: #555; }
            </style>
            <h2>Rapport d'Évaluation</h2>
            <div class='box'>
                <p><strong>Nom de l'étudiant :</strong> {$rapport['nom']} {$rapport['prenoms']}</p>
                <p><strong>Unité d'Enseignement :</strong> {$rapport['ue_nom']}</p>
                <p><strong>Élément Constitutif :</strong> {$rapport['ec_nom']}</p>
                <p><strong>MDS :</strong> {$rapport['mds']}</p>
                <p><strong>NEF :</strong> {$rapport['nef']}</p>
                <p><strong>MUE :</strong> " . number_format($mue, 2) . "</p>
            </div>
            <p class='footer'>Fait le " . date('d/m/Y') . "</p>
            ";

            // ⚙️ Configuration Dompdf
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // 📤 Envoi au navigateur
            $nomFichier = "Rapport_{$rapport['nom']}.pdf";
            $dompdf->stream($nomFichier, ["Attachment" => false]);
        } else {
            echo "Rapport introuvable.";
        }
    }
}
