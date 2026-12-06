-- OnRunTime (ProjetReseaux) - database schema (MySQL 8 / MariaDB 10.6+)
-- Run it on an empty database, e.g. `onruntime` (bin/reset-demo.php does it for you).
-- MCD.drawio is an early draft and does not match the final tables.

-- Registered users (ajax/inscription.php, ajax/connexion.php, recovery.php)
CREATE TABLE IF NOT EXISTS `ort_users` (
  `id`               INT(11)      NOT NULL AUTO_INCREMENT,
  `pseudo`           VARCHAR(50)  NOT NULL,
  `email`            VARCHAR(160) NOT NULL,
  `password`         VARCHAR(255) NOT NULL,
  `reset_token_hash` CHAR(64)     DEFAULT NULL, -- SHA-256 of the single-use reset token
  `reset_expires_at` DATETIME     DEFAULT NULL,
  `created_at`       DATETIME     NOT NULL,
  `role`             VARCHAR(20)  NOT NULL DEFAULT 'abonne', -- 'abonne' or 'admin'
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pseudo` (`pseudo`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact form in the footer (inc/contact.php)
CREATE TABLE IF NOT EXISTS `ort_message` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `email`      VARCHAR(160) NOT NULL,
  `nom`        VARCHAR(150) NOT NULL,
  `prenom`     VARCHAR(120) NOT NULL,
  `message`    TEXT         NOT NULL,
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Network frames ("trames") imported by ajax/logs.php and read back for the dashboard.
-- Values are stored as they come from the frames JSON (IPs are hex strings, date is a UNIX timestamp).
-- frame_hash (SHA-1 of the frame) makes a second import of the same frame a no-op.
CREATE TABLE IF NOT EXISTS `ort_trams` (
  `id`                       INT(11)      NOT NULL AUTO_INCREMENT,
  `frame_hash`               CHAR(40)     NOT NULL,
  `date`                     INT UNSIGNED NOT NULL,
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_frame` (`frame_hash`),
  KEY `idx_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attempts counted for rate limiting (login, sign-up, password reset, contact form)
CREATE TABLE IF NOT EXISTS `ort_rate_limit` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `action`     VARCHAR(20) NOT NULL,
  `key_hash`   CHAR(64)    NOT NULL,
  `created_at` DATETIME    NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lookup` (`action`, `key_hash`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
