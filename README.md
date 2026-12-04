# Mes Tâches – Flight PHP + SQLite (projet en binôme)

## Prérequis
- PHP 8.1 ou plus (extension `pdo_sqlite`)
- Composer

## Installation et lancement
​```bash
composer install
php database/seed.php
php -S localhost:8000 -t public
​```
Chacun garde sa propre base : `storage/*.sqlite` est ignoré par Git.

Comptes de test : `admin@example.test / Admin123!`, `alice@example.test / Alice123!`, `bob@example.test / Bob123!`.
Pour travailler avant la vraie connexion : `/dev/connexion/2` (Alice), `/dev/connexion/3` (Bob). Cette route sera supprimée à la fin.

## Règles de travail
- Chaque fichier a un seul propriétaire (voir tableau). On ne modifie jamais un fichier de l'autre ni un fichier commun.
- Fichiers communs : `bootstrap.php`, `helpers.php`, `core/Auth.php`, `core/Flash.php`, `core/Csrf.php`, `JournalRepository.php`, `views/layout.php`, `routes.php`, `routes/commun.php`, `database/schema.sql`, `database/seed.php`.
- Si un fichier commun doit changer : petite pull request « commun », faite ensemble.
- Une branche et une pull request par tâche, relue par l'autre.

## Contrat : liste des URL et propriétaires
| URL | Méthode | Propriétaire |
|---|---|---|
| `/` (tableau de bord) | GET | A |
| `/inscription` | GET, POST | A |
| `/connexion` | GET, POST | A |
| `/deconnexion` | POST | A |
| `/profil` | GET, POST | A |
| `/profil/mot-de-passe` | POST | A |
| `/admin/utilisateurs` | GET | A |
| `/admin/utilisateurs/@id` | GET | A |
| `/admin/utilisateurs/@id/desactiver` | GET, POST | A |
| `/admin/utilisateurs/@id/reactiver` | POST | A |
| `/taches` | GET | B |
| `/taches/nouvelle` | GET, POST | B |
| `/taches/@id` | GET | B |
| `/taches/@id/modifier` | GET, POST | B |
| `/taches/@id/supprimer` | GET, POST | B |
| `/corbeille` | GET | B |
| `/corbeille/@id/restaurer` | POST | B |
| `/corbeille/@id/detruire` | GET, POST | B |
| `/dev/connexion/@id` (temporaire) | GET | commun |

## Contrat : paramètres de `/taches`
`q` (recherche titre et description), `statut` (a_faire / en_cours / terminee), `priorite` (1 / 2 / 3), `retard=1`, `tri`, `sens` (asc / desc), `page`.
Le tableau de bord (A) crée des liens vers ces paramètres, par exemple `/taches?retard=1`.

## Contrat : définitions
- **Tâche en retard** : `echeance` avant aujourd'hui, `statut` différent de `terminee`, et `deleted_at` vide.
- **Tâche visible** : `deleted_at` est vide.
- **Tâches par page** : B lit `Auth::user()['par_page']`, A modifie cette valeur depuis le profil.