<?php
namespace App\Controllers;
use App\Models\UE;

class UEControleur {

    public function index() {
        require __DIR__.'/../Views/ue/liste.php';
    }

    public function listeAjax() {
        $page = $_GET['page'] ?? 1;
        $modele = new UE();
        echo json_encode($modele->liste($page));
    }

    public function ajouter() {
        $data = [
            'programme_id' => $_POST['programme_id'],
            'nom' => $_POST['nom'],
            'semestre' => $_POST['semestre']
        ];
        $modele = new UE();
        $modele->ajouter($data);
        echo "ok";
    }

    public function supprimer() {
        $id = $_POST['id'];
        $modele = new UE();
        $modele->supprimer($id);
        echo "ok";
    }

    public function modifier() {
        $data = [
            'id' => $_POST['id'],
            'programme_id' => $_POST['programme_id'],
            'nom' => $_POST['nom'],
            'semestre' => $_POST['semestre']
        ];
        $modele = new UE();
        $modele->modifier($data);
        echo "ok";
    }
    // Liste des UEs pour dropdown (non paginée)
public function listePourSelect() {
    $modele = new UE();
    echo json_encode($modele->listeProgrammes()); // Renvoie id et nom
}

}
