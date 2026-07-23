# Eau-Niger3 — Gestion et Facturation de l'Eau

Application de gestion d'un service de distribution d'eau (Niger) : abonnés,
compteurs, relevés de consommation, facturation et paiements. Montants en **FCFA**,
interface en **français**.

> **Note sur ce squelette.** Le dépôt était vide et aucun cahier des charges
> n'a été fourni. Cette base de départ reprend le style de vos autres projets
> (PHP + MariaDB, MVC maison léger). Ajustez le périmètre à votre besoin réel.

## Stack

- **PHP** (>= 8.0), PDO
- **MariaDB / MySQL**
- HTML/CSS sans framework (à faire évoluer)

## Périmètre initial (modules)

| Module      | Description                                              |
|-------------|----------------------------------------------------------|
| `auth`      | Connexion / déconnexion, sessions, rôles                 |
| `abonnes`   | Fiche abonné (client du service d'eau)                   |
| `compteurs` | Compteurs rattachés aux abonnés                          |
| `releves`   | Relevés d'index (ancien / nouveau) → consommation en m³  |
| `factures`  | Génération des factures à partir des relevés             |
| `paiements` | Encaissement des factures                                |
| `tarifs`    | Grille tarifaire (prix du m³, tranches)                  |

## Installation

1. Créer la base de données et charger le schéma :
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
2. Copier la configuration et l'adapter :
   ```bash
   cp config/config.example.php config/config.php
   ```
3. Servir le dossier `public/` :
   ```bash
   php -S localhost:8000 -t public
   ```
4. Ouvrir http://localhost:8000 — compte de démonstration :
   `admin` / `admin123` (à changer immédiatement).

## Structure

```
config/     Configuration (config.php ignoré par git)
includes/   Connexion BD, auth, header/footer partagés
public/     Racine web (front controller / pages)
sql/        Schéma et données de démonstration
assets/     CSS
```
