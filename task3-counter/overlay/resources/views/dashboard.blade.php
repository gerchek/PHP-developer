<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика посещений</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: system-ui, sans-serif; background: #f5f5f7; margin: 0; color: #111827; }
        header { background: #fff; padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        header h1 { margin: 0; font-size: 20px; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
        .card h2 { margin: 0 0 12px; font-size: 16px; color: #374151; }
        .card.full { grid-column: 1 / -1; }
        .summary { display: flex; gap: 24px; flex-wrap: wrap; }
        .stat { flex: 1; min-width: 140px; }
        .stat .num { font-size: 28px; font-weight: 700; color: #2563eb; }
        .stat .lab { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: .5px; }
        .actions { display: flex; gap: 10px; align-items: center; }
        form.logout { margin: 0; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border: 0; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; text-decoration: none; transition: background .15s, transform .05s; }
        .btn:active { transform: translateY(1px); }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-danger { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }
    </style>
</head>
<body>
<header>
    <h1>Статистика посещений</h1>
    <div class="actions">
        <a class="btn btn-primary" href="/demo" target="_blank">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            Открыть demo-страницу
        </a>
        <form class="logout" method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-danger">Выйти</button>
        </form>
    </div>
</header>

<div class="container">
    <div class="card full">
        <h2>Сводка</h2>
        <div class="summary" id="summary">Загрузка…</div>
    </div>

    <div class="card">
        <h2>Уникальные посещения по часам (последние 24 ч.)</h2>
        <canvas id="hourlyChart" height="320"></canvas>
    </div>

    <div class="card">
        <h2>Города (топ-10)</h2>
        <canvas id="citiesChart" height="220"></canvas>
    </div>
</div>

<script>
async function loadSummary() {
    const r = await fetch('/api/stats/summary');
    const d = await r.json();
    const el = document.getElementById('summary');
    el.innerHTML = `
        <div class="stat"><div class="num">${d.total}</div><div class="lab">Всего</div></div>
        <div class="stat"><div class="num">${d.unique_ips}</div><div class="lab">Уникальных IP</div></div>
        <div class="stat"><div class="num">${d.last_24h}</div><div class="lab">За 24 часа</div></div>
        <div class="stat"><div class="num">${(d.by_device.desktop || 0)}</div><div class="lab">Desktop</div></div>
        <div class="stat"><div class="num">${(d.by_device.mobile || 0)}</div><div class="lab">Mobile</div></div>
    `;
}

async function loadHourly() {
    const r = await fetch('/api/stats/hourly');
    const d = await r.json();
    new Chart(document.getElementById('hourlyChart'), {
        type: 'bar',
        data: {
            labels: d.map(x => x.hour.slice(11, 16)),
            datasets: [{
                label: 'Уникальные IP',
                data: d.map(x => x.uniques),
                backgroundColor: '#2563eb',
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    title: { display: true, text: 'Кол-во уникальных посещений' }
                },
                y: {
                    title: { display: true, text: 'Время (час)' }
                }
            },
            plugins: { legend: { display: false } }
        }
    });
}

async function loadCities() {
    const r = await fetch('/api/stats/cities');
    const d = await r.json();
    new Chart(document.getElementById('citiesChart'), {
        type: 'pie',
        data: {
            labels: d.map(x => x.city),
            datasets: [{
                data: d.map(x => x.count),
                backgroundColor: [
                    '#2563eb','#7c3aed','#db2777','#dc2626','#ea580c',
                    '#ca8a04','#16a34a','#0891b2','#475569','#9ca3af'
                ]
            }]
        }
    });
}

loadSummary();
loadHourly();
loadCities();
</script>
</body>
</html>
