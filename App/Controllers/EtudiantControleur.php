<?php
namespace App\Controllers;
use App\Models\Etudiant;
require __DIR__ . '/../../vendor/autoload.php'; // chemin vers autoload.php

use Dompdf\Dompdf;

class EtudiantControleur {

    public function index(){
        require __DIR__.'/../Views/etudiants/liste.php';
    }

  public function listeAjax(){
    $page = $_GET['page'] ?? 1;
    $limit = 5;
    $start = ($page-1)*$limit;
    $search = $_GET['search'] ?? '';

    $model = new Etudiant();
    $etudiants = $model->listePaginee($start,$limit,$search);
    $total = $model->count($search);

    header('Content-Type: application/json');
    echo json_encode([
        'etudiants' => $etudiants,
        'pages' => ceil($total/$limit),
        'current' => (int)$page
    ]);
    exit; // très important pour éviter tout texte après
}



    public function ajouter(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $model = new Etudiant();
            if(isset($_FILES['photo']) && $_FILES['photo']['tmp_name']){
                $file = 'uploads/'.time().'_'.basename($_FILES['photo']['name']);
                move_uploaded_file($_FILES['photo']['tmp_name'],$file);
                $_POST['photo']=$file;
            }
            header('Content-Type: application/json');
            echo json_encode(['success'=>$model->ajouter($_POST)]);
        }
    }

    public function getEtudiant(){
        $id = $_GET['id'];
        $model = new Etudiant();
        header('Content-Type: application/json');
        echo json_encode($model->getById($id));
    }

    public function supprimer(){
        $id = $_POST['id'];
        $model = new Etudiant();
        header('Content-Type: application/json');
        echo json_encode(['success'=>$model->supprimer($id)]);
    }

    public function modifier(){
        $id = $_POST['id'];
        $model = new Etudiant();
        if(isset($_FILES['photo']) && $_FILES['photo']['tmp_name']){
            $file = 'uploads/'.time().'_'.basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'],$file);
            $_POST['photo']=$file;
        }
        header('Content-Type: application/json');
        echo json_encode(['success'=>$model->modifier($id,$_POST)]);
 
    }

public function exporterPDF() {
    $model = new Etudiant();
    $etudiants = $model->liste(); // Méthode qui récupère tous les étudiants

    // Générer le HTML pour le PDF
    $html = '<h2>Liste des Étudiants</h2>';
    $html .= '<table border="1" cellspacing="0" cellpadding="5">';
    $html .= '<tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prénoms</th>
        <th>Date de naissance</th>
        <th>Lieu de naissance</th>
        <th>Série Bac</th>
        <th>Année Bac</th>
        <th>Niveau post-bac</th>
        <th>Dernière école</th>
        <th>Adresse</th>
        <th>Téléphone</th>
        <th>WhatsApp</th>
        <th>Email</th>
    </tr>';

    foreach($etudiants as $e){
        $html .= '<tr>
            <td>'.$e['matricule'].'</td>
            <td>'.$e['nom'].'</td>
            <td>'.$e['prenoms'].'</td>
            <td>'.$e['date_naissance'].'</td>
            <td>'.$e['lieu_naissance'].'</td>
            <td>'.$e['serie_bac'].'</td>
            <td>'.$e['annee_bac'].'</td>
            <td>'.$e['niveau_postbac'].'</td>
            <td>'.$e['derniere_ecole'].'</td>
            <td>'.$e['adresse'].'</td>
            <td>'.$e['telephone'].'</td>
            <td>'.$e['whatsapp'].'</td>
            <td>'.$e['email'].'</td>
        </tr>';
    }

    $html .= '</table>';

    // Instancier Dompdf
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    // Envoyer le PDF au navigateur
    $dompdf->stream('liste_etudiants.pdf', ["Attachment" => true]);
}

public function exporterCSV() {
    $model = new \App\Models\Etudiant();
    $etudiants = $model->liste(); // Récupère tous les étudiants

    // Nom du fichier
    $filename = "liste_etudiants_" . date('Ymd_His') . ".csv";

    // En-têtes HTTP pour le téléchargement
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$filename.'"');

    // Crée un flux pour écrire directement dans le CSV
    $output = fopen('php://output', 'w');

    // Ajouter la ligne d'en-tête
    fputcsv($output, [
        'Matricule',
        'Nom',
        'Prénoms',
        'Date de naissance',
        'Lieu de naissance',
        'Série Bac',
        'Année Bac',
        'Niveau post-bac',
        'Dernière école',
        'Adresse',
        'Téléphone',
        'WhatsApp',
        'Email'
    ]);

    // Ajouter les données des étudiants
    foreach ($etudiants as $e) {
        fputcsv($output, [
            $e['matricule'],
            $e['nom'],
            $e['prenoms'],
            $e['date_naissance'],
            $e['lieu_naissance'],
            $e['serie_bac'],
            $e['annee_bac'],
            $e['niveau_postbac'],
            $e['derniere_ecole'],
            $e['adresse'],
            $e['telephone'],
            $e['whatsapp'],
            $e['email']
        ]);
    }

    fclose($output);
    exit; // Terminer le script après le téléchargement
}

}
