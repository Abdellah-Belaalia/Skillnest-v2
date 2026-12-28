USE skillnest_db;

-- Catalogue et filtres
SELECT * FROM courses;
SELECT titre, formateur, prix FROM courses;
SELECT * FROM courses WHERE etat = 'publie';
SELECT * FROM courses WHERE prix = 0;
SELECT * FROM courses WHERE niveau = 'débutant';
SELECT * FROM courses WHERE langue = 'fr';
SELECT * FROM courses
WHERE etat = 'publie' AND prix = 0 AND niveau = 'débutant' AND langue = 'fr';

-- Recherche, tri et valeurs nulles
SELECT * FROM courses WHERE prix BETWEEN 100 AND 300;
SELECT * FROM courses WHERE titre LIKE '%JavaScript%';
SELECT * FROM courses WHERE langue IN ('ar', 'en');
SELECT * FROM courses WHERE date_publication IS NOT NULL ORDER BY date_publication DESC;
SELECT * FROM courses WHERE note_cours IS NOT NULL ORDER BY note_cours DESC LIMIT 5;
SELECT DISTINCT formateur FROM courses;
SELECT * FROM courses WHERE note_cours IS NULL;

-- Statistiques simples
SELECT COUNT(*) AS cours_publies FROM courses WHERE etat = 'publie';
SELECT ROUND(AVG(prix), 2) AS prix_moyen FROM courses WHERE prix > 0;
SELECT MIN(prix) AS prix_min, MAX(prix) AS prix_max FROM courses;
SELECT COUNT(*) AS total_inscriptions FROM enrollments;

-- Chiffre d'affaires théorique : prix du cours multiplié par les inscriptions.
SELECT SUM(c.prix) AS chiffre_affaires_theorique
FROM courses c
INNER JOIN enrollments e ON e.cours_id = c.cours_id;

SELECT niveau, COUNT(*) AS nombre_cours FROM courses GROUP BY niveau;

SELECT c.formateur, COUNT(e.enroll_id) AS total_inscriptions
FROM courses c
LEFT JOIN enrollments e ON e.cours_id = c.cours_id
GROUP BY c.formateur
ORDER BY total_inscriptions DESC;

SELECT formateur, COUNT(*) AS total_cours
FROM courses
WHERE etat = 'publie'
GROUP BY formateur
HAVING COUNT(*) >= 3;

-- Requêtes relationnelles
SELECT c.cours_id, c.titre, c.niveau, c.prix, cat.nom AS categorie
FROM courses c
INNER JOIN catégories cat ON c.catégorie_id = cat.catégorie_id
WHERE c.etat = 'publie'
ORDER BY c.titre;

SELECT position, titre, duree_lecon FROM lessons WHERE cours_id = 1 ORDER BY position;

SELECT u.nom AS apprenant, c.titre AS cours, e.date_inscription, e.progression
FROM enrollments e
INNER JOIN users u ON e.user_id = u.user_id
INNER JOIN courses c ON e.cours_id = c.cours_id
WHERE u.email = 'amina@skillnest.ma'
ORDER BY e.date_inscription DESC;

SELECT c.cours_id, c.titre, COUNT(e.enroll_id) AS nb_inscrits
FROM courses c
LEFT JOIN enrollments e ON e.cours_id = c.cours_id
GROUP BY c.cours_id, c.titre
ORDER BY nb_inscrits DESC, c.cours_id;

SELECT c.cours_id, c.titre, COALESCE(SUM(l.duree_lecon), 0) AS duree_totale_minutes
FROM courses c
LEFT JOIN lessons l ON l.cours_id = c.cours_id
GROUP BY c.cours_id, c.titre
ORDER BY duree_totale_minutes DESC;

SELECT u.user_id, u.nom, COUNT(e.enroll_id) AS nb_cours
FROM users u
INNER JOIN enrollments e ON e.user_id = u.user_id
GROUP BY u.user_id, u.nom
HAVING COUNT(e.enroll_id) >= 2
ORDER BY nb_cours DESC;
