
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Dashboard Admin - Linking Worlds</title>

<!-- Bootstrap 5 + Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Optional Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  :root{
    --primary:#0d2b45;      /* bleu foncé */
    --accent:#f59e0b;       /* orange accent */
    --muted:#f1f5f9;        /* light background */
    --card:#ffffff;         /* card background (light) */
    --text:#0f172a;
    --soft:#e6eef6;
  }

  /* Dark theme variables */
  body.dark {
    --primary: #0b1220;
    --accent: #f59e0b;
    --muted: #0b1320;
    --card: #0b1220;
    --text: #e6eef6;
    --soft: rgba(255,255,255,0.03);
  }

  *{box-sizing:border-box}
  body {
    font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    margin:0;
    background: linear-gradient(180deg, #f3f6f9 0%, #eef2f6 100%);
    color:var(--text);
    min-height:100vh;
    transition: background .25s ease, color .25s ease;
  }

  .app {
    display:flex;
    gap:1.5rem;
    align-items:stretch;
    padding:1.75rem;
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

  /* CARDS ROW */
  .cards-row { display:grid; grid-template-columns: repeat(4, 1fr); gap:1rem; }
  .widget {
    background:var(--card);
    border-radius:14px;
    padding:1.1rem;
    box-shadow: 0 6px 18px rgba(15,23,42,0.06);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:flex-start;
    min-height:100px;
    transition: transform .18s ease, box-shadow .18s ease;
  }
  .widget:hover{ transform: translateY(-6px); box-shadow: 0 18px 40px rgba(11,20,35,0.08); }

  .widget .label { font-weight:600; color: #64748b; margin-bottom:.35rem; font-size:.95rem; }
  .widget .value { font-size:1.65rem; font-weight:700; color:var(--text); }

  .widget.accent { background: linear-gradient(90deg, var(--primary), #09415a); color:#fff; }
  .widget.accent .value { color:#fff; }

  /* lower layout */
  .lower {
    display:grid;
    grid-template-columns: 1fr 380px;
    gap:1rem;
    align-items:start;
  }

  .panel {
    background:var(--card);
    border-radius:14px;
    padding:1rem;
    box-shadow: 0 6px 18px rgba(15,23,42,0.06);
  }

  .panel h5 { margin:0 0 .6rem 0; font-weight:600; color:var(--text); }
  .evaluations-table tbody td { vertical-align:middle; }

  /* mini donut area */
  .donut-box { display:flex; flex-direction:column; gap:.9rem; align-items:center; justify-content:center; padding:1.25rem; min-height:320px; }

  .badge-mue { padding:.35rem .6rem; border-radius:.5rem; color:#fff; font-weight:700; }

  /* responsive */
  @media (max-width:1100px){
    .cards-row{ grid-template-columns: repeat(2, 1fr); }
    .lower { grid-template-columns: 1fr; }
    .sidebar { display:none; }
    .app { padding:1rem; }
  }

  /* collapsed sidebar adjustments */
  .sidebar.collapsed .user-info, .sidebar.collapsed .brand h3, .sidebar.collapsed .brand small { display:none; }
  .sidebar.collapsed .nav-side a { justify-content:center; padding-left:0.35rem; padding-right:0.35rem; }
  .sidebar.collapsed .avatar { width:46px;height:46px; }

  /* small helpers */
  .muted { color:#6b7280; font-weight:600; }
  .small { font-size:.85rem; }
</style>
</head>
<body>
<div class="app">

<?php include __DIR__ . '/sidebar.php'; ?>


  <!-- MAIN -->
  <main class="main">

    <div class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary" id="btnToggleSidebar" title="Réduire la barre"><i class="bi bi-list"></i></button>
        <div class="title">📊 Tableau de bord — Gestion Inscription & Notes</div>
      </div>

      <div class="controls">
        <button class="btn btn-light d-flex align-items-center" id="btnTheme"><i class="bi bi-moon-fill me-2"></i><span class="small">Thème</span></button>
        <a class="btn btn-outline-primary" href="index.php?controleur=Etudiant"><i class="bi bi-person-plus me-1"></i>Nouvel étudiant</a>
      </div>
    </div>

    <!-- Top summary widgets -->
    <section class="cards-row" id="cardsResume">
      <div class="widget accent">
        <div class="label">Total Étudiants</div>
        <div class="value" id="totalEtudiants">0</div>
      </div>
      <div class="widget">
        <div class="label">Total UE / EC</div>
        <div class="value" id="totalUEEC">0 / 0</div>
      </div>
      <div class="widget">
        <div class="label">Total Évaluations</div>
        <div class="value" id="totalEvaluations">0</div>
      </div>
      <div class="widget">
        <div class="label">Moyenne Globale (MG)</div>
        <div class="value" id="mgGlobal">0.00</div>
      </div>
    </section>

    <!-- secondary widgets -->
    <div class="row g-3">
      <div class="col-12 col-lg-6">
        <div class="panel">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5>Top étudiants</h5>
            <small class="muted">Dernière mise à jour</small>
          </div>
          <div class="row g-2" id="topList">
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background:var(--soft)">
                <div><strong id="topEtudiant">Chargement...</strong><div class="small muted">Étudiant avec la meilleure MG</div></div>
                <div class="text-end"><span class="badge badge-mue" id="topEtudiantBadge" style="background:var(--accent);">--</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="panel">
          <h5>Top UE</h5>
          <div class="d-flex justify-content-between align-items-center" style="gap:.8rem">
            <div style="flex:1">
              <strong id="topUE">Chargement...</strong>
              <div class="small muted">UE avec la meilleure MUE</div>
            </div>
            <div style="width:110px; text-align:center">
              <div style="font-weight:700; font-size:1.25rem;" id="topUEValue">--</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- middle: evaluations + donut -->
    <div class="lower">
      <div class="panel">
        <h5>Dernières évaluations ajoutées</h5>
        <div class="table-responsive">
          <table class="table table-borderless evaluations-table">
            <thead>
              <tr class="text-muted small">
                <th>Étudiant</th><th>UE</th><th>EC</th><th>MDS</th><th>NEF</th><th>MUE</th>
              </tr>
            </thead>
            <tbody id="dernieresEvaluations">
              <tr><td colspan="6" class="text-center muted">Chargement...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <aside class="panel donut-box">
        <canvas id="donutChart" width="220" height="220"></canvas>
        <div class="text-center">
          <div class="small muted">Taux de réussite global</div>
          <div style="font-weight:700; font-size:1.25rem" id="donutPercent">--%</div>
        </div>
        <a class="btn btn-sm btn-outline-primary mt-2" href="index.php?controleur=Rapport">Voir rapports</a>
      </aside>
    </div>

    <!-- Graphs -->
    <div class="panel">
      <h5>Graphiques</h5>
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="p-2">
            <canvas id="graphUE" height="140"></canvas>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="p-2">
            <canvas id="graphMG" height="140"></canvas>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<script>
$(function(){
  // Sidebar collapse
  $('#btnToggleSidebar').on('click', function(){
    $('#sidebar').toggleClass('collapsed');
  });

  // Theme toggle (light/dark)
  function setTheme(isDark){
    if(isDark){
      $('body').addClass('dark');
      localStorage.setItem('lw_theme','dark');
    } else {
      $('body').removeClass('dark');
      localStorage.setItem('lw_theme','light');
    }
  }
  // Initialize from storage
  setTheme(localStorage.getItem('lw_theme') === 'dark');

  $('#btnTheme').on('click', function(){
    setTheme(!$('body').hasClass('dark'));
  });

  // API endpoints (same as your original controllers)
  const urlStats = "index.php?controleur=Admin&action=stats";
  const urlGraphUE = "index.php?controleur=Admin&action=graphUE";
  const urlGraphMG = "index.php?controleur=Admin&action=graphMG";
  const urlDernieres = "index.php?controleur=Admin&action=dernieres";

  // Load stats
  function chargerStats(){
    $.get(urlStats, function(data){
      try{
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        $('#totalEtudiants').text(res.etudiants ?? 0);
        $('#totalUEEC').text((res.ues ?? 0) + ' / ' + (res.ecs ?? 0));
        $('#totalEvaluations').text(res.evaluations ?? 0);
        $('#mgGlobal').text((res.mg_global ?? 0).toFixed ? (res.mg_global).toFixed(2) : res.mg_global);
      } catch(e){
        console.error('Erreur stats', e);
      }
    }).fail(()=> console.warn('Impossible de charger les stats'));
  }

  // Top lists
  function chargerTop(){
    $.get(urlGraphMG, function(data){
      try {
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        if(res.length){
          let top = res.reduce((a,b)=> parseFloat(a.mg) > parseFloat(b.mg) ? a : b);
          $('#topEtudiant').text((top.nom ?? '') + ' ' + (top.prenoms ?? ''));
          $('#topEtudiantBadge').text(parseFloat(top.mg).toFixed(2));
        }
      } catch(e){ console.error(e); }
    });

    $.get(urlGraphUE, function(data){
      try {
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        if(res.length){
          let top = res.reduce((a,b)=> parseFloat(a.mue_moy) > parseFloat(b.mue_moy) ? a : b);
          $('#topUE').text(top.ue ?? '—');
          $('#topUEValue').text((parseFloat(top.mue_moy) || 0).toFixed(2));
        }
      } catch(e){ console.error(e); }
    });
  }

  // Dernières évaluations
  function chargerDernieres(){
    $.get(urlDernieres, function(data){
      try {
        let evals = (typeof data === 'object') ? data : JSON.parse(data);
        if(!evals || !evals.length){
          $('#dernieresEvaluations').html('<tr><td colspan="6" class="text-center muted">Aucune évaluation</td></tr>');
          return;
        }
        let html = '';
        evals.forEach(e=>{
          let mue = ( (parseFloat(e.mds)||0) + 2*(parseFloat(e.nef)||0) )/3;
          let badge = (mue >= 10) ? 'background:var(--accent);' : 'background:#ef4444;';
          html += `<tr>
            <td>${e.nom ?? ''} ${e.prenoms ?? ''}</td>
            <td>${e.ue_nom ?? ''}</td>
            <td>${e.ec_nom ?? ''}</td>
            <td>${e.mds ?? 0}</td>
            <td>${e.nef ?? 0}</td>
            <td><span class="badge-mue" style="${badge}">${mue.toFixed(2)}</span></td>
          </tr>`;
        });
        $('#dernieresEvaluations').html(html);
      } catch(e){ console.error(e); }
    }).fail(()=> console.warn('Impossible de charger dernières évaluations'));
  }

  // Graph: UE (bar)
  let chartUE = null;
  function chargerGraphUE(){
    $.get(urlGraphUE, function(data){
      try {
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        let labels = res.map(r=> r.ue);
        let values = res.map(r=> parseFloat(r.mue_moy) || 0);
        const ctx = document.getElementById('graphUE').getContext('2d');
        if(chartUE) chartUE.destroy();
        chartUE = new Chart(ctx, {
          type:'bar',
          data:{ labels, datasets:[{ label:'MUE moyenne par UE', data:values, backgroundColor: getComputedStyle(document.documentElement).getPropertyValue('--primary') || '#0d2b45' }]},
          options:{ responsive:true, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true, max:20 } }, animation:{ duration:900 } }
        });
      } catch(e){ console.error(e); }
    });
  }

  // Graph: MG (line)
  let chartMG = null;
  function chargerGraphMG(){
    $.get(urlGraphMG, function(data){
      try {
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        let labels = res.map(r=> r.nom + ' ' + (r.prenoms||'').split(' ')[0]);
        let values = res.map(r=> parseFloat(r.mg) || 0);
        const ctx = document.getElementById('graphMG').getContext('2d');
        if(chartMG) chartMG.destroy();
        chartMG = new Chart(ctx, {
          type:'line',
          data:{ labels, datasets:[{
            label:'Moyenne Générale (MG)',
            data:values,
            borderColor: getComputedStyle(document.documentElement).getPropertyValue('--accent') || '#f59e0b',
            backgroundColor: 'rgba(245,158,11,0.12)',
            tension:0.28,
            fill:true,
            pointRadius:4
          }]},
          options:{ responsive:true, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true, max:20 } }, animation:{ duration:900 } }
        });
      } catch(e){ console.error(e); }
    });
  }

  // Donut chart (success rate)
  let donut = null;
  function chargerDonut(){
    // For demo we try to fetch from stats endpoint or compute from other endpoints.
    $.get(urlStats, function(data){
      try {
        let res = (typeof data === 'object') ? data : JSON.parse(data);
        // Expect res.success_rate or compute fallback
        let pct = res.success_rate !== undefined ? parseFloat(res.success_rate) : (res.passed && res.total ? Math.round(100*(res.passed/res.total)) : 45);
        $('#donutPercent').text(pct + '%');
        const ctx = document.getElementById('donutChart').getContext('2d');
        if(donut) donut.destroy();
        donut = new Chart(ctx, {
          type:'doughnut',
          data:{ labels:['Réussite','Échec'], datasets:[{ data:[pct,100-pct], backgroundColor:[getComputedStyle(document.documentElement).getPropertyValue('--accent') || '#f59e0b', '#d1d5db'] }]},
          options:{ cutout:'70%', plugins:{ legend:{display:false} } }
        });
      } catch(e){ console.error(e); }
    });
  }

  // Initial load
  chargerStats();
  chargerTop();
  chargerDernieres();
  chargerGraphUE();
  chargerGraphMG();
  chargerDonut();

  // Optionally refresh every X seconds (commented)
  // setInterval(()=> { chargerStats(); chargerDernieres(); chargerGraphUE(); chargerGraphMG(); chargerDonut(); }, 60000);
});
</script>
</body>
</html>
