<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - E-GestionScolaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #1f2937, #4b5563);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
  width: 380px;
  padding: 30px;
}
.card h4 {
  font-weight: 700;
  color: #1f2937;
}
.btn-dark {
  background: #1f2937;
  border: none;
  transition: all 0.2s;
}
.btn-dark:hover {
  background: #374151;
}
a {
  text-decoration: none;
  color: #1f2937;
  font-weight: 500;
}
a:hover { color: #111827; }
</style>
</head>

<body>
  <div class="card">
    <h4 class="text-center mb-4">🔐 Connexion</h4>

    <?php if(isset($erreur)): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Adresse e-mail</label>
        <input type="email" name="email" class="form-control" placeholder="ex: admin@egestion.com" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control" placeholder="Votre mot de passe" required>
      </div>

      <button type="submit" class="btn btn-dark w-100">Se connecter</button>
    </form>

    <p class="mt-3 text-center">
      Pas encore de compte ?  <a href="index.php?controleur=register">Créer un compte</a>
    </p>
  </div>
</body>
</html>
