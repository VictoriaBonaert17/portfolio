-- Ce fichier est rechargé automatiquement dès que tu le modifies.
-- Les messages reçus par le formulaire sont conservés.
DROP TABLE IF EXISTS projet;
CREATE TABLE projet (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    titre        TEXT NOT NULL,
    resume       TEXT NOT NULL,
    description  TEXT NOT NULL,
    technologies TEXT NOT NULL,
    contexte     TEXT NOT NULL DEFAULT '',
    mon_role     TEXT NOT NULL DEFAULT '',
    appris       TEXT NOT NULL DEFAULT '',
    images       TEXT NOT NULL DEFAULT '',  -- fichiers de public/img/projets/, un par ligne
    liens        TEXT NOT NULL DEFAULT ''   -- « Texte | adresse », un par ligne
);

CREATE TABLE IF NOT EXISTS message (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    nom      TEXT NOT NULL,
    email    TEXT NOT NULL,
    contenu  TEXT NOT NULL,
    envoye_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Une apostrophe s'écrit '' dans un texte SQL
INSERT INTO projet (titre, resume, description, technologies, contexte, mon_role, appris, images, liens) VALUES
('Application web en équipe',
 'Projet de 2e année mené à 6 avec la méthode Scrum.',
 'Développement d''une application web dans le cadre d''un projet à l''IUT de Bayonne.',
 'PHP, HTML, CSS',
 '2026-2027, équipe de 6, méthode agile Scrum.',
 'Développeuse.', '', '', ''),
('Ptera Surf',
 'Nuit de l''Info 2026, en équipe de 12 : j''ai réalisé Inspecteur Bit.',
 '',
 'MVC',
 'Réalisé pendant la Nuit de l''Info 2026, en équipe de 12.',
 'J''ai réalisé Inspecteur Bit, en architecture MVC.',
 '', '',
 'Visiter le site | https://pterabyte.alwaysdata.net/'),
('Village Numérique Résistant',
 'Nuit de l''Info 2025 : un site sur le numérique libre et durable.',
 'Un site qui présente la démarche NIRD (Numérique Inclusif, Responsable, Durable) et des alternatives libres, avec un quiz et un annuaire filtrable.',
 'HTML, CSS, JavaScript',
 'Réalisé pendant la Nuit de l''Info 2025.',
 '', '',
 'ndi.png',
 'Visiter le site | docs/ndi/accueil.html'),
('Site web',
 'Un site développé en 1re année de BUT.',
 'Développement d''un site web à l''IUT de Bayonne.',
 'JavaScript, HTML, CSS',
 '2025-2026, 1re année de BUT Informatique.',
 'Développeuse.', '', '', ''),
('Portfolio MVC',
 'Mon site personnel, en PHP sans framework.',
 'Un portfolio organisé en MVC : routeur, contrôleurs, modèles et vues séparés, avec une base SQLite.',
 'PHP, SQLite, CSS, JavaScript',
 '', '', '', '', '');
