/* OnRunTime - front-end scripts (no framework: Bootstrap 5 bundle + Chart.js on the dashboard) */
'use strict';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

/* ---------- Login / sign-up / forgotten password (modal, AJAX forms) ---------- */

function showTab(id) {
  const button = document.getElementById(id);
  if (button && window.bootstrap) bootstrap.Tab.getOrCreateInstance(button).show();
}

document.getElementById('switch3')?.addEventListener('click', (e) => {
  e.preventDefault();
  showTab('motdp');
});
document.querySelectorAll('[data-tab]').forEach((link) => {
  link.addEventListener('click', (e) => {
    e.preventDefault();
    showTab(link.dataset.tab);
  });
});

document.querySelectorAll('form.ajax-form').forEach((form) => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submit = form.querySelector('[type="submit"]');
    const success = form.querySelector('[data-success]');
    form.querySelectorAll('[data-error]').forEach((el) => { el.textContent = ''; });
    if (success) success.textContent = '';
    submit.disabled = true;

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
      });
      const data = await response.json();
      if (data.success) {
        if (data.message && success) {
          success.textContent = data.message;
          form.reset();
        } else {
          window.location.reload();
        }
        return;
      }
      const fallback = form.querySelector('[data-error="global"]') || form.querySelector('[data-error]');
      Object.entries(data.errors || {}).forEach(([key, message]) => {
        const target = form.querySelector(`[data-error="${CSS.escape(key)}"]`) || fallback;
        if (target) target.textContent = message;
      });
    } catch (err) {
      const target = form.querySelector('[data-error="global"]') || form.querySelector('[data-error]');
      if (target) target.textContent = 'Le serveur ne répond pas, réessayez plus tard.';
    } finally {
      submit.disabled = false;
    }
  });
});

/* ---------- About page carousel ---------- */

const myCarousel = document.querySelector('#myCarousel');
if (myCarousel && window.bootstrap) {
  bootstrap.Carousel.getOrCreateInstance(myCarousel, { interval: 3500 });
}

/* ---------- Dashboard ---------- */

const dashboard = document.getElementById('dashboard');
if (dashboard) initDashboard(dashboard);

function initDashboard(root) {
  // Colors validated for the dark navy surface (categorical, then status).
  const PROTOCOLS = ['TCP', 'TLSv1.2', 'UDP', 'ICMP'];
  const PROTOCOL_COLORS = { TCP: '#338ced', 'TLSv1.2': '#e76624', UDP: '#00a888', ICMP: '#d28e05', Autre: '#9c9c9c' };
  const STATUS = [
    { key: 'good', label: 'Valide', color: '#0aac23' },
    { key: 'disabled', label: 'Non vérifié', color: '#9c9c9c' },
    { key: 'bad', label: 'Invalide', color: '#dc3c3d' },
  ];
  const SERVICES = { 22: 'SSH', 53: 'DNS', 80: 'HTTP', 123: 'NTP', 443: 'HTTPS', 993: 'IMAPS', 1900: 'SSDP', 5353: 'mDNS', 8080: 'HTTP-alt' };
  const ICMP_TYPES = { 0: 'Echo reply', 3: 'Destination injoignable', 8: 'Echo request', 11: 'TTL expiré' };
  const TCP_FLAGS = [[0x01, 'FIN'], [0x02, 'SYN'], [0x04, 'RST'], [0x08, 'PSH'], [0x10, 'ACK']];
  const SURFACE = '#25324f';

  const $ = (id) => document.getElementById(id);
  const button = $('logs');
  const status = $('import-status');
  const charts = {};
  let frames = [];

  if (window.Chart) {
    Chart.defaults.color = '#b9c4dd';
    Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.08)';
    Chart.defaults.font.family = "'Open Sans', sans-serif";
    Chart.defaults.plugins.tooltip.backgroundColor = '#0e1638';
    Chart.defaults.plugins.tooltip.padding = 10;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) Chart.defaults.animation = false;
  }

  /* -- helpers -- */
  const hexToIpv4 = (hex) => {
    const n = parseInt(String(hex).replace(/^0x/i, ''), 16);
    if (Number.isNaN(n)) return String(hex);
    return [n >>> 24, (n >>> 16) & 0xff, (n >>> 8) & 0xff, n & 0xff].join('.');
  };
  const isPrivate = (ip) => /^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.|22[4-9]\.|23\d\.)/.test(ip);
  const fmtDate = (ts) => new Date(ts * 1000).toLocaleString('fr-FR', { dateStyle: 'short', timeStyle: 'medium' });
  const fmtTime = (ts) => new Date(ts * 1000).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
  const fmtNumber = (n) => n.toLocaleString('fr-FR');
  const tcpFlags = (code) => {
    const value = parseInt(String(code || '').replace(/^0x/i, ''), 16);
    if (Number.isNaN(value)) return '';
    return TCP_FLAGS.filter(([bit]) => value & bit).map(([, name]) => name).join(', ');
  };
  const protocolGroup = (name) => (PROTOCOLS.includes(name) ? name : 'Autre');

  function normalize(row) {
    const from = hexToIpv4(row.ip_from);
    const dest = hexToIpv4(row.ip_dest);
    const ttl = Number(row.ttl);
    const name = row.protocol_name || '?';
    const flags = tcpFlags(row.protocol_flags_code);
    const icmpType = row.protocol_type !== null ? Number(row.protocol_type) : null;
    let detail = '';
    if (name === 'ICMP') detail = ICMP_TYPES[icmpType] || `Type ${icmpType}`;
    else if (name === 'TLSv1.2') detail = row.protocol_contentType || '';
    else if (name === 'TCP') detail = flags ? `[${flags}]` : '';
    else if (name === 'UDP') {
      detail = SERVICES[row.protocol_ports_dest] || SERVICES[row.protocol_ports_from] || '';
    }
    const failed = row.protocol_checksum_status === 'bad'
      || (name === 'ICMP' && (icmpType === 3 || icmpType === 11))
      || (name === 'TCP' && flags.includes('RST'));
    // TTL lost: hops between the sender and us, estimated from the usual initial TTLs (64, 128, 255).
    const initialTtl = ttl <= 64 ? 64 : ttl <= 128 ? 128 : 255;
    const hops = isPrivate(from) ? 0 : initialTtl - ttl;
    return {
      date: Number(row.date), name, from, dest, ttl, detail, failed, hops,
      portFrom: row.protocol_ports_from, portDest: row.protocol_ports_dest,
      status: row.protocol_checksum_status || 'disabled',
    };
  }

  function showError(message) {
    const box = $('dash-error');
    box.textContent = message;
    box.hidden = !message;
  }

  /* -- rendering -- */
  function render() {
    $('dash-loading').hidden = true;
    $('dash-empty').hidden = frames.length > 0;
    $('dash-content').hidden = frames.length === 0;
    if (!frames.length) return;
    renderKpis();
    renderCharts();
    renderFilters();
    renderTable();
  }

  function renderKpis() {
    const external = frames.filter((f) => !isPrivate(f.from));
    const ttlLost = external.reduce((sum, f) => sum + f.hops, 0);
    const hosts = new Set(frames.flatMap((f) => [f.from, f.dest]));
    const internal = [...hosts].filter((ip) => ip.startsWith('192.168.') || ip.startsWith('10.')).length;
    const failed = frames.filter((f) => f.failed).length;
    const first = frames[0].date;
    const last = frames[frames.length - 1].date;

    $('kpi-total').textContent = fmtNumber(frames.length);
    $('kpi-period').textContent = `${fmtDate(first)} → ${fmtTime(last)}`;
    $('kpi-failed').textContent = `${fmtNumber(failed)} (${((failed / frames.length) * 100).toFixed(1).replace('.', ',')} %)`;
    $('kpi-ttl').textContent = fmtNumber(ttlLost);
    $('kpi-ttl-note').textContent = external.length
      ? `sauts de routeurs cumulés, ${(ttlLost / external.length).toFixed(1).replace('.', ',')} en moyenne par trame reçue`
      : 'sauts de routeurs cumulés';
    $('kpi-hosts').textContent = fmtNumber(hosts.size);
    $('kpi-hosts-note').textContent = `${internal} sur le LAN, ${hosts.size - internal} externes`;
  }

  function makeChart(id, config) {
    if (!window.Chart) return;
    charts[id]?.destroy();
    charts[id] = new Chart($(id), config);
  }

  function renderCharts() {
    // 1. Frames per protocol
    const perProtocol = {};
    frames.forEach((f) => { const g = protocolGroup(f.name); perProtocol[g] = (perProtocol[g] || 0) + 1; });
    const protoLabels = [...PROTOCOLS, 'Autre'].filter((p) => perProtocol[p]);
    makeChart('myChart1', {
      type: 'doughnut',
      data: {
        labels: protoLabels.map((p) => `${p} (${perProtocol[p]})`),
        datasets: [{
          data: protoLabels.map((p) => perProtocol[p]),
          backgroundColor: protoLabels.map((p) => PROTOCOL_COLORS[p]),
          borderColor: SURFACE,
          borderWidth: 2,
          hoverOffset: 6,
        }],
      },
      options: {
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: { legend: { position: window.innerWidth < 600 ? 'bottom' : 'right', labels: { usePointStyle: true, pointStyle: 'circle', padding: 14 } } },
      },
    });

    // 2. Frames per minute
    const perMinute = new Map();
    frames.forEach((f) => {
      const minute = Math.floor(f.date / 60) * 60;
      perMinute.set(minute, (perMinute.get(minute) || 0) + 1);
    });
    const minutes = [];
    const firstMinute = Math.floor(frames[0].date / 60) * 60;
    const lastMinute = Math.floor(frames[frames.length - 1].date / 60) * 60;
    for (let m = firstMinute; m <= lastMinute && minutes.length < 24 * 60; m += 60) minutes.push(m);
    makeChart('chartTimeline', {
      type: 'bar',
      data: {
        labels: minutes.map(fmtTime),
        datasets: [{ label: 'Trames', data: minutes.map((m) => perMinute.get(m) || 0), backgroundColor: '#338ced', borderRadius: 4, categoryPercentage: 0.9, barPercentage: 0.9 }],
      },
      options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false }, ticks: { maxTicksLimit: 10, maxRotation: 0 } },
          y: { beginAtZero: true, ticks: { precision: 0 } },
        },
      },
    });

    // 3. Checksum status
    const perStatus = {};
    frames.forEach((f) => { perStatus[f.status] = (perStatus[f.status] || 0) + 1; });
    makeChart('myChart2', {
      type: 'bar',
      data: {
        labels: STATUS.map((s) => `${s.label} (${s.key})`),
        datasets: [{ label: 'Trames', data: STATUS.map((s) => perStatus[s.key] || 0), backgroundColor: STATUS.map((s) => s.color), borderRadius: 4, barPercentage: 0.6 }],
      },
      options: {
        indexAxis: 'y',
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } },
      },
    });

    // 4. Top destination ports
    const perPort = {};
    frames.forEach((f) => {
      if (f.portDest === null || f.portDest === undefined) return;
      perPort[f.portDest] = (perPort[f.portDest] || 0) + 1;
    });
    const topPorts = Object.entries(perPort).sort((a, b) => b[1] - a[1]).slice(0, 8);
    makeChart('chartPorts', {
      type: 'bar',
      data: {
        labels: topPorts.map(([port]) => (SERVICES[port] ? `${port} · ${SERVICES[port]}` : port)),
        datasets: [{ label: 'Trames', data: topPorts.map(([, count]) => count), backgroundColor: '#338ced', borderRadius: 4, barPercentage: 0.7 }],
      },
      options: {
        indexAxis: 'y',
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } },
      },
    });
  }

  function renderFilters() {
    const select = $('filter-protocol');
    const current = select.value;
    const names = [...new Set(frames.map((f) => f.name))].sort();
    select.replaceChildren(new Option('Tous les protocoles', ''), ...names.map((n) => new Option(n, n)));
    select.value = names.includes(current) ? current : '';
  }

  function cell(text, className) {
    const td = document.createElement('td');
    td.textContent = text;
    if (className) td.className = className;
    return td;
  }

  function renderTable() {
    const protocol = $('filter-protocol').value;
    const search = $('filter-search').value.trim().toLowerCase();
    const rows = frames.filter((f) => (!protocol || f.name === protocol)
      && (!search || `${f.from}:${f.portFrom ?? ''} ${f.dest}:${f.portDest ?? ''} ${f.detail}`.toLowerCase().includes(search)));

    const body = $('log');
    const fragment = document.createDocumentFragment();
    rows.slice().reverse().forEach((f) => {
      const tr = document.createElement('tr');
      if (f.failed) tr.className = 'row-failed';
      tr.append(cell(fmtDate(f.date), 'nowrap'));

      const proto = document.createElement('td');
      const badge = document.createElement('span');
      badge.className = 'proto-badge';
      badge.style.setProperty('--proto', PROTOCOL_COLORS[protocolGroup(f.name)]);
      badge.textContent = f.name;
      proto.append(badge);
      tr.append(proto);

      tr.append(cell(f.portFrom != null ? `${f.from}:${f.portFrom}` : f.from, 'mono'));
      tr.append(cell(f.portDest != null ? `${f.dest}:${f.portDest}` : f.dest, 'mono'));
      tr.append(cell(String(f.ttl), 'num'));
      tr.append(cell(f.detail));

      const st = STATUS.find((s) => s.key === f.status);
      const statusCell = document.createElement('td');
      const statusBadge = document.createElement('span');
      statusBadge.className = `status-badge status-${st ? st.key : 'other'}`;
      statusBadge.textContent = st ? st.label : f.status;
      statusCell.append(statusBadge);
      tr.append(statusCell);
      fragment.append(tr);
    });
    if (!rows.length) {
      const tr = document.createElement('tr');
      const td = cell('Aucune trame ne correspond au filtre.', 'empty-row');
      td.colSpan = 7;
      tr.append(td);
      fragment.append(tr);
    }
    body.replaceChildren(fragment);
    $('logs-count').textContent = rows.length === frames.length
      ? `${fmtNumber(frames.length)} trames`
      : `${fmtNumber(rows.length)} / ${fmtNumber(frames.length)} trames`;
  }

  $('filter-protocol').addEventListener('change', renderTable);
  $('filter-search').addEventListener('input', renderTable);

  /* -- data -- */
  async function requestJson(url, options = {}) {
    const response = await fetch(url, { ...options, headers: { Accept: 'application/json', ...(options.headers || {}) } });
    let data = null;
    try { data = await response.json(); } catch (e) { /* not JSON */ }
    if (!response.ok || data === null) {
      const message = data?.errors?.global || `Erreur ${response.status}`;
      throw new Error(message);
    }
    return data;
  }

  function setFrames(rows) {
    frames = rows.map(normalize).sort((a, b) => a.date - b.date);
    render();
  }

  async function loadStored() {
    try {
      const data = await requestJson('ajax/logs.php');
      setFrames(data.frames);
    } catch (err) {
      $('dash-loading').hidden = true;
      showError(`Impossible de charger les trames enregistrées : ${err.message}`);
    }
  }

  // "Afficher les logs": fetch the capture from the frames source, store it (duplicates are ignored), show it.
  button.addEventListener('click', async () => {
    button.disabled = true;
    showError('');
    status.textContent = 'Récupération de la capture…';
    try {
      let capture;
      try {
        capture = await requestJson(root.dataset.source);
      } catch (err) {
        throw new Error(`la source de trames ne répond pas (${err.message})`);
      }
      if (!Array.isArray(capture)) throw new Error('la source de trames ne renvoie pas une liste');
      status.textContent = `Import de ${fmtNumber(capture.length)} trames…`;
      const data = await requestJson('ajax/logs.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
        body: JSON.stringify({ trames: capture }),
      });
      setFrames(data.frames);
      const parts = [`${fmtNumber(data.inserted)} nouvelle(s) trame(s)`];
      if (data.duplicates) parts.push(`${fmtNumber(data.duplicates)} déjà enregistrée(s)`);
      if (data.invalid) parts.push(`${fmtNumber(data.invalid)} invalide(s) ignorée(s)`);
      status.textContent = `${parts.join(', ')}.`;
    } catch (err) {
      status.textContent = '';
      showError(`Import impossible : ${err.message}.`);
    } finally {
      button.disabled = false;
    }
  });

  loadStored();
}
