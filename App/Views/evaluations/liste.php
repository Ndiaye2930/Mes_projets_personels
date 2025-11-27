<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Évaluations</title>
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

h2 {
    color: var(--primary);
    font-weight:600;
    margin-bottom:20px;
}

.table thead {
    background: var(--primary);
    color:#fff;
}

.table tbody tr:hover {
    background:#e6eef6;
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

.modal-header { background-color: var(--primary); color:#fff; }
input.form-control, select.form-select { border-radius:8px; border:1px solid #cbd5e1; }
</style>
</head>
<body>
  <?php include __DIR__ . '/../Admin/sidebar.php'; ?>


<div class="main">
<h2 class="text-center">📊 Gestion des Évaluations et Moyennes</h2>

<div class="row mb-4">
    <div class="col-md-6">
        <select id="etudiant_id" class="form-select">
            <option value="">-- Sélectionner un étudiant --</option>
        </select>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEvaluation">
            <i class="fa-solid fa-plus"></i> Nouvelle Évaluation
        </button>
    </div>
</div>

<div id="resultatsSemestre" class="mb-4"></div>

<div class="table-responsive">
<table class="table table-bordered table-hover text-center align-middle bg-white">
<thead>
<tr>
<th>UE</th>
<th>EC</th>
<th>VHT</th>
<th>VHP</th>
<th>TPE</th>
<th>Crédits</th>
<th>MDS</th>
<th>NEF</th>
<th>MUE</th>
<th>%</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="tableEvaluations">
<tr><td colspan="11">Sélectionnez un étudiant pour voir les évaluations</td></tr>
</tbody>
</table>
</div>
</div>

<!-- Modal CRUD -->
<div class="modal fade" id="modalEvaluation" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content shadow-lg rounded-4">
<div class="modal-header">
<h5 class="modal-title">Évaluation</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form id="formEvaluation" class="p-3">
<input type="hidden" id="id" name="id">
<input type="hidden" id="etudiant_id_modal" name="etudiant_id">

<div class="mb-2">
<label for="ue_id_modal" class="form-label">UE</label>
<select id="ue_id_modal" class="form-select" required></select>
</div>

<div class="mb-2">
<label for="ec_id" class="form-label">EC</label>
<select id="ec_id" name="ec_id" class="form-select" required></select>
</div>

<div class="mb-2">
<label for="mds" class="form-label">MDS</label>
<input type="number" id="mds" name="mds" class="form-control" step="0.01" required>
</div>

<div class="mb-2">
<label for="nef" class="form-label">NEF</label>
<input type="number" id="nef" name="nef" class="form-control" step="0.01" required>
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

    // Charger les étudiants
    $.get("index.php?controleur=Evaluation&action=etudiants", function(data){
        let etudiants = JSON.parse(data);
        let options = '<option value="">-- Sélectionner un étudiant --</option>';
        etudiants.forEach(e => { options += `<option value="${e.id}">${e.nom} ${e.prenoms}</option>`; });
        $("#etudiant_id").html(options);
    });

    // Charger les UEs
    $.get("index.php?controleur=UE&action=listeAjax", function(data){
        let res = JSON.parse(data);
        let options = '<option value="">-- Choisir une UE --</option>';
        res.ues.forEach(u => { options += `<option value="${u.id}">${u.nom} (${u.semestre})</option>`; });
        $("#ue_id_modal").html(options);
    });

    // Quand UE change → charger EC
    $("#ue_id_modal").on("change", function(){
        let ue_id = $(this).val();
        if(!ue_id) return;
        $.get("index.php?controleur=Evaluation&action=ecParUE&ue_id=" + ue_id, function(data){
            let ecs = JSON.parse(data);
            let options = '<option value="">-- Choisir un EC --</option>';
            ecs.forEach(ec => { options += `<option value="${ec.id}">${ec.nom}</option>`; });
            $("#ec_id").html(options);
        });
    });

    // Charger évaluations + calculs
    function chargerEvaluations(etudiant_id){
        if(!etudiant_id) return;
        $.get("index.php?controleur=Evaluation&action=calculSemestre&etudiant_id=" + etudiant_id, function(data){
            let res = JSON.parse(data);
            let contenu = '';
            res.ues.forEach(ue => {
                ue.ecs.forEach(ec => {
                    let pourcentage = ((ec.mue / 20) * 100).toFixed(1);
                    contenu += `<tr data-id="${ec.eval_id}" data-ec-id="${ec.id}" data-ue-id="${ue.ue_id}">
<td>${ue.ue_nom}</td>
<td>${ec.nom}</td>
<td>${ec.vht || '-'}</td>
<td>${ec.vhp || '-'}</td>
<td>${ec.vhtp || '-'}</td>
<td>${ec.credits}</td>
<td>${ec.mds}</td>
<td>${ec.nef}</td>
<td>${ec.mue}</td>
<td><span class="badge bg-info">${pourcentage}%</span></td>
<td>
<button class="btn-icon edit btn-edit" title="Modifier"><i class="fa-solid fa-pen-to-square"></i></button>
<button class="btn-icon delete btn-delete" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
</td>
</tr>`;
                });
            });
            $("#tableEvaluations").html(contenu);

            let pourcentageGlobal = ((res.MG / 20) * 100).toFixed(1);
            $("#resultatsSemestre").html(`
<div class="alert alert-info text-center">
<strong>Crédits capitalisés (NCC):</strong> ${res.NCC} &nbsp;|&nbsp;
<strong>Moyenne Générale (MG):</strong> ${res.MG} / 20 &nbsp;|&nbsp;
<strong>Pourcentage Global:</strong> ${pourcentageGlobal} %
</div>
`);
        });
    }

    // Sélection d'un étudiant
    $("#etudiant_id").on("change", function(){
        let etudiant_id = $(this).val();
        chargerEvaluations(etudiant_id);
        $("#etudiant_id_modal").val(etudiant_id);
    });

    // Ajouter / modifier
    $("#formEvaluation").on("submit", function(e){
        e.preventDefault();
        $("#etudiant_id_modal").val($("#etudiant_id").val());

        let id = $("#id").val();
        let url = id 
            ? "index.php?controleur=Evaluation&action=modifier"
            : "index.php?controleur=Evaluation&action=ajouter";

        $.post(url, $(this).serialize(), function(){
            $("#modalEvaluation").modal("hide");
            $("#formEvaluation")[0].reset();
            $("#id").val("");
            let etudiant_id = $("#etudiant_id").val();
            chargerEvaluations(etudiant_id);
        });
    });

    // Modifier
    $(document).on("click", ".btn-edit", function(){
        let tr = $(this).closest("tr");
        let eval_id = tr.data("id");
        let ec_id = tr.data("ec-id");
        let ue_id = tr.data("ue-id");

        $("#id").val(eval_id);
        $("#ue_id_modal").val(ue_id).trigger("change");

        setTimeout(() => { $("#ec_id").val(ec_id); }, 200);

        $("#mds").val(tr.find("td:eq(6)").text());
        $("#nef").val(tr.find("td:eq(7)").text());

        $("#modalEvaluation").modal("show");
    });

    // Supprimer
    $(document).on("click", ".btn-delete", function(){
        if(!confirm("Supprimer cette évaluation ?")) return;
        let id = $(this).closest("tr").data("id");
        $.post("index.php?controleur=Evaluation&action=supprimer", {id:id}, function(){
            let etudiant_id = $("#etudiant_id").val();
            chargerEvaluations(etudiant_id);
        });
    });

});
</script>

</body>
</html>
