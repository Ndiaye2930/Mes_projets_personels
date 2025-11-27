<?php
namespace App\Controllers;
use App\Models\Programme;

class ProgrammeControleur {

      public function index(){
        require __DIR__.'/../Views/programmes/liste.php';
    }

   public function listeAjax() {
    $page = $_GET['page'] ?? 1;
    $limit = 5; // nombre d’éléments par page
    $modele = new Programme();
    $data = $modele->listePage($page, $limit);
    echo json_encode($data);
}


    public function ajouter() {
        $data = [
            'domaine'=>$_POST['domaine'],
            'mention'=>$_POST['mention'],
            'specialite'=>$_POST['specialite'],
            'grade'=>$_POST['grade'],
            'niveau'=>$_POST['niveau']
        ];
        $modele = new Programme();
        $modele->ajouter($data);
        echo "ok";
    }

    public function supprimer() {
        $id = $_POST['id'];
        $modele = new Programme();
        $modele->supprimer($id);
        echo "ok";
    }

    public function modifier() {
        $data = [
            'id'=>$_POST['id'],
            'domaine'=>$_POST['domaine'],
            'mention'=>$_POST['mention'],
            'specialite'=>$_POST['specialite'],
            'grade'=>$_POST['grade'],
            'niveau'=>$_POST['niveau']
        ];
        $modele = new Programme();
        $modele->modifier($data);
        echo "ok";
    }
     

}
