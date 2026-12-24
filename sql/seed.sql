-- day 3
-- ----------------------------------------------
-- Insérer 6 catégories
-- ----------------------------------------------
SET
    NAMES utf8mb4;

USE skillnest_db;

INSERT INTO
    catégories (nom, description_catégorie)
VALUES
    (
        'Web Development',
        'Front-end, back-end and full-stack web technologies.'
    ),
    (
        'Data',
        'SQL, analytics, Python and machine learning.'
    ),
    (
        'Design',
        'UI, UX, prototyping and visual design.'
    ),
    (
        'Marketing',
        'Digital marketing, SEO, social media and advertising.'
    ),
    (
        'Languages',
        'Professional and everyday language learning.'
    ),
    (
        'Cybersecurity',
        'Security basics, networks and ethical hacking.'
    );

-- -- ----------------------------------------------
-- -- Insérer 25 25 cours
-- -- ----------------------------------------------
INSERT INTO
    courses (
        titre,
        cours_description,
        formateur,
        niveau,
        langue,
        duree_heure,
        prix,
        note_cours,
        etat,
        date_publication,
        catégorie_id
    )
VALUES
    (
        'Initiation au HTML et CSS',
        'Construire sa premiere page web responsive de A a Z.',
        'Salma Benali',
        'débutant',
        'fr',
        12.00,
        0.00,
        4.6,
        'publie',
        '2026-07-03',
        1
    ),
    (
        'JavaScript pour debutants',
        'Variables, fonctions, DOM et evenements pour bien demarrer.',
        'Youssef El Idrissi',
        'debutant',
        'fr',
        20.0,
        299.00,
        4.7,
        'publie',
        '2026-07-03',
        1
    ),
    (
        'React: Build Modern Interfaces',
        'Components, hooks and state management with real projects.',
        'Youssef El Idrissi',
        'intermediaire',
        'en',
        25.5,
        449.00,
        4.5,
        'publie',
        '2026-09-10',
        1
    ),
    (
        'Node.js and REST APIs',
        'Design and secure a REST API with Express and MySQL.',
        'Omar Tazi',
        'avance',
        'en',
        30.0,
        549.00,
        4.4,
        'publie',
        '2026-10-05',
        1
    ),
    (
        'Web Basics in Arabic',
        'HTML, CSS and JavaScript fundamentals, taught in Arabic.',
        'Youssef El Idrissi',
        'debutant',
        'ar',
        15.0,
        0.00,
        4.3,
        'publie',
        '2026-08-12',
        1
    ),
    (
        'SQL et analyse de donnees',
        'Ecrire des requetes SELECT, JOIN et GROUP BY sur des cas reels.',
        'Reda Alaoui',
        'debutant',
        'fr',
        14.0,
        0.00,
        4.8,
        'publie',
        '2026-06-28',
        2
    ),
    (
        'Python for Data Analysis',
        'Pandas, NumPy and visualization on real datasets.',
        'Nadia Berrada',
        'intermediaire',
        'en',
        28.0,
        499.00,
        4.6,
        'publie',
        '2026-08-20',
        2
    ),
    (
        'Machine Learning in Practice',
        'Train, evaluate and deploy your first predictive models.',
        'Nadia Berrada',
        'avance',
        'en',
        35.0,
        649.00,
        4.5,
        'publie',
        '2026-11-02',
        2
    ),
    (
        'Excel Data Analysis in Arabic',
        'Pivot tables, formulas and dashboards, taught in Arabic.',
        'Reda Alaoui',
        'intermediaire',
        'ar',
        10.0,
        199.00,
        4.2,
        'publie',
        '2026-09-25',
        2
    ),
    (
        'Principes du design UI',
        'Couleurs, typographie et grilles pour des interfaces claires.',
        'Khadija Amrani',
        'debutant',
        'fr',
        10.0,
        249.00,
        4.5,
        'publie',
        '2026-07-18',
        3
    ),
    (
        'Figma pour le prototypage',
        'Creer des maquettes interactives et un design system.',
        'Khadija Amrani',
        'intermediaire',
        'fr',
        16.0,
        349.00,
        4.6,
        'publie',
        '2026-10-14',
        3
    ),
    (
        'UX Research Methods',
        'Interviews, usability tests and turning insights into decisions.',
        'Khadija Amrani',
        'avance',
        'en',
        18.0,
        449.00,
        DEFAULT,
        'publie',
        '2026-12-01',
        3
    ),
    (
        'Introduction to Motion Design',
        'Animate interfaces and logos with simple, reusable techniques.',
        'Salma Benali',
        'intermediaire',
        'en',
        12.0,
        399.00,
        DEFAULT,
        0,
        'brouillon',
        DEFAULT,
        3
    ),
    (
        'Marketing digital pour debutants',
        'Strategie, reseaux sociaux et publicite en ligne.',
        'Hamza Lahlou',
        'debutant',
        'fr',
        12.0,
        0.00,
        4.4,
        'publie',
        '2026-07-27',
        4
    ),
    (
        'SEO Fundamentals',
        'Keyword research, on-page SEO and link building basics.',
        'Hamza Lahlou',
        'intermediaire',
        'en',
        14.0,
        299.00,
        4.3,
        'publie',
        '2026-09-03',
        4
    ),
    (
        'Social Media Marketing in Arabic',
        'Plan content and grow audiences on social platforms, in Arabic.',
        'Hamza Lahlou',
        'debutant',
        'ar',
        11.0,
        199.00,
        4.1,
        'publie',
        '2026-10-21',
        4
    ),
    (
        'Publicite en ligne avancee',
        'Optimiser des campagnes Google Ads et Meta Ads.',
        'Hamza Lahlou',
        'avance',
        'fr',
        20.0,
        499.00,
        DEFAULT,
        0,
        'brouillon',
        NULL,
        4
    ),
    (
        'Anglais professionnel',
        'Vocabulaire et communication pour le monde du travail.',
        'Imane Chraibi',
        'intermediaire',
        'fr',
        24.0,
        299.00,
        4.5,
        'publie',
        '2026-08-05',
        5
    ),
    (
        'French for Business',
        'Write emails and run meetings in professional French.',
        'Imane Chraibi',
        'debutant',
        'en',
        16.0,
        349.00,
        4.2,
        'publie',
        '2026-09-17',
        5
    ),
    (
        'Business Arabic',
        'Formal Arabic for the workplace, taught in Arabic.',
        'Imane Chraibi',
        'intermediaire',
        'ar',
        15.0,
        299.00,
        NULL,
        'brouillon',
        NULL,
        5
    ),
    (
        'Spanish Quick Start',
        'Greetings, travel and everyday phrases to get by in Spanish.',
        'Imane Chraibi',
        'debutant',
        'en',
        8.0,
        0.00,
        4.0,
        'publie',
        '2026-11-12',
        5
    ),
    (
        'Cybersecurite pour tous',
        'Mots de passe, phishing et bonnes pratiques au quotidien.',
        'Omar Tazi',
        'debutant',
        'fr',
        8.0,
        199.00,
        4.5,
        'publie',
        '2026-08-30',
        6
    ),
    (
        'Network Security Fundamentals',
        'Firewalls, VPNs and securing small networks.',
        'Omar Tazi',
        'intermediaire',
        'en',
        22.0,
        449.00,
        4.3,
        'publie',
        '2026-10-28',
        6
    ),
    (
        'Ethical Hacking Bootcamp',
        'Penetration testing methodology with hands-on labs.',
        'Reda Alaoui',
        'avance',
        'en',
        40.0,
        699.00,
        NULL,
        'brouillon',
        NULL,
        6
    ),
    (
        'Secure Coding Practices',
        'Avoid the most common vulnerabilities when writing web code.',
        'Reda Alaoui',
        'avance',
        'en',
        18.0,
        549.00,
        4.4,
        'publie',
        '2026-11-24',
        6
    );

-- Jour 2
INSERT INTO
    users (nom, email, password_hash, role_user)
VALUES
    (
        'Admin SkillNest',
        'admin@skillnest.ma',
        '$2y$10$IM72uOZJF83aDObmPKapruDg6KeVZ5KPEulFBIIUYhMxjZ6R0g182',
        'admin'
    );

INSERT INTO
    users (nom, email, password_hash)
VALUES
    (
        'Amina Benali',
        'amina@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Youssef Elami',
        'youssef@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Salma Idrissi',
        'salma@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Karim Tazi',
        'karim@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Nadia Berrada',
        'nadia@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Omar Chraibi',
        'omar@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Imane Alaoui',
        'imane@skillnest.ma',
        '$2y$10$EqEDDj6DxshkJJ4oMEye6eLpoOktKXgh7bYGUpA2OK1mOLbBQvGwe'
    ),
    (
        'Mehdi Fassi',
        'mehdi@skillnest.ma',
        ' $2y$10$IM72uOZJF83aDObmPKapruDg6KeVZ5KPEulFBIIUYhMxjZ6R0g182'
    );

INSERT INTO
    lessons (cours_id, titre, position, duree_lecon)
VALUES
    (1, 'Introduction et objectifs', 1, 15),
    (1, 'Bases fondamentales', 2, 30),
    (1, 'Projet pratique', 3, 45),
    (2, 'Découverte de l''outil', 1, 20),
    (2, 'Concepts intermédiaires', 2, 35),
    (2, 'Cas concret', 3, 40),
    (3, 'Installation et setup', 1, 15),
    (3, 'Premiers exercices', 2, 30),
    (3, 'Mise en production', 3, 25),
    (4, 'Comprendre la structure', 1, 20),
    (4, 'Bonnes pratiques', 2, 30),
    (4, 'Atelier final', 3, 50),
    (5, 'Présentation du module', 1, 10),
    (5, 'Techniques avancées', 2, 40),
    (5, 'Évaluation pratique', 3, 30),
    (6, 'Démarrage rapide', 1, 15),
    (6, 'Fonctionnalités clés', 2, 35),
    (6, 'Synthèse et quiz', 3, 20);

INSERT INTO
    enrollments (user_id, cours_id, progression)
VALUES
    (2, 1, 100),
    (2, 2, 60),
    (2, 3, 20),
    (2, 4, 0),
    (3, 1, 80),
    (3, 2, 40),
    (3, 5, 10),
    (4, 1, 50),
    (4, 3, 30),
    (4, 6, 0),
    (5, 2, 100),
    (5, 4, 75),
    (5, 5, 25),
    (6, 3, 90),
    (6, 6, 45),
    (7, 4, 10),
    (7, 5, 0),
    (8, 1, 20),
    (9, 2, 0),
    (9, 6, 15);