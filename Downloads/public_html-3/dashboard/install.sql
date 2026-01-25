-- ================================================
-- INSTALLATION DE LA BASE DE DONNÉES DU DASHBOARD
-- ================================================

-- Créer la base de données (si elle n'existe pas)
-- CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE portfolio;

-- ================================================
-- TABLE: messages
-- Stocke tous les messages reçus via le formulaire de contact
-- ================================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COMMENT 'Nom de l\'expéditeur',
    email VARCHAR(255) NOT NULL COMMENT 'Email de l\'expéditeur',
    message TEXT NOT NULL COMMENT 'Contenu du message',
    is_read BOOLEAN DEFAULT 0 COMMENT '0 = non lu, 1 = lu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de réception',
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- TABLE: admins
-- Stocke les comptes administrateurs
-- ================================================
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL COMMENT 'Nom d\'utilisateur',
    password VARCHAR(255) NOT NULL COMMENT 'Mot de passe hashé',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    last_login TIMESTAMP NULL DEFAULT NULL COMMENT 'Dernière connexion',
    UNIQUE KEY unique_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================
-- INSERTION DU COMPTE ADMIN PAR DÉFAUT
-- Username: admin
-- Password: admin123
-- ================================================
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username = username;

-- ================================================
-- DONNÉES DE TEST (optionnel)
-- Quelques messages de test pour voir le dashboard en action
-- ================================================
INSERT INTO messages (name, email, message, is_read, created_at) VALUES
('Jean Dupont', 'jean.dupont@example.com', 'Bonjour, je suis intéressé par vos services de développement web. Pourriez-vous me contacter pour discuter d\'un projet ?', 0, NOW() - INTERVAL 2 HOUR),
('Marie Martin', 'marie.martin@example.com', 'Super portfolio ! J\'aimerais en savoir plus sur votre expérience en React et Node.js.', 1, NOW() - INTERVAL 5 HOUR),
('Pierre Durand', 'pierre.durand@example.com', 'Votre travail est impressionnant. Seriez-vous disponible pour une collaboration sur un projet e-commerce ?', 0, NOW() - INTERVAL 1 DAY),
('Sophie Bernard', 'sophie.bernard@example.com', 'Je cherche un développeur pour refondre le site de mon entreprise. Êtes-vous disponible pour un appel cette semaine ?', 1, NOW() - INTERVAL 2 DAY),
('Luc Petit', 'luc.petit@example.com', 'Bonjour, j\'ai vu votre portfolio et je suis très intéressé par vos compétences en design. Pouvons-nous échanger ?', 0, NOW() - INTERVAL 3 DAY)
ON DUPLICATE KEY UPDATE name = name;

-- ================================================
-- VÉRIFICATION DE L'INSTALLATION
-- ================================================
SELECT 'Installation réussie !' AS status;
SELECT 'Nombre d\'admins créés:' AS info, COUNT(*) AS count FROM admins;
SELECT 'Nombre de messages de test:' AS info, COUNT(*) AS count FROM messages;

-- ================================================
-- POUR CRÉER UN NOUVEL ADMIN
-- ================================================
-- Utilisez ce code PHP pour générer un mot de passe hashé:
-- <?php echo password_hash('votre_mot_de_passe', PASSWORD_DEFAULT); ?>
-- 
-- Puis insérez-le dans la table:
-- INSERT INTO admins (username, password) VALUES ('nouveau_admin', 'hash_généré');

-- ================================================
-- POUR RÉINITIALISER LE MOT DE PASSE ADMIN
-- ================================================
-- UPDATE admins 
-- SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
-- WHERE username = 'admin';
-- (Remet le mot de passe à: admin123)
