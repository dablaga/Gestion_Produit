<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une commande</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f5f7fb;--card:#fff;--muted:#6b7280;--accent:#0f4c81;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;padding:30px;background:var(--bg);font-family:Inter, 'Segoe UI', Tahoma, Verdana, sans-serif;color:#071026}
        .wrap{max-width:900px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#08406a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
        h1{font-size:18px;margin:0}
        .lead{color:var(--muted);font-size:13px;margin-top:4px}

        .controls{display:flex;gap:10px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:0;cursor:pointer;text-decoration:none;color:#fff;font-weight:600}
        .btn.primary{background:linear-gradient(135deg,var(--accent),#0b5b8a);box-shadow:0 8px 18px rgba(15,76,129,0.12)}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(11,18,32,0.06)}

        .card{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:0 8px 24px rgba(10,15,25,0.04);border:1px solid rgba(11,18,32,0.03)}

        form{display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:center}
        label{font-size:14px;color:#0b1220}
        input[type="date"],input[type="number"],select{width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;background:#fff}
        .full{grid-column:1/-1}
        .form-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:8px}
        .btn-submit{padding:10px 16px;border-radius:8px;background:var(--accent);color:#fff;border:0;font-weight:700}
        .btn-cancel{background:transparent;border:1px solid rgba(11,18,32,0.06);color:var(--accent);border-radius:8px;padding:10px 12px}

        @media (max-width:720px){
            form{grid-template-columns:1fr}
            .form-actions{justify-content:flex-start}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo">GP</div>
                <div>
                    <h1>Modifier une commande</h1>
                    <div class="lead">Mettez à jour les détails de la commande.</div>
                </div>
            </div>

            <div class="controls">
                <a class="btn ghost" href="../controllers/commandeController.php?action=retour">Menu Principal</a>
                <a class="btn primary" href="../controllers/commandeController.php?action=indexComm">Liste des commandes</a>
            </div>
        </header>

        <main class="card">
            <form action="../controllers/commandeController.php?action=updateComm" method="POST">
                <input type="hidden" name="id" value="<?= intval($commande['idE']) ?>">

                <div>
                    <label for="dateC">Date commande</label>
                    <input type="date" id="dateC" name="date" value="<?= htmlspecialchars($commande['dateEntree']) ?>" required>
                </div>

                <div>
                    <label for="quantite">Quantité</label>
                    <input type="number" id="quantite" name="qte" step="1" value="<?= intval($commande['qte']) ?>" required>
                </div>

                <div class="full">
                    <label for="produit">Produit</label>
                    <select name="idP" id="produit" required>
                        <?php foreach($produits as $prod): ?>
                            <option value="<?= intval($prod['idP']) ?>" <?php if(intval($prod['idP']) === intval($commande['idP'])) echo 'selected'; ?>><?= htmlspecialchars($prod['nomP']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions full">
                    <a class="btn-cancel" href="../controllers/commandeController.php?action=indexComm">Annuler</a>
                    <button type="submit" class="btn-submit">Modifier</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>

