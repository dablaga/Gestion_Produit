<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg: #f5f7fb;
            --card: #ffffff;
            --muted: #6b7280;
            --accent: #0f4c81;
            --radius: 12px;
            --glass: rgba(15,76,129,0.06);
        }
        *{box-sizing:border-box}
        body {
            margin:0;
            background:var(--bg);
            min-height:100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color:#0b1220;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            padding:40px 20px;
        }
        .wrap{
            max-width:1100px;
            margin:0 auto;
        }
        header{
            display:flex;
            align-items:center;
            gap:16px;
            margin-bottom:28px;
        }
        .brand {
            width:56px;height:56px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#08406a);
            display:flex;align-items:center;justify-content:center;color:white;font-weight:700;
            box-shadow: 0 6px 18px rgba(15,76,129,0.12);
            font-size:18px;
        }
        h1{font-size:20px;margin:0}
        p.lead{margin:6px 0 0;color:var(--muted);font-size:14px}

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:18px;
            margin-top:24px;
        }
        .card{
            background:var(--card);
            border-radius:var(--radius);
            padding:18px;
            display:flex;align-items:center;gap:12px;
            text-decoration:none;color:inherit;
            box-shadow:0 6px 20px rgba(12,18,25,0.06);
            transition:transform .18s ease,box-shadow .18s ease;
            border:1px solid rgba(11,18,32,0.03);
        }
        .card:hover{transform:translateY(-6px);box-shadow:0 14px 36px rgba(12,18,25,0.08)}
        .card .icon{width:56px;height:56px;border-radius:10px;background:var(--glass);display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--accent)}
        .card .meta{flex:1}
        .card .title{font-weight:600;margin:0 0 4px}
        .card .desc{margin:0;color:var(--muted);font-size:13px}

        .footer-note{margin-top:28px;color:var(--muted);font-size:13px;text-align:center}

        @media (max-width:480px){
            header{gap:10px}
            .brand{width:48px;height:48px;font-size:16px}
        }
    </style>
</head>

<body>
    <div class="wrap">
        <header>
            <div class="brand">GP</div>
            <div>
                <h1>Système de gestion d'une boutique</h1>
                <p class="lead">Interface simple et professionnelle pour gérer catégories, produits, commandes et ventes.</p>
            </div>
        </header>

        <main>
            <div class="grid">
                <a class="card" href="../../controllers/categorieController.php?action=indexCat" aria-label="Catégories">
                    <div class="icon">📁</div>
                    <div class="meta">
                        <div class="title">Catégories</div>
                        <div class="desc">Créer, modifier et organiser les catégories de produits.</div>
                    </div>
                </a>

                <a class="card" href="../../controllers/produitController.php?action=indexProd" aria-label="Produits">
                    <div class="icon">📦</div>
                    <div class="meta">
                        <div class="title">Produits</div>
                        <div class="desc">Gérer le catalogue produit, prix et descriptions.</div>
                    </div>
                </a>

                <a class="card" href="../../controllers/commandeController.php?action=indexComm" aria-label="Commandes">
                    <div class="icon">🧾</div>
                    <div class="meta">
                        <div class="title">Commandes</div>
                        <div class="desc">Suivre et traiter les commandes clients.</div>
                    </div>
                </a>

                <a class="card" href="../../controllers/venteController.php?action=indexVente" aria-label="Ventes">
                    <div class="icon">💳</div>
                    <div class="meta">
                        <div class="title">Ventes</div>
                        <div class="desc">Consulter l'historique des ventes et rapports.</div>
                    </div>
                </a>

                <a class="card" href="../../controllers/stockController.php?action=indexSt" aria-label="Dashboard stock">
                    <div class="icon">📊</div>
                    <div class="meta">
                        <div class="title">Dashboard</div>
                        <div class="desc">Vue d'ensemble du stock et indicateurs clés.</div>
                    </div>
                </a>
            </div>
        </main>
    </div>
</body>
</html>