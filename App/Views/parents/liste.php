<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Parents - Dashboard</title>

<!-- Bootstrap 5 + FontAwesome + jQuery -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root {
    --primary:#0d2b45; 
    --accent:#f59e0b; 
    --muted:#f5f5f5; 
    --card:#fff; 
    --text:#0f172a;
}
body { font-family:'Poppins',sans-serif; background:var(--muted); color:var(--text); padding:0; margin:0; }
h2 { color:var(--primary); margin:20px 0; }

.table thead { background: var(--primary); color:#fff; }
.table tbody tr:hover { background:#e6eef6; }
.btn-icon { border:none; background:none; cursor:pointer; font-size:1.1rem; margin:0 2px; }
.btn-icon.edit { color: var(--accent); } 
.btn-icon.delete { color:#ef4444; }
.btn-icon.edit:hover { color:#d17d0a; } 
.btn-icon.delete:hover { color:#c02121; }
</style>
</head>
<body>

<?php include __DIR__ . '/../Admin/sidebar.php'; ?>

<div class="main container py-4">
    <h2>Parents de l’étudiant</h2>

    <!-- Sélecteur étudiant -->
    <div class="mb-3">
        <label for="etudiantSelect">Sélectionner un étudiant :</label>
        <select id="etudiantSelect" class="form-select w-50">
            <option value="">-- Choisir un étudiant --</option>
            <?php
            use App\Models\Etudiant;
            $etudiantModel = new Etudiant();
            $etudiants = $etudiantModel->liste();
            foreach($etudiants as $e){
                echo "<option value='{$e['id']}'>{$e['nom']} {$e['prenoms']}</option>";
            }
            ?>
        </select>
    </div>

    <!-- Bouton Ajouter -->
    <button id="btnAjouterParent" class="btn btn-success mb-3">Ajouter un parent</button>

    <!-- Table des parents -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>WhatsApp</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableParents">
                <tr><td colspan="5">Sélectionnez un étudiant pour charger les parents</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Ajout / Modification -->
<div class="modal fade" id="modalParent" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Ajouter / Modifier un parent</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formParent">
          <input type="hidden" id="id" name="id">
          <input type="hidden" id="etudiant_id_modal" name="etudiant_id">
          <div class="row g-2">
            <div class="col-md-3">
              <input type="text" id="nom" name="nom" class="form-control" placeholder="Nom" required>
            </div>
            <div class="col-md-2">
              <input type="text" id="telephone" name="telephone" class="form-control" placeholder="Téléphone">
            </div>
            <div class="col-md-2">
              <input type="text" id="whatsapp" name="whatsapp" class="form-control" placeholder="WhatsApp">
            </div>
            <div class="col-md-3">
              <input type="email" id="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-2 text-end">
              <button type="submit" class="btn btn-success">💾 Enregistrer</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){

    // Création de l'instance Bootstrap 5 pour le modal
    let modalParent = new bootstrap.Modal(document.getElementById('modalParent'));

    function chargerParents(etudiant_id){
        $("#etudiant_id_modal").val(etudiant_id);
        if(!etudiant_id){
            $("#tableParents").html('<tr><td colspan="5">Sélectionnez un étudiant</td></tr>');
            $("#btnAjouterParent").prop('disabled', true);
            return;
        }
        $.get("index.php?controleur=Parent&action=listeAjax&etudiant_id="+etudiant_id, function(data){
            let parents = JSON.parse(data);
            let contenu = "";
            if(parents.length===0){
                contenu = `<tr><td colspan="5">Aucun parent enregistré</td></tr>`;
            } else {
                parents.forEach(p=>{
                    contenu += `<tr>
                        <td>${p.nom}</td>
                        <td>${p.telephone}</td>
                        <td>${p.whatsapp}</td>
                        <td>${p.email}</td>
                        <td>
                            <button class="btn btn-sm btn-warning btnModifier" data-id="${p.id}">✏️</button>
                            <button class="btn btn-sm btn-danger btnSupprimer" data-id="${p.id}">🗑️</button>
                        </td>
                    </tr>`;
                });
            }
            $("#tableParents").html(contenu);

            // Limiter à 2 parents max
            if(parents.length >= 2){
                $("#btnAjouterParent").prop('disabled', true);
            } else {
                $("#btnAjouterParent").prop('disabled', false);
            }
        });
    }

    $("#etudiantSelect").change(function(){
        chargerParents($(this).val());
    });

    // Ouvrir modal pour ajout
    $("#btnAjouterParent").click(function(){
        $("#formParent")[0].reset();
        $("#id").val('');
        modalParent.show();
    });

    // Soumission formulaire
    $("#formParent").on("submit", function(e){
        e.preventDefault();
        let url = $("#id").val() ? "index.php?controleur=Parent&action=modifier" : "index.php?controleur=Parent&action=ajouter";
        $.post(url, $(this).serialize(), function(){
            $("#formParent")[0].reset();
            $("#id").val('');
            modalParent.hide();
            chargerParents($("#etudiant_id_modal").val());
        });
    });

    // Supprimer un parent
    $(document).on("click",".btnSupprimer", function(){
        if(confirm("Voulez-vous vraiment supprimer ce parent ?")){
            $.post("index.php?controleur=Parent&action=supprimer",{id: $(this).data("id")}, function(){
                chargerParents($("#etudiantSelect").val());
            });
        }
    });

    // Modifier un parent
    $(document).on("click",".btnModifier", function(){
        const tr = $(this).closest("tr").find("td");
        $("#id").val($(this).data("id"));
        $("#nom").val(tr.eq(0).text());
        $("#telephone").val(tr.eq(1).text());
        $("#whatsapp").val(tr.eq(2).text());
        $("#email").val(tr.eq(3).text());
        modalParent.show();
    });

});
</script>

</body>
</html>
