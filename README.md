# Les Délices de Naé — Billetterie numérique

## Fonctionnement
1. Le client paie par Wave ou Orange Money en dehors du site.
2. L'organisateur se connecte à `login.php`.
3. Il enregistre le nom et le téléphone du client dans l'espace admin.
4. Le dossier apparaît « En attente ».
5. Après vérification réelle du paiement, l'organisateur clique sur « Confirmer paiement ».
6. Le lien individuel du ticket devient disponible. Il peut être copié et envoyé au client sur WhatsApp.
7. Le client ouvre le lien et télécharge son ticket en PNG.

## Installation WampServer
1. Copier le dossier `billetterie_nae` dans `C:\wamp64\www\`.
2. Démarrer WampServer et attendre l'icône verte.
3. Ouvrir MySQL Console et exécuter le contenu de `schema.sql` (copier-coller les commandes SQL).
   La base et la table sont créées par le script.
Attention : `schema.sql` supprime puis recrée l'ancienne table `tickets`. À exécuter maintenant uniquement si elle ne contient que les données de test.
4. Ouvrir `config.php` et vérifier les paramètres MySQL. Par défaut Wamp utilise souvent `root` avec mot de passe vide.
5. Visiter `http://localhost/billetterie_nae/`.

## Connexion admin locale
- Adresse : `http://localhost/billetterie_nae/login.php`
- Identifiant : `admin`
- Mot de passe initial : `Nae2026!Change`

IMPORTANT : changer impérativement `ADMIN_PASSWORD` dans `config.php` avant de publier le site en ligne. Utiliser un mot de passe fort et ne jamais publier `config.php` avec les identifiants réels dans un dépôt GitHub public.

## Hébergement et GitHub
GitHub sert à versionner le code, mais GitHub Pages ne peut pas exécuter PHP/MySQL. Pour rendre le site accessible sur Internet, il faut un hébergeur web compatible PHP + MySQL. Ne pas utiliser les vraies données clients pendant les tests locaux.

## Sécurité et limites
- Les tickets ne sont accessibles que si le statut est `valide`.
- Chaque ticket possède un jeton aléatoire difficile à deviner.
- L'application ne vérifie pas automatiquement les paiements Wave/Orange Money : la confirmation est manuelle, comme convenu.
- Le bouton PNG utilise html2canvas depuis un CDN et nécessite une connexion Internet au moment du téléchargement.
- Avant un usage réel, configurer HTTPS, changer le mot de passe administrateur, faire une sauvegarde SQL et tester le site sur l'hébergement.
