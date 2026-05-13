# GovernoGo - Application web de gestion des transports en Tunisie

GovernoGo est une application web (PHP, HTML, CSS, JavaScript) pour la reservation de trajets de bus en Tunisie.

## Fonctionnalites principales

- Accueil avec formulaire de recherche de trajet (ville source, destination, date, heure)
- Pages d'authentification (login, signup, mot de passe oublie)
- Page de paiement
- Page de confirmation (thank-you page)
- Catalogue de produits/pages additionnelles

## Technologies

- PHP
- HTML / CSS
- JavaScript
- jQuery
- Nicepage assets

## Structure du projet

- `index.php` : point d'entree principal
- `Accueil.php` + `Accueil.css` : page d'accueil
- `Page-2.php` + `Page-2.css` : page de resultat / etape suivante
- `login.php`, `signup.php`, `forgetpassword.php` : authentification
- `payement.php` : paiement
- `thank-you-page.php` : confirmation
- `products/` : pages produits
- `images/` : ressources image
- `intlTelInput/` : librairie de saisie telephone

## Lancer le projet en local

### Option 1: avec PHP integre

1. Ouvrir un terminal a la racine du projet.
2. Lancer:

```bash
php -S localhost:8000
```

3. Ouvrir dans le navigateur:

```text
http://localhost:8000/index.php
```

### Option 2: avec XAMPP / WAMP

1. Copier le projet dans le dossier serveur web (`htdocs` pour XAMPP).
2. Demarrer Apache.
3. Ouvrir l'URL correspondante, par exemple:

```text
http://localhost/application-web-de-gestions-des-transport-en-tunisie---governogo/index.php
```

## Notes

- Le projet contient des pages exportees avec Nicepage.
- Verifier les liens internes `.html` / `.php` selon votre environnement.

## Auteur

Projet GovernoGo.
