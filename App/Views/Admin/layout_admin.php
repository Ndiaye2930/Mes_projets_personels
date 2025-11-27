<!-- App/Views/admin/layout_admin.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? "Admin Dashboard" ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body { min-height:100vh; transition: background 0.3s; margin:0; }
  .sidebar { position:fixed; top:0; left:0; height:100%; min-width:250px; max-width:250px; background:#1f2937; color:#fff; transition: all 0.3s; overflow:auto; }
  .sidebar.collapsed { min-width:80px; max-width:80px; }
  .sidebar .nav-link { color:#fff; white-space: nowrap; }
  .sidebar .nav-link.active { background-color: #4b5563; }
  .sidebar .nav-link:hover { background-color: #374151; }
  .content { margin-left:250px; padding:25px; transition: margin 0.3s; min-height:100vh; background:#f3f4f6; }
  .content.dark { background:#111827; color:#f3f4f6; }
  .content.collapsed { margin-left:80px; }
  .card { border-radius:12px; transition: transform 0.2s, box-shadow 0.2s; }
  .card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
  .badge-mue { padding:0.5em 0.7em; border-radius:0.5rem; font-weight:600; color:#fff; }
  .toggle-sidebar { cursor:pointer; }
</style>
</head>
<body>
<div class="d-flex">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <div class="content" id="content">
    <?= $content ?? '' ?>
  </div>
</div>
<script>
$(function(){
  $("#toggleSidebar").click(function(){
    $("#sidebar").toggleClass("collapsed");
    $("#content").toggleClass("collapsed");
  });
});
</script>
</body>
</html>
