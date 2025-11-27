<?php
namespace App\Controllers;

use App\Models\Utilisateur;

class AuthControleur {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';
            $userModel = new Utilisateur();
            $user = $userModel->trouverParEmail($email);

            if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
                $_SESSION['utilisateur'] = $user;
                header('Location: /admin');
                exit;
            } else {
                $erreur = "Email ou mot de passe incorrect.";
            }
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $email = $_POST['email'];
            $mot_de_passe = $_POST['mot_de_passe'];
            $userModel = new Utilisateur();
            $userModel->creer($nom, $email, $mot_de_passe);
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
