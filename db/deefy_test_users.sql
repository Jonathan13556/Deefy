-- Comptes de test (à importer APRÈS deefy_db.sql) : rôle STANDARD
-- alice@deefy.test / Deefy-Alice-2026   (propriétaire des playlists 1 et 2)
-- bob@deefy.test   / Deefy-Bob-2026     (propriétaire de la playlist 3)
INSERT INTO `User` (email, passwd, role) VALUES
('alice@deefy.test', '$2y$12$uLgf/UB1iNSBDx24ByBZ4OyLiWog21e8Eg2SnGU/xq7qGzf.kC4VK', 1),
('bob@deefy.test', '$2y$12$uarexAbnt1QrkMsgSLyUmO3/922wbNZufKOWhlD7JldGJsxxZ3bh6', 1);
INSERT INTO user2playlist (id_user, id_pl)
SELECT id, 1 FROM `User` WHERE email = 'alice@deefy.test'
UNION ALL SELECT id, 2 FROM `User` WHERE email = 'alice@deefy.test'
UNION ALL SELECT id, 3 FROM `User` WHERE email = 'bob@deefy.test';
