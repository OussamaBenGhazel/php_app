CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','entraineur','adherent') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `activites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titre` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `jour` VARCHAR(50) NOT NULL,
  `heure` TIME NOT NULL,
  `capacite` INT NOT NULL,
  `coach_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_activite_coach` FOREIGN KEY (`coach_id`) REFERENCES `utilisateurs`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `inscriptions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `utilisateur_id` INT NOT NULL,
  `activite_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_inscription` (`utilisateur_id`, `activite_id`),
  CONSTRAINT `fk_inscription_user` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs`(`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_inscription_activity` FOREIGN KEY (`activite_id`) REFERENCES `activites`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `utilisateur_id` INT NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_token` (`token`),
  CONSTRAINT `fk_password_user` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

