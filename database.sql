-- OnRunTime (ProjetReseaux) - database schema
-- Reconstructed from the queries in the PHP code (inc/header.php, ajax/*.php, recovery.php).
-- MCD.drawio is an early draft and does not match the final code exactly.
--
-- Usage: mysql -u root -p < database.sql   (or import it from phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `onruntime` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `onruntime`;

-- Registered users (ajax/inscription.php, ajax/connexion.php, recovery.php)
CREATE TABLE IF NOT EXISTS `ort_users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `pseudo`     VARCHAR(50)  NOT NULL,
  `email`      VARCHAR(160) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` DATETIME     NOT NULL,
  `role`       VARCHAR(20)  NOT NULL DEFAULT 'abonne', -- 'abonne' or 'admin'
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pseudo` (`pseudo`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact form in the footer (handled in inc/header.php)
CREATE TABLE IF NOT EXISTS `ort_message` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `email`      VARCHAR(160) NOT NULL,
  `nom`        VARCHAR(150) NOT NULL,
  `prenom`     VARCHAR(120) NOT NULL,
  `message`    TEXT         NOT NULL,
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Network frames ("trames") stored by ajax/logs.php and read back for the dashboard charts.
-- Values come from the course's JSON frames API as-is (IPs are hex strings, date is a UNIX timestamp).
CREATE TABLE IF NOT EXISTS `ort_trams` (
  `id`                       INT(11)     NOT NULL AUTO_INCREMENT,
  `date`                     VARCHAR(20)  DEFAULT NULL,
  `version`                  VARCHAR(20)  DEFAULT NULL,
  `headerLength`             VARCHAR(20)  DEFAULT NULL,
  `service`                  VARCHAR(20)  DEFAULT NULL,
  `identification`           VARCHAR(20)  DEFAULT NULL,
  `flags_code`               VARCHAR(20)  DEFAULT NULL,
  `ttl`                      INT(11)      DEFAULT NULL,
  `protocol_name`            VARCHAR(50)  DEFAULT NULL,
  `protocol_flags_code`      VARCHAR(20)  DEFAULT NULL,
  `protocol_checksum_status` VARCHAR(20)  DEFAULT NULL,
  `protocol_checksum_code`   VARCHAR(20)  DEFAULT NULL,
  `protocol_ports_from`      VARCHAR(20)  DEFAULT NULL,
  `protocol_ports_dest`      VARCHAR(20)  DEFAULT NULL,
  `protocol_type`            VARCHAR(20)  DEFAULT NULL,
  `protocol_code`            VARCHAR(20)  DEFAULT NULL,
  `protocol_version`         VARCHAR(20)  DEFAULT NULL,
  `protocol_contentType`     VARCHAR(50)  DEFAULT NULL,
  `headerChecksum`           VARCHAR(20)  DEFAULT NULL,
  `ip_from`                  VARCHAR(20)  DEFAULT NULL,
  `ip_dest`                  VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
