# SkillNest V2

SkillNest est un petit site de cours en ligne réalisé pour apprendre PHP, MySQL et les relations entre les tables.

## Lancer le projet

1. Démarre Docker Desktop.
2. Ouvre PowerShell dans le dossier du projet.
3. Lance :

```powershell
docker compose up --build
```

4. Ouvre http://localhost:8080.

Docker crée la base et charge les exemples depuis `sql/schema.sql` et `sql/seed.sql` au premier démarrage. Pour arrêter le projet, fais `Ctrl+C`, puis `docker compose down`.

Si tu as déjà démarré une ancienne version et que tu veux recharger toutes les données de départ, `docker compose down -v` supprime aussi le volume MySQL et toutes ses données. Utilise cette commande seulement si tu acceptes de remettre la base à zéro.

## Ce que le site permet de faire

- Un visiteur voit les cours publiés, filtre par catégorie et ouvre un cours pour voir ses leçons.
- Un visiteur peut créer un compte puis se connecter.
- Un apprenant connecté peut s’inscrire une seule fois à un cours et voir ses inscriptions dans **Mes cours**.
- Un administrateur peut ajouter un cours, modifier un cours et publier un brouillon.

Pour créer un administrateur de démonstration, crée d’abord un compte sur le site. Puis lance cette commande en remplaçant l’adresse par celle du compte :

```powershell
docker compose exec db mysql -u root -proot skillnest_db -e "UPDATE users SET role_user = 'admin' WHERE email = 'ton-adresse@example.com';"
```

Déconnecte-toi puis reconnecte-toi pour que le site recharge le rôle.

## Les fichiers à connaître

- `src/index.php` : catalogue et filtre par catégorie.
- `src/cours.php` : détail du cours, ses leçons et le bouton d’inscription.
- `src/register.php` et `src/login.php` : création de compte et connexion.
- `src/mes-cours.php` : cours suivis par l’apprenant.
- `src/admin.php`, `src/ajouter-cours.php` et `src/modifier-cours.php` : pages administrateur.
- `src/config/database.php` : connexion PDO, utilisée avec `require_once`.
- `sql/schema.sql` : création des tables et contraintes.
- `sql/seed.sql` : données de démonstration.
- `sql/queries.sql` : jointures et statistiques.
- `sql/erreur.sql` : exemples de double inscription et de progression invalide.
- `sql/crud.sql` : exemples d’ajout, modification et suppression.
- `ERD/ERD_code.text` : source du diagramme relationnel; `ERD/Skillnest-v2.png` : son image.
- `docs/source-code.text` et `docs/diagramme de cas d'utilisation.png` : diagramme des trois acteurs.

## Pourquoi le nombre d’inscrits n’est pas stocké dans `courses`

Dans l’ancienne version, un champ comme `students_count` ou `nombre_inscrit` peut contenir le nombre d’apprenants. Mais il faut alors penser à le modifier à chaque inscription et désinscription. Si on l’oublie, le total devient faux.

Dans cette version, l’inscription existe une seule fois dans `enrollments`. Le nombre réel se calcule avec `COUNT(enroll_id)`. La requête qui compte les cours utilise un `LEFT JOIN`, donc un cours avec zéro inscription apparaît aussi.

## Contraintes importantes

- Une catégorie a plusieurs cours (`1:N`). Un cours a plusieurs leçons (`1:N`).
- Un apprenant peut suivre plusieurs cours et un cours peut avoir plusieurs apprenants (`N:N` via `enrollments`).
- `users.email` est unique.
- `lessons` interdit deux leçons à la même position dans un cours. Si le cours est supprimé, ses leçons le sont aussi (`ON DELETE CASCADE`).
- `enrollments` interdit une deuxième inscription du même apprenant au même cours (`UNIQUE (user_id, cours_id)`).
- Un cours qui a des inscriptions ne peut pas être supprimé (`ON DELETE RESTRICT`).
- La progression doit rester entre 0 et 100.

Le jeu de données contient un compte admin, huit comptes apprenants, trois leçons pour chacun des six premiers cours, et vingt inscriptions. Les mots de passe enregistrés dans `users` sont des empreintes, pas du texte lisible. La page de création utilise `password_hash()`.

## Vérifier les requêtes préparées

Pour tester la connexion, entre `' OR '1'='1` comme adresse e-mail. Le site doit afficher le message d’identifiants incorrects, sans ouvrir de session.

Pour tester l’identifiant du cours, ouvre une adresse de ce type :

```text
http://localhost:8080/cours.php?id=' OR '1'='1
```

La page répond que l’identifiant est invalide. Le code vérifie l’identifiant puis utilise `prepare()` et `execute()` pour lire le cours.

Tu peux enregistrer les captures de ces deux essais dans `captures/` et les montrer avec les fichiers `src/login.php` et `src/cours.php`.

## Git

L’historique du dépôt utilise des messages courts comme `feat:`. Pour continuer dans le même style, garde les changements petits et utilise `feat:` pour une fonction, `fix:` pour une correction et `docs:` pour la documentation.

## Démo des erreurs SQL

`sql/erreur.sql` contient volontairement des requêtes invalides. La double inscription déclenche l’erreur `1062` (contrainte UNIQUE). La progression `120` déclenche l’erreur `3819` (contrainte CHECK). Ces exemples se lancent manuellement et ne sont pas chargés par Docker au démarrage.

Pour afficher toutes les erreurs du fichier dans PowerShell, même après la première requête invalide :

```powershell
Get-Content .\sql\erreur.sql -Raw -Encoding UTF8 | docker compose exec -T db mysql --force -u root -proot --default-character-set=utf8mb4 skillnest_db
```
