<?php
/* Original brief: afficher les informations contenues dans les trames sous forme de logs
notamment les ip, time to live, heure, ports, protocole etc.
Afficher les données suivantes sous forme de graphiques :
- le nombre de trames par type de requete (TCP/IP, UDP, ICMP etc)
- le nombre de TTL perdu total
- le nombre de requetes en échec
(Toute donnée supplémentaire récupérée, loguée et affichée en graphique que
je jugerai pertinente permettra d'obtenir des points bonus.) */

require __DIR__ . '/inc/init.php';

if (!isLogged()) {
    header('Location: index.php');
    exit;
}

$title = 'Dashboard - OnRunTime';
$pageScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js" integrity="sha384-15+MaZPOQzB6LgzespevqKOM2SRE6r5627BhWsFOtm0OQQS0adbw35Gsmt3mxPVE" crossorigin="anonymous"></script>';
include __DIR__ . '/inc/header.php'; ?>

<main class="dashboard" id="dashboard" data-source="<?= e($config['frames_source_url']) ?>">
  <div class="dash-head">
    <div>
      <h1 class="page-title">Tableau de bord</h1>
      <p class="dash-sub">Bonjour <?= e($_SESSION['user']['pseudo']) ?> — analyse des trames capturées sur le réseau.</p>
    </div>
    <div class="dash-actions">
      <button type="button" id="logs" class="login">Afficher les logs</button>
      <p id="import-status" class="dash-status" role="status" aria-live="polite"></p>
    </div>
  </div>

  <div id="dash-error" class="alert-box" role="alert" hidden></div>

  <div id="dash-empty" class="empty-state" hidden>
    <p><strong>Aucune trame enregistrée pour l'instant.</strong></p>
    <p>Cliquez sur « Afficher les logs » pour importer la dernière capture réseau.</p>
  </div>

  <p id="dash-loading" class="dash-status">Chargement des trames…</p>

  <div id="dash-content" hidden>
    <section class="kpis" aria-label="Indicateurs">
      <div class="kpi">
        <span class="kpi-label">Trames capturées</span>
        <span class="kpi-value" id="kpi-total">0</span>
        <span class="kpi-note" id="kpi-period"></span>
      </div>
      <div class="kpi">
        <span class="kpi-label">Requêtes en échec</span>
        <span class="kpi-value" id="kpi-failed">0</span>
        <span class="kpi-note">checksum invalide, ICMP d'erreur, TCP RST</span>
      </div>
      <div class="kpi">
        <span class="kpi-label">TTL perdu (total)</span>
        <span class="kpi-value" id="kpi-ttl">0</span>
        <span class="kpi-note" id="kpi-ttl-note">sauts de routeurs cumulés</span>
      </div>
      <div class="kpi">
        <span class="kpi-label">Hôtes distincts</span>
        <span class="kpi-value" id="kpi-hosts">0</span>
        <span class="kpi-note" id="kpi-hosts-note"></span>
      </div>
    </section>

    <section class="chart-grid">
      <figure class="chart-card">
        <figcaption>Trames par protocole</figcaption>
        <div class="chart-box"><canvas id="myChart1" role="img" aria-label="Nombre de trames par protocole"></canvas></div>
      </figure>
      <figure class="chart-card">
        <figcaption>Trames par minute</figcaption>
        <div class="chart-box"><canvas id="chartTimeline" role="img" aria-label="Nombre de trames par minute"></canvas></div>
      </figure>
      <figure class="chart-card">
        <figcaption>Statut du checksum</figcaption>
        <div class="chart-box"><canvas id="myChart2" role="img" aria-label="Nombre de trames par statut de checksum"></canvas></div>
      </figure>
      <figure class="chart-card">
        <figcaption>Ports de destination les plus utilisés</figcaption>
        <div class="chart-box"><canvas id="chartPorts" role="img" aria-label="Ports de destination les plus utilisés"></canvas></div>
      </figure>
    </section>

    <section class="logs-card" aria-labelledby="logs-title">
      <div class="logs-toolbar">
        <h2 id="logs-title">Logs</h2>
        <div class="logs-filters">
          <label class="visually-hidden" for="filter-protocol">Protocole</label>
          <select id="filter-protocol" class="form-select form-select-sm">
            <option value="">Tous les protocoles</option>
          </select>
          <label class="visually-hidden" for="filter-search">Rechercher</label>
          <input type="search" id="filter-search" class="form-control form-control-sm" placeholder="Filtrer par IP ou port…">
        </div>
        <span id="logs-count" class="logs-count"></span>
      </div>
      <div class="table-wrapper">
        <table class="fl-table">
          <thead>
            <tr>
              <th scope="col">Date</th>
              <th scope="col">Protocole</th>
              <th scope="col">Source</th>
              <th scope="col">Destination</th>
              <th scope="col">TTL</th>
              <th scope="col">Détail</th>
              <th scope="col">Checksum</th>
            </tr>
          </thead>
          <tbody id="log"></tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<?php include __DIR__ . '/inc/footer.php';
