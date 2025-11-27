<!App/Views/etudiants/liste.php>
 
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Étudiants - Dashboard</title>

<!-- Bootstrap + FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root{
    --primary:#0d2b45;  /* bleu foncé dashboard */
    --accent:#f59e0b;   /* orange accent */
    --muted:#f5f5f5;    /* fond gris clair */
    --card:#ffffff;      /* fond tableau blanc */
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

.table thead {
    background: var(--primary);
    color: #fff;
}

.table tbody tr:hover {
    background: #e6eef6;
}

.student-photo { width:40px; height:40px; border-radius:6px; object-fit:cover; }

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

input.form-control { border-radius:8px; border:1px solid #cbd5e1; }

.pagination .page-item.active .page-link {
    background-color: var(--primary);
    border-color: var(--primary);
}
</style>
</head>
<?php include __DIR__ . '/../Admin/sidebar.php'; ?>

<body>
 
<div class="main">
 
<h2>Gestion des Étudiants</h2>

<!-- Actions -->
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <input type="text" id="recherche" class="form-control w-50" placeholder="Rechercher par nom, prénom ou matricule">
    <div class="d-flex gap-2 flex-wrap">
        <button id="btnCSV" class="btn btn-success" title="Exporter CSV"><i class="fa-solid fa-file-csv"></i></button>
        <a href="index.php?controleur=Etudiant&action=exporterPDF" class="btn btn-danger" title="Exporter PDF"><i class="fa-solid fa-file-pdf"></i></a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajoutModal" title="Ajouter Étudiant"><i class="fa-solid fa-plus"></i></button>
    </div>
</div>

<!-- Table -->
<div class="table-responsive">
<table class="table table-hover table-bordered text-center align-middle">
<thead>
<tr>
<th>Matricule</th>
<th>Nom</th>
<th>Prénoms</th>
<th>Date Naissance</th>
<th>Lieu</th>
<th>Série Bac</th>
<th>Année Bac</th>
<th>Niveau Post-bac</th>
<th>Dernière école</th>
<th>Adresse</th>
<th>Téléphone</th>
<th>WhatsApp</th>
<th>Email</th>
<th>Photo</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="bodyEtudiants"></tbody>
</table>
</div>

<nav><ul class="pagination justify-content-center" id="pagination"></ul></nav>
</div>

<!-- Modal Ajouter -->
<div class="modal fade" id="ajoutModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form id="formAjout" enctype="multipart/form-data">
<div class="modal-header"><h5>Ajouter Étudiant</h5></div>
<div class="modal-body">
<div class="row g-3">
<div class="col-md-6"><label>Nom</label><input type="text" name="nom" class="form-control" required></div>
<div class="col-md-6"><label>Prénoms</label><input type="text" name="prenoms" class="form-control" required></div>
<div class="col-md-6"><label>Date de naissance</label><input type="date" name="date_naissance" class="form-control"></div>
<div class="col-md-6"><label>Lieu de naissance</label><input type="text" name="lieu_naissance" class="form-control"></div>
<div class="col-md-6"><label>Série Bac</label><input type="text" name="serie_bac" class="form-control"></div>
<div class="col-md-6"><label>Année Bac</label><input type="number" name="annee_bac" class="form-control"></div>
<div class="col-md-6"><label>Niveau post-bac</label><input type="text" name="niveau_postbac" class="form-control"></div>
<div class="col-md-6"><label>Dernière école</label><input type="text" name="derniere_ecole" class="form-control"></div>
<div class="col-md-6"><label>Adresse</label><input type="text" name="adresse" class="form-control"></div>
<div class="col-md-6"><label>Téléphone</label><input type="text" name="telephone" class="form-control"></div>
<div class="col-md-6"><label>WhatsApp</label><input type="text" name="whatsapp" class="form-control"></div>
<div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control"></div>
<div class="col-md-6"><label>Photo</label><input type="file" name="photo" class="form-control"></div>
</div>
</div>
<div class="modal-footer">
<button class="btn btn-success">Enregistrer</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
</div>
</form>
</div>
</div>
</div>

<!-- Modal Modifier -->
<div class="modal fade" id="modifierModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form id="formModifier" enctype="multipart/form-data">
<div class="modal-header"><h5>Modifier Étudiant</h5></div>
<div class="modal-body">
<input type="hidden" name="id" id="modId">
<div class="row g-3">
<div class="col-md-6"><label>Nom</label><input type="text" name="nom" id="modNom" class="form-control" required></div>
<div class="col-md-6"><label>Prénoms</label><input type="text" name="prenoms" id="modPrenoms" class="form-control" required></div>
<div class="col-md-6"><label>Date de naissance</label><input type="date" name="date_naissance" id="modDateNaissance" class="form-control"></div>
<div class="col-md-6"><label>Lieu de naissance</label><input type="text" name="lieu_naissance" id="modLieuNaissance" class="form-control"></div>
<div class="col-md-6"><label>Série Bac</label><input type="text" name="serie_bac" id="modSerieBac" class="form-control"></div>
<div class="col-md-6"><label>Année Bac</label><input type="number" name="annee_bac" id="modAnneeBac" class="form-control"></div>
<div class="col-md-6"><label>Niveau post-bac</label><input type="text" name="niveau_postbac" id="modNiveauPostbac" class="form-control"></div>
<div class="col-md-6"><label>Dernière école</label><input type="text" name="derniere_ecole" id="modDerniereEcole" class="form-control"></div>
<div class="col-md-6"><label>Adresse</label><input type="text" name="adresse" id="modAdresse" class="form-control"></div>
<div class="col-md-6"><label>Téléphone</label><input type="text" name="telephone" id="modTelephone" class="form-control"></div>
<div class="col-md-6"><label>WhatsApp</label><input type="text" name="whatsapp" id="modWhatsapp" class="form-control"></div>
<div class="col-md-6"><label>Email</label><input type="email" name="email" id="modEmail" class="form-control"></div>
<div class="col-md-6"><label>Photo</label><input type="file" name="photo" id="modPhoto" class="form-control"></div>
</div>
<div class="modal-footer">
<button class="btn btn-warning">Modifier</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
</div>
</form>
</div>
</div>
</div>

<script>
$(document).ready(function(){

    // Charger étudiants
    function chargerEtudiants(page = 1, search = ''){
        $.get('index.php?controleur=Etudiant&action=listeAjax&page='+page+'&search='+encodeURIComponent(search), function(r){
            let tbody = '';
            if(r.etudiants.length === 0){
                tbody = '<tr><td colspan="15" class="text-center">Aucun étudiant trouvé</td></tr>';
            } else {
                r.etudiants.forEach(e => {
                    tbody += `<tr>
<td>${e.matricule}</td>
<td>${e.nom}</td>
<td>${e.prenoms}</td>
<td>${e.date_naissance || ''}</td>
<td>${e.lieu_naissance || ''}</td>
<td>${e.serie_bac || ''}</td>
<td>${e.annee_bac || ''}</td>
<td>${e.niveau_postbac || ''}</td>
<td>${e.derniere_ecole || ''}</td>
<td>${e.adresse || ''}</td>
<td>${e.telephone || ''}</td>
<td>${e.whatsapp || ''}</td>
<td>${e.email || ''}</td>
<td>${e.photo ? `<img src="${e.photo}" class="student-photo">` : ''}</td>
<td>
<button class="btn-icon edit btnModifier" data-id="${e.id}" title="Modifier"><i class="fa-solid fa-pen-to-square"></i></button>
<button class="btn-icon delete btnSupprimer" data-id="${e.id}" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
</td>
</tr>`;
                });
            }
            $('#bodyEtudiants').html(tbody);

            // Pagination
            let pag = '';
            const current = parseInt(r.current);
            for(let i=1; i<=r.pages; i++){
                pag += `<li class="page-item ${i===current?'active':''}"><a href="#" class="page-link" data-page="${i}">${i}</a></li>`;
            }
            $('#pagination').html(pag);
        }, 'json');
    }

    // Recherche
    $('#recherche').on('input', function(){
        chargerEtudiants(1, $(this).val().trim());
    });

    // Pagination
    $(document).on('click','#pagination a', function(e){
        e.preventDefault();
        chargerEtudiants($(this).data('page'), $('#recherche').val().trim());
    });

    // Ajouter
    $('#formAjout').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url:'index.php?controleur=Etudiant&action=ajouter',
            type:'POST',
            data: formData,
            contentType:false,
            processData:false,
            dataType:'json',
            success:function(res){ 
                if(res.success){
                    $('#ajoutModal').modal('hide');
                    $('#formAjout')[0].reset();
                    chargerEtudiants();
                } else alert('Erreur lors de l\'ajout');
            }
        });
    });

    // Supprimer
    $(document).on('click','.btnSupprimer', function(){
        if(confirm('Confirmer la suppression ?')){
            const id = $(this).data('id');
            $.post('index.php?controleur=Etudiant&action=supprimer', {id:id}, function(res){
                if(res.success) chargerEtudiants();
                else alert('Erreur lors de la suppression');
            }, 'json');
        }
    });

    // Modifier modal
    $(document).on('click','.btnModifier', function(){
        const id = $(this).data('id');
        $.get('index.php?controleur=Etudiant&action=getEtudiant&id='+id, function(e){
            $('#modId').val(e.id);
            $('#modNom').val(e.nom);
            $('#modPrenoms').val(e.prenoms);
            $('#modDateNaissance').val(e.date_naissance);
            $('#modLieuNaissance').val(e.lieu_naissance);
            $('#modSerieBac').val(e.serie_bac);
            $('#modAnneeBac').val(e.annee_bac);
            $('#modNiveauPostbac').val(e.niveau_postbac);
            $('#modDerniereEcole').val(e.derniere_ecole);
            $('#modAdresse').val(e.adresse);
            $('#modTelephone').val(e.telephone);
            $('#modWhatsapp').val(e.whatsapp);
            $('#modEmail').val(e.email);
            $('#modifierModal').modal('show');
        }, 'json');
    });

    // Modifier submit
    $('#formModifier').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url:'index.php?controleur=Etudiant&action=modifier',
            type:'POST',
            data: formData,
            contentType:false,
            processData:false,
            dataType:'json',
            success:function(res){
                if(res.success){
                    $('#modifierModal').modal('hide');
                    chargerEtudiants();
                } else alert('Erreur lors de la modification');
            }
        });
    });

    // Export CSV
    $('#btnCSV').click(function(){
        window.location.href = 'index.php?controleur=Etudiant&action=exporterCSV';
    });

    // Initial load
    chargerEtudiants();
});
</script>

</body>
</html>
