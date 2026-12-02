<?php
require_once "config.php";
$token = $_GET['token'] ?? '';
if (!preg_match('/^[a-f0-9]{64}$/', $token)) { http_response_code(404); die("Ticket introuvable."); }
$stmt = $connexion->prepare("SELECT numero_ticket, nom, statut, date_validation FROM tickets WHERE token=? LIMIT 1");
$stmt->bind_param("s", $token); $stmt->execute(); $ticket=$stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$ticket || $ticket['statut'] !== 'valide') { http_response_code(404); die("Ce ticket n'est pas disponible. Vérifie auprès du restaurant que le paiement a été confirmé."); }
$numero = str_pad($ticket['numero_ticket'], 3, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ticket N°<?= e($numero) ?> | Les Délices de Naé</title><link rel="stylesheet" href="style.css"><script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script></head>
<body class="ticket-body"><main class="ticket-page"><div class="ticket-actions"><a href="index.php" class="back-link">← Site du restaurant</a><button class="button" onclick="downloadTicket()">Télécharger mon ticket (PNG)</button></div>
<article class="ticket" id="ticket">
<div class="ticket-top"><img src="assets/brunch-nae.webp" alt="Affiche du brunch"><div class="ticket-shade"></div><div class="ticket-brand"><span>LES DÉLICES DE NAÉ</span><small>RESTAURANT · AU BORD DU LAC</small></div><div class="ticket-title"><small>2e ÉDITION</small><h1>BRUNCH<br><em>DES DÉLICES DE NAÉ</em></h1></div></div>
<div class="ticket-content"><div class="ticket-label">PASS D'ADMISSION</div><div class="ticket-number">N° <?= e($numero) ?></div><h2><?= e($ticket['nom']) ?></h2><div class="ticket-divider"></div><div class="ticket-facts"><div><small>DATE</small><strong>DIMANCHE 06 DÉCEMBRE 2026</strong></div><div><small>HORAIRE</small><strong>14H À 18H</strong></div><div><small>TARIF</small><strong>10 000 FCFA</strong></div><div><small>LIEU</small><strong>AU BORD DU LAC</strong></div></div><p class="ticket-note">Un moment gourmand, convivial et raffiné !</p><div class="ticket-bottom">PRÉSENTEZ CE TICKET À L'ACCUEIL<br><small>Partage · Bonheur · Convivialité</small></div></div></article>
<p class="ticket-help">Garde cette image et présente-la à l'accueil le jour du brunch.</p></main>
<script>
function downloadTicket(){
 const el=document.getElementById('ticket');
 html2canvas(el,{scale:2,useCORS:true,backgroundColor:null}).then(canvas=>{
  const a=document.createElement('a'); a.download='Ticket-Nae-<?= e($numero) ?>.png'; a.href=canvas.toDataURL('image/png'); a.click();
 }).catch(()=>alert("Le téléchargement n'a pas fonctionné. Réessaie avec une connexion Internet."));
}
</script></body></html>