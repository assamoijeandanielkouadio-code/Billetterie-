<?php
require_once "config.php";
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nom = trim($_POST['nom'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    if ($nom === '' || $tel === '') {
        $message = "Renseigne le nom et le téléphone.";
    } else {
        $token = bin2hex(random_bytes(32));
        $stmt = $connexion->prepare("INSERT INTO tickets (nom, telephone, token, statut) VALUES (?, ?, ?, 'en_attente')");
        $stmt->bind_param("sss", $nom, $tel, $token);
        if ($stmt->execute()) $message = "Client enregistré. Confirme son paiement dans la liste ci-dessous.";
        else $message = "Erreur : impossible d'enregistrer ce client.";
        $stmt->close();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider'])) {
    $id = (int)$_POST['valider'];
    $stmt = $connexion->prepare("UPDATE tickets SET statut='valide', date_validation=NOW() WHERE numero_ticket=? AND statut='en_attente'");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();
    $message = "Paiement confirmé. Le lien du ticket est maintenant disponible.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
    $id = (int)$_POST['annuler'];
    $stmt = $connexion->prepare("UPDATE tickets SET statut='annule' WHERE numero_ticket=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();
    $message = "Ticket annulé.";
}
$list = $connexion->query("SELECT numero_ticket, nom, telephone, token, statut, date_creation FROM tickets ORDER BY numero_ticket DESC");
$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administration | Naé</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php">LES DÉLICES <span>DE NAÉ</span></a><a class="admin-link" href="logout.php">Déconnexion</a></header>
<main class="admin-wrap"><div class="page-heading"><span class="eyebrow">TABLEAU DE BORD</span><h1>Gestion des réservations</h1><p>Enregistre le client après réception du paiement, puis valide le paiement pour créer son lien personnel.</p></div>
<?php if ($message): ?><div class="alert"><?= e($message) ?></div><?php endif; ?>
<section class="panel"><h2>Ajouter un client</h2><form method="post" class="client-form">
<label>Nom complet<input name="nom" maxlength="100" required placeholder="Ex. : Awa Koné"></label>
<label>Téléphone WhatsApp<input name="telephone" maxlength="30" required placeholder="Ex. : 07 00 00 00 00"></label>
<button class="button" type="submit" name="ajouter" value="1">Enregistrer le client</button></form>
<p class="muted small">L'enregistrement crée un dossier en attente. Le ticket n'est accessible qu'après confirmation manuelle du paiement.</p></section>
<section class="panel"><h2>Liste des clients</h2><div class="table-scroll"><table><thead><tr><th>N°</th><th>Client</th><th>Téléphone</th><th>État</th><th>Action / lien</th></tr></thead><tbody>
<?php if ($list && $list->num_rows): while($row=$list->fetch_assoc()): ?>
<tr><td><strong><?= str_pad($row['numero_ticket'],3,'0',STR_PAD_LEFT) ?></strong></td><td><?= e($row['nom']) ?></td><td><?= e($row['telephone']) ?></td><td><span class="badge <?= e($row['statut']) ?>"><?= $row['statut']==='valide'?'Payé / validé':($row['statut']==='annule'?'Annulé':'En attente') ?></span></td><td class="actions">
<?php if ($row['statut']==='en_attente'): ?><form method="post"><button class="button small-button" name="valider" value="<?= (int)$row['numero_ticket'] ?>">Confirmer paiement</button></form>
<?php elseif ($row['statut']==='valide'): $link=$baseUrl.'/ticket.php?token='.$row['token']; ?><a class="copy-link" href="<?= e($link) ?>" target="_blank">Ouvrir le ticket</a><button class="copy-button" type="button" onclick="navigator.clipboard.writeText(<?= e(json_encode($link)) ?>).then(()=>alert('Lien copié !'))">Copier le lien</button><?php endif; ?>
<?php if ($row['statut']!=='annule'): ?><form method="post" onsubmit="return confirm('Annuler ce ticket ?')"><button class="text-button" name="annuler" value="<?= (int)$row['numero_ticket'] ?>">Annuler</button></form><?php endif; ?>
</td></tr>
<?php endwhile; else: ?><tr><td colspan="5">Aucun client enregistré pour le moment.</td></tr><?php endif; ?>
</tbody></table></div></section></main><footer>Administration privée · Les Délices de Naé</footer></body></html>