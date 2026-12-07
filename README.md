# brico
Site de gestion atelier de bricolage

## Accès à l’application

Lors de la première installation, ouvrez `/installation` pour créer le premier compte administrateur. Ce lien n’est disponible que tant qu’aucun utilisateur n’existe.

Si la base contient déjà des comptes, attribuez le rôle administrateur à l’un d’eux depuis la console :

```bash
php bin/console app:user:promote-admin adresse@example.com
```

L’administrateur gère les comptes et tous les espaces. Les utilisateurs peuvent enregistrer les sorties et retours d’outils par scan. Le rôle « Gestionnaire d’atelier » permet également de gérer les outils, les chantiers et l’historique des mouvements.

## Scan des outils

Chaque nouvel outil reçoit un code-barres interne Code 128 au format `OUTIL-000123`. La fiche de l’outil permet d’imprimer son étiquette. Les douchettes USB qui fonctionnent comme un clavier peuvent scanner directement dans « Scanner un mouvement » ; sélectionnez une sortie ou un retour avant le scan. Une sortie passe l’outil à « Emprunté », un retour le remet « En stock ». Le système ne modifie aucune quantité et conserve l’historique avec l’utilisateur et la date.

Après mise à jour, appliquez les migrations :

```bash
php bin/console doctrine:migrations:migrate
```

## Données de démonstration

En développement ou en test, chargez les comptes et les exemples d’outils, chantiers et mouvements avec :

```bash
php bin/console app:demo:load
```

La commande est idempotente et ne remplace pas les enregistrements existants. Les comptes créés utilisent le mot de passe temporaire `BricoDemo2026!` :

| Espace | Adresse |
| --- | --- |
| Administrateur | `admin.demo@brico-stock.local` |
| Gestionnaire d’atelier | `gestionnaire.demo@brico-stock.local` |
| Consultation | `equipe.demo@brico-stock.local` |

La commande refuse de s’exécuter en production. N’utilisez pas les comptes de démonstration en production.
