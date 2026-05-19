-- Base de données pour le projet d'animation pédagogique "Les Outils Numériques"

CREATE DATABASE IF NOT EXISTS animation_project;
USE animation_project;

-- Table des modules
CREATE TABLE IF NOT EXISTS modules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  duration_seconds INT,
  order_seq INT,
  status ENUM('draft', 'in_progress', 'completed', 'published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des animations
CREATE TABLE IF NOT EXISTS animations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  module_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  duration_seconds INT,
  order_seq INT,
  status ENUM('draft', 'in_progress', 'completed', 'published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des scènes
CREATE TABLE IF NOT EXISTS scenes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  animation_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  visual_description TEXT,
  animation_action TEXT,
  dialogue TEXT,
  duration_seconds INT,
  order_seq INT,
  status ENUM('draft', 'in_progress', 'completed', 'published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (animation_id) REFERENCES animations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des ressources (images, vidéos, fichiers audio)
CREATE TABLE IF NOT EXISTS resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  scene_id INT,
  type ENUM('image', 'video', 'audio', 'document', 'other') NOT NULL,
  title VARCHAR(255) NOT NULL,
  file_path VARCHAR(500),
  file_size INT,
  duration_seconds INT,
  status ENUM('uploaded', 'processing', 'ready', 'error') DEFAULT 'uploaded',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (scene_id) REFERENCES scenes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des commentaires et notes
CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  scene_id INT NOT NULL,
  author VARCHAR(255),
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (scene_id) REFERENCES scenes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des statistiques du projet
CREATE TABLE IF NOT EXISTS project_stats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  total_modules INT DEFAULT 0,
  total_animations INT DEFAULT 0,
  total_scenes INT DEFAULT 0,
  total_duration_seconds INT DEFAULT 0,
  completion_percentage INT DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des équipes/contributeurs
CREATE TABLE IF NOT EXISTS contributors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  role VARCHAR(100),
  color_code VARCHAR(7),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insérer les données du projet "Les Outils Numériques"
INSERT INTO modules (title, description, duration_seconds, order_seq, status) VALUES
(
  'Module 1 : Qu\'est-ce qu\'un outil numérique ?',
  'Définition des outils numériques et inventaire avec 5 cases (vignettes)',
  180,
  1,
  'in_progress'
),
(
  'Module 2 : Composition d\'un Ordinateur',
  'Exploration interne de l\'ordinateur et ses composants',
  180,
  2,
  'in_progress'
),
(
  'Module 3 : Périphériques et Autres Outils',
  'Galerie interactive des périphériques et leur fonctionnement',
  180,
  3,
  'draft'
),
(
  'Module 4 : Règles d\'Utilisation et Protection',
  'Bonnes pratiques ergonomiques et sécurité informatique',
  180,
  4,
  'draft'
);

-- Insérer les animations du Module 1
INSERT INTO animations (module_id, title, description, duration_seconds, order_seq, status) VALUES
(1, 'Animation 1 : Définition et Inventaire', 'Définition de l\'outil numérique avec inventaire en 45 secondes', 45, 1, 'in_progress'),
(1, 'Animation 2 : Matériel vs Logiciel', 'Distinction comparative entre matériel (hardware) et logiciel (software)', 45, 2, 'draft'),
(1, 'Animation 3 : Classification des Périphériques', 'Explication des périphériques d\'entrée, sortie et traitement', 45, 3, 'draft');

-- Insérer les animations du Module 2
INSERT INTO animations (module_id, title, description, duration_seconds, order_seq, status) VALUES
(2, 'Animation 1 : Composants Internes', 'Vue interne de l\'ordinateur avec tous les composants', 45, 1, 'draft'),
(2, 'Animation 2 : Carte Mère et Connexions', 'Animation de la carte mère avec connexion des composants', 45, 2, 'draft'),
(2, 'Animation 3 : HDD vs SSD', 'Comparaison animée entre disque dur et SSD', 45, 3, 'draft');

-- Insérer les scènes de la première animation du Module 1
INSERT INTO scenes (animation_id, title, visual_description, animation_action, dialogue, duration_seconds, order_seq, status) VALUES
(1, 'Case 1 : Plan large', 'Plan large sur la salle multimédia. Le Professeur au centre, l\'Élève à son poste.', 'Le Professeur lève la main pour saluer. Un titre "Module 1" apparaît en haut.', 'Professeur : "Bonjour ! Aujourd\'hui, nous allons définir l\'outil numérique."', 5, 1, 'completed'),
(1, 'Case 2 : Plan moyen', 'Plan moyen sur le Professeur devant le tableau blanc.', 'Le mot "NUMÉRIQUE" s\'écrit tout seul au tableau avec un effet d\'étincelles.', 'Professeur : "C\'est un appareil capable de créer, stocker ou transmettre des données sous forme de 0 et de 1."', 10, 2, 'completed'),
(1, 'Case 3 : Zoom ordinateur', 'Zoom sur l\'ordinateur de l\'Élève.', 'L\'unité centrale devient transparente pour montrer le processeur qui clignote.', 'Élève : "C\'est donc une machine qui réfléchit très vite aux informations qu\'on lui donne ?"', 10, 3, 'in_progress'),
(1, 'Case 4 : Plan panoramique', 'Plan panoramique rapide de la salle.', 'Les outils s\'illuminent en bleu au fur et à mesure : Ordinateur, Tablette, Vidéoprojecteur.', 'Professeur : "Exactement ! Faisons l\'inventaire : ici, nous avons les ordinateurs, les tablettes, et même le projecteur au plafond."', 10, 4, 'draft'),
(1, 'Case 5 : Gros plan', 'Gros plan sur le Professeur montrant son smartphone et le routeur.', 'Des petites icônes Wi-Fi sortent du routeur. Le Professeur sourit.', 'Professeur : "N\'oublions pas le routeur internet et les smartphones. Tous sont des outils numériques !"', 10, 5, 'draft');

-- Insérer les contributeurs
INSERT INTO contributors (name, email, role, color_code) VALUES
('Dr. Kamga', 'kamga@school.com', 'Directeur Pédagogique', '#3498db'),
('Marie Tagne', 'marie.tagne@school.com', 'Animatrice', '#e74c3c'),
('Jean Nkomo', 'jean.nkomo@school.com', 'Développeur', '#2ecc71'),
('Sophie Dibié', 'sophie.dibie@school.com', 'Designer', '#f39c12');

-- Initialiser les statistiques
INSERT INTO project_stats (total_modules, total_animations, total_scenes, total_duration_seconds, completion_percentage) VALUES
(4, 9, 5, 450, 15);

-- Index pour optimiser les requêtes
CREATE INDEX idx_module_status ON modules(status);
CREATE INDEX idx_animation_module ON animations(module_id);
CREATE INDEX idx_scene_animation ON scenes(animation_id);
CREATE INDEX idx_resource_scene ON resources(scene_id);
