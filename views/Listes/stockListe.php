<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard stock</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f5f7fb;--card:#fff;--muted:#6b7280;--accent:#0f4c81;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;padding:30px;background:var(--bg);font-family:Inter, 'Segoe UI', Tahoma, Verdana, sans-serif;color:#071026}
        .wrap{max-width:1100px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:52px;height:52px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#08406a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
        h1{font-size:18px;margin:0}
        .lead{color:var(--muted);font-size:13px;margin-top:4px}

        .controls{display:flex;gap:10px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:0;cursor:pointer;text-decoration:none;color:#fff;font-weight:600}
        .btn.primary{background:linear-gradient(135deg,var(--accent),#0b5b8a);box-shadow:0 8px 18px rgba(15,76,129,0.12)}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(11,18,32,0.06)}

        .card-grid{display:flex;flex-wrap:wrap;gap:18px;margin-top:22px}
        .stat-card{background:var(--card);color:#071026;padding:18px;border-radius:10px;min-width:180px;flex:1 1 180px;box-shadow:0 8px 20px rgba(12,18,25,0.04);border:1px solid rgba(11,18,32,0.03)}
        .stat-card h3{margin:0 0 8px;font-size:15px}
        .stat-card .number{font-size:26px;font-weight:700}

        <section class="table-card">
       <h3 style="margin-bottom:15px">📊 Ventes par mois</h3>
       <canvas id="ventesChart"></canvas>
       </section>

        .table-card{background:var(--card);padding:18px;border-radius:var(--radius);box-shadow:0 8px 24px rgba(12,18,25,0.04);border:1px solid rgba(11,18,32,0.03);margin-top:18px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px 10px;border-bottom:1px solid #eef2f6;text-align:left}
        th{color:var(--muted);font-weight:600;font-size:13px}

        @media (max-width:720px){
            header{flex-direction:column;align-items:flex-start}
            .card-grid{flex-direction:column}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo">GP</div>
                <div>
                    <h1>Détails du stock</h1>
                    <div class="lead">Vue d'ensemble des produits, entrées et ventes.</div>
                </div>
            </div>

            <div class="controls">
                <a class="btn ghost" href="../controllers/stockController.php?action=retour">Menu Principal</a>
                <a class="btn primary" href="../controllers/stockController.php?action=indexSt">Actualiser</a>
            </div>
        </header>

        <section class="table-card">
            <table aria-label="Liste du stock">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Nombre restant</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stocks as $stock): ?>
                    <tr>
                        <td><?= intval($stock['idSt']) ?></td>
                        <td><?= htmlspecialchars($stock['nomP']) ?></td>
                        <td><?= intval($stock['nbreRestant']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="card-grid">
            <div class="stat-card">
                <h3>📦 Produits</h3>
                <div class="number"><?= intval($totalProduits['total']) ?></div>
            </div>

            <div class="stat-card">
                <h3>📥 Entrées</h3>
                <div class="number"><?= intval($totalEntrees['total']) ?></div>
            </div>

            <div class="stat-card">
                <h3>📤 Ventes</h3>
                <div class="number"><?= intval($totalVentes['total']) ?></div>
            </div>

            <div class="stat-card">
                <h3>📦 Stock total</h3>
                <div class="number"><?= intval($totalStock['total']) ?></div>
            </div>

            <div class="stat-card">
                <h3>💰 Valeur du stock</h3>
                <div class="number"><?= htmlspecialchars(number_format($valeurStock['total'],0,' ',' ')) ?> FCFA</div>
            </div>
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

const mois = <?= json_encode($mois) ?>;
const ventes = <?= json_encode($ventes) ?>;

const ctx = document.getElementById('ventesChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: mois,
        datasets: [{
            label: 'Ventes mensuelles',
            data: ventes,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>
</body>
</html>