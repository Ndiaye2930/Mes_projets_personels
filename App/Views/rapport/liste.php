<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Module Rapport - Linking Worlds</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root{
    --primary:#0d2b45;
    --accent:#f59e0b;
    --muted:#f3f4f6;
    --text:#0f172a;
}

 /* SIDEBAR */
  .sidebar {
    width:300px;
    min-width:300px;
    background:var(--primary);
    color:#fff;
    border-radius:16px;
    padding:1.5rem;
    box-shadow: 0 8px 30px rgba(12,34,52,0.12);
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    transition: width .25s ease;
  }
  .sidebar.collapsed { width:88px; min-width:88px; padding:1rem; }
  .brand {
    display:flex;
    gap:1rem;
    align-items:center;
    margin-bottom:0.5rem;
  }
  .avatar {
    width:72px;height:72px;border-radius:50%;background:linear-gradient(180deg,#12324a,#0d2333);display:flex;align-items:center;justify-content:center;box-shadow: 0 6px 18px rgba(7,22,34,0.35);
  }
  .avatar i{font-size:28px;color:#fff}
  .user-info {line-height:1;}
  .user-info h5{margin:0;font-weight:600;color:#fff}
  .user-info small{opacity:.85;color:rgba(255,255,255,0.9)}

  .nav-side {
    margin-top:1.25rem;
    display:flex;
    flex-direction:column;
    gap:.25rem;
  }
  .nav-side a{
    display:flex;
    align-items:center;
    gap:.9rem;
    padding:.7rem .85rem;
    border-radius:10px;
    color:rgba(255,255,255,0.95);
    text-decoration:none;
    font-weight:500;
  }
  .nav-side a:hover{ background: rgba(255,255,255,0.04); color:#fff; }
  .nav-side .icon{ width:34px;text-align:center;font-size:18px; opacity:.95; }

  /* MAIN CONTENT */
  .main {
    flex:1;
    display:flex;
    flex-direction:column;
    gap:1.25rem;
    min-height:calc(100vh - 3.5rem);
  }

  .topbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:1rem;
  }
  .topbar .title { font-size:1.45rem; font-weight:600; color:var(--text); }
  .topbar .controls { display:flex; gap:.6rem; align-items:center; }

body {
    background: var(--muted);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
}

h2 {
    color: var(--primary);
    margin-bottom: 20px;
    font-weight: 600;
    text-align: center;
}

.table {
    background: #fff;
    border-radius: 0.5rem;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table thead {
    background: var(--primary);
    color: #fff;
}

.table tbody tr:hover {
    background: #e6eef6;
}

.badge-mue {
    padding: 0.5em 0.7em;
    border-radius: 0.5rem;
    font-weight: 600;
    color: #fff;
}

.btn-export {
    font-size: 0.9rem;
}
</style>
</head>
<body>
  <?php include __DIR__ . '/../Admin/sidebar.php'; ?>

<div class="main">

  <h2 class="mb-4">📄 Module Rapport</h2>

  <!-- Filtres -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <select class="form-select" id="selectEtudiant">
        <option value="">Tous les étudiants</option>
      </select>
    </div>
    <div class="col-md-4">
      <select class="form-select" id="selectUE">
        <option value="">Toutes les UE</option>
      </select>
    </div>
    <div class="col-md-4">
      <button class="btn btn-primary w-100" id="btnGenererRapport">
        <i class="bi bi-file-earmark-text"></i> Générer Rapport
      </button>
    </div>
  </div>

  <!-- Table des rapports -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center" id="tableRapports">
      <thead>
<tr>
<th>Étudiant</th>
<th>UE</th>
<th>EC</th>
<th>MDS</th>
<th>NEF</th>
<th>MUE</th>
<th>Actions</th>
</tr>
</thead>
      <tbody>
        <tr><td colspan="7">Sélectionnez un filtre pour générer le rapport</td></tr>
      </tbody>
    </table>
  </div>

</div>

<script>
$(function(){

  // Charger listes Étudiants et UE
  function chargerFiltres(){
    $.get("index.php?controleur=Rapport&action=listeEtudiants", function(data){
      JSON.parse(data).forEach(e=>{
        $("#selectEtudiant").append(`<option value="${e.id}">${e.nom} ${e.prenoms}</option>`);
      });
    });
    $.get("index.php?controleur=Rapport&action=listeUE", function(data){
      JSON.parse(data).forEach(u=>{
        $("#selectUE").append(`<option value="${u.id}">${u.nom}</option>`);
      });
    });
  }

  // Générer rapport
  $("#btnGenererRapport").click(function(){
    let etudiant = $("#selectEtudiant").val();
    let ue = $("#selectUE").val();
    $.get("index.php?controleur=Rapport&action=generer", {etudiant, ue}, function(data){
      let rapports = JSON.parse(data);
      let contenu = '';
      if(rapports.length === 0){
        contenu = '<tr><td colspan="7">Aucune donnée trouvée</td></tr>';
      } else {
        rapports.forEach(r=>{
          let mue = ((r.mds+2*r.nef)/3).toFixed(2);
          let badgeColor = mue>=10?'bg-success':'bg-danger';
          contenu += `<tr>
            <td>${r.nom} ${r.prenoms}</td>
            <td>${r.ue_nom}</td>
            <td>${r.ec_nom}</td>
            <td>${r.mds}</td>
            <td>${r.nef}</td>
            <td><span class="badge badge-mue ${badgeColor}">${mue}</span></td>
            <td><button class="btn btn-sm btn-success btn-export" data-id="${r.id}"><i class="bi bi-download"></i> PDF</button></td>
          </tr>`;
        });
      }
      $("#tableRapports tbody").html(contenu);
    });
  });

  // Export PDF
  $(document).on("click",".btn-export", function(){
    let id = $(this).data("id");
    window.open(`index.php?controleur=Rapport&action=exportPDF&id=${id}`, "_blank");
  });

  chargerFiltres();
});
</script>

</body>
</html>
