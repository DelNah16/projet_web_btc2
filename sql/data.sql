-- ==================== DONNÉES DE TEST REVIEWEO ====================
-- Utilisateurs avec rôles textuels
-- Mots de passe générés avec password_hash('password123', PASSWORD_BCRYPT)

INSERT INTO user (pseudo, email, password, role, bio, is_active) VALUES
('AdminMan', 'admin@example.com', '$2y$10$jM3vEAyM.imwXvzgZwEv2eoNVvSZsuP04Tip11wlYPWzoZew9tfXO', 'admin', 'Administrateur du site', 1),
('AlexCritics', 'alex@example.com', '$2y$10$ICoLe5Q3oMccbUKUe5ne4OVPjVfOqyYHwUJQmmoMJI1obr9G4wbWq', 'critic', 'Expert en films de science-fiction', 1),
('JeanUser', 'jean@example.com', '$2y$10$HlGFg94taLIPdTyaS8EFH.Qz/5Wb6MsLhrNc4v5pAAG9QzKyA1ZBS', 'user', 'Amoureux du cinéma classique', 1);

-- Catégories de films
INSERT INTO categorie (nom) VALUES
('Action'),
('Drame'),
('Science-Fiction'),
('Comédie'),
('Thriller'),
('Aventure'),
('Fantasy'),
('Horreur'),
('Animation'),
('Biographie');

-- Critiques de test (créées par AlexCritics - id 2)
INSERT INTO critique (titre, contenu, note, id_user, is_pinned, is_moderated) VALUES
('Dune - Une épopée cinématographique', 'Dune de Denis Villeneuve est une adaptation magistrale du roman de Frank Herbert. Les visuels sont époustouflants, la musique immersive, et l\'atmosphere du désert du Caladan captive... Un véritable chef-d\'oeuvre du science-fiction.', 9, 2, 1, 1),
('Oppenheimer - L\'homme qui a changé le monde', 'Christopher Nolan livre son meilleur film avec une biographie intrigante d\'Oppenheimer. Cillian Murphy est extraordinaire, et la narration non-linéaire crée une tension psychologique remarquable.', 10, 2, 1, 1),
('Avatar 2 - Retour en Pandora', 'Avatar : The Way of Water est une merveille technologique avec des effets visuels révolutionnaires. L\'histoire reste simple, mais l\'immersion est totale. Un film à voir absolument au cinéma.', 8, 2, 0, 1);

-- Associations critique-catégorie
INSERT INTO critique_categorie (id_critique, id_categorie) VALUES
(1, 3),  -- Dune - Science-Fiction
(1, 6),  -- Dune - Aventure
(2, 10), -- Oppenheimer - Biographie
(2, 2),  -- Oppenheimer - Drame
(2, 5),  -- Oppenheimer - Thriller
(3, 3),  -- Avatar 2 - Science-Fiction
(3, 6),  -- Avatar 2 - Aventure
(3, 1);  -- Avatar 2 - Action
