<?php
namespace App\Controllers;
use App\Models\EC;

class ECControleur {

    public function index() {
        require __DIR__.'/../Views/ec/liste.php';
    }

    public function listeAjax() {
        $page = $_GET['page'] ?? 1;
        $modele = new EC();
        echo json_encode($modele->liste($page));
    }

    public function ajouter() {
        $data = [
            'ue_id' => $_POST['ue_id'],
            'nom' => $_POST['nom'],
            'vht' => $_POST['vht'],
            'vhp' => $_POST['vhp'],
            'vhtp' => $_POST['vhtp'],
            'credits' => $_POST['credits']
        ];
        $modele = new EC();
        $modele->ajouter($data);
        echo "ok";
    }

    public function supprimer() {
        $id = $_POST['id'];
        $modele = new EC();
        $modele->supprimer($id);
        echo "ok";
    }

    public function modifier() {
        $data = [
            'id' => $_POST['id'],
            'ue_id' => $_POST['ue_id'],
            'nom' => $_POST['nom'],
            'vht' => $_POST['vht'],
            'vhp' => $_POST['vhp'],
            'vhtp' => $_POST['vhtp'],
            'credits' => $_POST['credits']
        ];
        $modele = new EC();
        $modele->modifier($data);
        echo "ok";
    }
}
