<?php
$userEmail = $_SESSION['utilisateur']['email'] ?? 'admin@linkingworlds.sn';
?>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="avatar"><i class="bi bi-person-fill"></i></div>
        <div class="user-info">
            <h5>Admin Linking Worlds</h5>
            <small><?php echo htmlentities($userEmail); ?></small>
        </div>
    </div>

    <nav class="nav-side">
        <a href="index.php?controleur=Admin&action=index" class="d-flex align-items-center">
            <span class="icon"><i class="bi bi-house-fill"></i></span>
            <span class="link-text">Accueil</span>
        </a>
        <a href="index.php?controleur=Etudiant">
            <span class="icon"><i class="bi bi-people-fill"></i></span>
            <span class="link-text">Étudiants</span>
        </a>
        <a href="index.php?controleur=Programme">
            <span class="icon"><i class="bi bi-bookmark-fill"></i></span>
            <span class="link-text">Programmes</span>
        </a>
        <a href="index.php?controleur=UE">
            <span class="icon"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span class="link-text">UE</span>
        </a>
        <a href="index.php?controleur=EC">
            <span class="icon"><i class="bi bi-book-fill"></i></span>
            <span class="link-text">EC</span>
        </a>
        <a href="index.php?controleur=Evaluation">
            <span class="icon"><i class="bi bi-pencil-square"></i></span>
            <span class="link-text">Évaluations</span>
        </a>
        <a href="index.php?controleur=Rapport">
            <span class="icon"><i class="bi bi-file-earmark-text"></i></span>
            <span class="link-text">Rapports</span>
        </a>
        <a href="index.php?controleur=Logout" class="mt-2 text-danger">
            <span class="icon"><i class="bi bi-box-arrow-right"></i></span>
            <span class="link-text">Déconnexion</span>
        </a>
    </nav>
</aside>

<style>
/* Fixe le sidebar */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;       /* pleine hauteur */
    overflow-y: auto;    /* scroll interne si trop long */
    z-index: 1000;
}

/* Pour éviter que le contenu principal passe dessous */
.main {
    margin-left: 300px; /* même largeur que le sidebar */
}
</style>
