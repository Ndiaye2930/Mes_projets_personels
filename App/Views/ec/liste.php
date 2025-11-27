<?php
use App\Models\UE;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Éléments Constitutifs</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root{
    --primary:#0d2b45;
    --accent:#f59e0b;
    --muted:#f5f5f5;
    --card:#ffffff;
    --text:#0f172a;
}

body {
    font-family: 'Poppins', system-ui, sans-serif;
    background: var(--muted);
    color: var(--text);
 }

h2 {
    color: var(--primary);
    font-weight:600;
    margin-bottom:20px;
}

.table thead {
    background: var(--primary);
    color: #fff;
}

.table tbody tr:hover {
    background: #e6eef6;
}

.btn-icon {
    border:none;
    background:none;
    cursor:pointer;
    font-size:1.1rem;
    margin:0 2px;
}

.btn-icon.edit { color: var(--accent); }
.btn-icon.delete { color: #ef4444; }
.btn-icon.edit:hover { color: #d17d0a; }
.btn-icon.delete:hover { color: #c02121; }

input.form-control, select.form-select { border-radius:8px; border:1px solid #cbd5e1; }

.modal-header { background-color: var(--primary); color:#fff; }
.pagination .page-item.active .page-link { background-color: var(--primary); border-color: var(--primary); }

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

</style>
</head>
<body>
<?php include __DIR__ . '/../Admin/sidebar.php'; ?>

<div class="main">
<h2 class="text-center">📘 Gestion des Éléments Constitutifs (EC)</h2>

<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEC" title="Nouvel EC">
        <i class="fa-solid fa-plus"></i> Ajouter EC
    </button>
</div>

<div class="table-responsive">
<table class="table table-bordered table-hover text-center align-middle bg-white shadow-sm">
<thead>
<tr>
<th>UE</th>
<th>Nom EC</th>
<th>VHT</th>
<th>VHP</th>
<th>VHTP</th>
<th>Crédits</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="tableEC">
<tr><td colspan="7">Chargement...</td></tr>
</tbody>
</table>
</div>

<nav>
<ul class="pagination justify-content-center" id="pagination"></ul>
</nav>
</div>

<!-- Modal CRUD -->
<div class="modal fade" id="modalEC" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content shadow-lg rounded-4">
<div class="modal-header">
<h5 class="modal-title">Élément Constitutif</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form id="formEC" class="p-3">
<input type="hidden" id="id" name="id">

<div class="mb-2">
<label for="ue_id" class="form-label">Unité d’Enseignement</label>
<select id="ue_id" name="ue_id" class="form-select" required>
<option value="">-- Sélectionner une UE --</option>
<?php
$modeleUE = new UE();
$ues = $modeleUE->listeToutes(); // Méthode à créer dans UE.php
foreach($ues as $u){
    echo "<option value='{$u['id']}'>{$u['nom']} (Sem {$u['semestre']})</option>";
}
?>
</select>
</div>

<div class="mb-2">
<label for="nom" class="form-label">Nom EC</label>
<input type="text" id="nom" name="nom" class="form-control" required>
</div>

<div class="mb-2">
<label for="vht" class="form-label">Volume Horaire Total (VHT)</label>
<input type="number" id="vht" name="vht" class="form-control" min="1" required>
</div>

<div class="mb-2">
<label for="vhp" class="form-label">Volume Horaire Présentiel (VHP)</label>
<input type="number" id="vhp" name="vhp" class="form-control" min="0" required>
</div>

<div class="mb-2">
<label for="vhtp" class="form-label">Travail Personnel (VHTP)</label>
<input type="number" id="vhtp" name="vhtp" class="form-control" min="0" required>
</div>

<div class="mb-2">
<label for="credits" class="form-label">Crédits</label>
<input type="number" id="credits" name="credits" class="form-control" min="1" required>
</div>

<div class="text-end mt-3">
<button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
</div>
</form>
</div>
</div>
</div>

<script>
$(function(){
    let currentPage = 1;
    const limit = 5;

    function chargerEC(page=1){
        $.get("index.php?controleur=EC&action=listeAjax&page=" + page, function(data){
            let obj = JSON.parse(data);
            let ecs = obj.ecs;
            let total = obj.total;
            let contenu = "";

            if(ecs.length === 0){
                contenu = `<tr><td colspan="7">Aucun EC enregistré</td></tr>`;
            } else {
                ecs.forEach(e => {
                    contenu += `<tr>
<td>${e.ue_nom} (Sem ${e.semestre})</td>
<td>${e.nom}</td>
<td>${e.vht}</td>
<td>${e.vhp}</td>
<td>${e.vhtp}</td>
<td>${e.credits}</td>
<td>
<button class="btn-icon edit btnModifier" data-id="${e.id}" title="Modifier"><i class="fa-solid fa-pen-to-square"></i></button>
<button class="btn-icon delete btnSupprimer" data-id="${e.id}" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
</td>
</tr>`;
                });
            }
            $("#tableEC").html(contenu);

            // Pagination
            let pages = Math.ceil(total / limit);
            let pagination = "";
            for(let i=1; i<=pages; i++){
                pagination += `<li class="page-item ${i==page?'active':''}">
                    <a href="#" class="page-link" data-page="${i}">${i}</a>
                </li>`;
            }
            $("#pagination").html(pagination);
        });
    }

    chargerEC(currentPage);

    $(document).on("click",".page-link", function(e){
        e.preventDefault();
        currentPage = $(this).data("page");
        chargerEC(currentPage);
    });

    $("#formEC").on("submit", function(e){
        e.preventDefault();
        let id = $("#id").val();
        let url = id
            ? "index.php?controleur=EC&action=modifier"
            : "index.php?controleur=EC&action=ajouter";

        $.post(url, $(this).serialize(), function(){
            $("#modalEC").modal("hide");
            $("#formEC")[0].reset();
            $("#id").val("");
            chargerEC(currentPage);
        });
    });

    $(document).on("click",".btnSupprimer", function(){
        if(confirm("Voulez-vous vraiment supprimer cet EC ?")){
            $.post("index.php?controleur=EC&action=supprimer",{id: $(this).data("id")}, function(){
                chargerEC(currentPage);
            });
        }
    });

    $(document).on("click",".btnModifier", function(){
        const tr = $(this).closest("tr").find("td");
        $("#id").val($(this).data("id"));
        $("#nom").val(tr.eq(1).text());
        $("#vht").val(tr.eq(2).text());
        $("#vhp").val(tr.eq(3).text());
        $("#vhtp").val(tr.eq(4).text());
        $("#credits").val(tr.eq(5).text());

        let ueText = tr.eq(0).text().split(" (")[0];
        $("#ue_id option").filter(function(){ return $(this).text().startsWith(ueText); }).prop('selected',true);

        $("#modalEC").modal("show");
    });
});
</script>

</body>
</html>
