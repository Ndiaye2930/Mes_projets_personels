<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - E-GestionScolaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #4b5563, #1f2937);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
  width: 400px;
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
    <h4 class="text-center mb-4">📝 Inscription</h4>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Nom complet</label>
        <input type="text" name="nom" class="form-control" placeholder="Votre nom complet" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Adresse e-mail</label>
        <input type="email" name="email" class="form-control" placeholder="ex: exemple@mail.com" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••" required>
      </div>

      <button type="submit" class="btn btn-dark w-100">Créer un compte</button>
    </form>

    <p class="mt-3 text-center">
      Déjà inscrit ? <a href="/login">Connectez-vous</a>
    </p>
  </div>
</body>
</html>
