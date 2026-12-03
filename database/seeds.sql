USE campusdocs;

INSERT IGNORE INTO teachings (code, name, description)
VALUES
(
    'SEC-WEB',
    'Sécurité Web',
    'Etude des vulnérabilités, menaces et mécanismes de protection des applications Web.'
),
(
    'DEV-WEB',
    'Développement Web',
    'Conception et développement d applications Web.'
),
(
    'BDD',
    'Base de données',
    'Conception, administration et sécurisation des bases de données.'
),
(
    'RESEAUX',
    'Réseaux informatiques',
    'Etude des réseaux, protocoles et architectures de communication.'
),
(
    'SYSTEMES',
    'Systèmes informatiques',
    'Administration et exploitation des systèmes informatiques.'
);

SELECT id, code, name, is_active
FROM teachings
ORDER BY id;