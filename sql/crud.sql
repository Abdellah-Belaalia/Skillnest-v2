USE skillnest_db;

-- Exemples DML. Exécuter une seule fois sur les données seedées.
INSERT INTO courses (
    titre, cours_description, formateur, niveau, langue,
    duree_heure, prix, catégorie_id
) VALUES (
    'PHP et MySQL pour débutants',
    'Créer une application web dynamique avec PHP et MySQL.',
    'Salma Benali', 'débutant', 'fr', 18.00, 299.00, 2
);

-- Publier le cours brouillon 13.
SELECT cours_id, titre, etat FROM courses WHERE cours_id = 13;
UPDATE courses
SET etat = 'publie', date_publication = CURRENT_DATE
WHERE cours_id = 13 AND etat = 'brouillon';

-- Inscrire l'utilisateur 2 au cours 13.
INSERT INTO enrollments (user_id, cours_id) VALUES (2, 13);

-- Réduction de 20 % sur les cours de la catégorie 6.
SELECT cours_id, titre, prix FROM courses WHERE catégorie_id = 6;
UPDATE courses SET prix = ROUND(prix * 0.8, 2) WHERE catégorie_id = 6;

-- Suppression de l'exemple de cours 14 (échoue si une inscription le référence).
SELECT cours_id, titre FROM courses WHERE cours_id = 14;
DELETE FROM courses WHERE cours_id = 14;
