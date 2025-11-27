<?php
namespace App\Controllers;
use App\Models\ParentModel;
use App\Models\Etudiant;

class ParentControleur {

    // Page principale
    public function index() {
        require __DIR__.'/../Views/parents/liste.php';
    }

    // Liste des parents pour AJAX
    public function listeAjax() {
        $etudiant_id = $_GET['etudiant_id'] ?? null;
        if(!$etudiant_id) { echo json_encode([]); return; }

        $modele = new ParentModel();
        echo json_encode($modele->liste($etudiant_id));
    }

    // Ajouter un parent
    // Ajouter parent
    public function ajouter() {
        $etudiant_id = $_POST['etudiant_id'];
        $modele = new ParentModel();
        $parentsExistants = $modele->liste($etudiant_id);

        if(count($parentsExistants) >= 2) {
            // Limite atteinte
            echo json_encode(['success'=>false, 'message'=>'Un étudiant ne peut avoir que 2 parents maximum.']);
            return;
        }

        $data = [
            'etudiant_id' => $etudiant_id,
            'nom' => $_POST['nom'],
            'telephone' => $_POST['telephone'],
            'whatsapp' => $_POST['whatsapp'],
            'email' => $_POST['email']
        ];

        $modele->ajouter($data);
        echo json_encode(['success'=>true]);
    }


    // Supprimer
    public function supprimer() {
        $id = $_POST['id'];
        $modele = new ParentModel();
        $success = $modele->supprimer($id);
        echo json_encode(['success' => $success]);
    }

    // Modifier
    public function modifier() {
        $data = [
            'id' => $_POST['id'],
            'nom' => $_POST['nom'],
            'telephone' => $_POST['telephone'],
            'whatsapp' => $_POST['whatsapp'],
            'email' => $_POST['email']
        ];
        $modele = new ParentModel();
        $success = $modele->modifier($data);
        echo json_encode(['success' => $success]);
    }
}
