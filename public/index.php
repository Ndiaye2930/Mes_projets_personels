<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';

// =============================
// ⚙️ AUTOLOADER
// =============================
spl_autoload_register(function($classe){
    $fichier = __DIR__ . '/../' . str_replace('\\','/',$classe) . '.php';
    if(file_exists($fichier)) require $fichier;
});

// =============================
// 🧭 ROUTAGE SIMPLE
// =============================
$controleur = $_GET['controleur'] ?? null;
$action = $_GET['action'] ?? null;

// =============================
// 🔐 GESTION AUTH (login / register / logout)
// =============================

// Page de connexion
if ($controleur === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['mot_de_passe'] ?? '';

        $db = \App\Core\BaseDeDonnees::getInstance();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['utilisateur'] = $user;
            header('Location: index.php?controleur=Admin&action=index');
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
    require __DIR__ . '/../App/Views/auth/login.php';
    exit;
}

// Page d'inscription
if ($controleur === 'register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['mot_de_passe'] ?? '';

        $db = \App\Core\BaseDeDonnees::getInstance();
        $stmt = $db->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà enregistré.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :pass)");
            $stmt->execute([':nom' => $nom, ':email' => $email, ':pass' => $hash]);
            header('Location: index.php?controleur=login');
            exit;
        }
    }
    require __DIR__ . '/../App/Views/auth/register.php';
    exit;
}

// Déconnexion
if ($controleur === 'logout') {
    session_destroy();
    header('Location: index.php?controleur=login');
    exit;
}

// =============================
// 🚧 PROTECTION DES PAGES
// =============================
if (!isset($_SESSION['utilisateur']) && !in_array($controleur, ['login', 'register'])) {
    header('Location: index.php?controleur=login');
    exit;
}

// =============================
// ⚙️ CONTRÔLEUR MVC CLASSIQUE
// =============================
$controleur = $controleur ?? 'Admin';
$action = $action ?? 'index';

$classeControleur = "App\\Controllers\\{$controleur}Controleur";

if(!class_exists($classeControleur)){
    http_response_code(404);
    echo "Contrôleur introuvable: $classeControleur";
    exit;
}

$instance = new $classeControleur();

if(!method_exists($instance,$action)){
    http_response_code(404);
    echo "Action introuvable: $action";
    exit;
}

$instance->$action();
