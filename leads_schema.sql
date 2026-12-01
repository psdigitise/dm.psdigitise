-- Run once in phpMyAdmin on database: psdadmin_dm
-- (process_lead.php also tries to create this table automatically if the DB user is allowed to.)
CREATE TABLE IF NOT EXISTS leads (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100)  NOT NULL,
  email       VARCHAR(150)  NOT NULL,
  phone       VARCHAR(25)   NOT NULL,
  company     VARCHAR(150)  DEFAULT NULL,
  website_url VARCHAR(255)  DEFAULT NULL,
  service     VARCHAR(150)  DEFAULT NULL,
  budget      VARCHAR(100)  DEFAULT NULL,
  goal        VARCHAR(150)  DEFAULT NULL,
  message     TEXT          DEFAULT NULL,
  form_type   VARCHAR(60)   DEFAULT NULL,
  page_url    VARCHAR(255)  DEFAULT NULL,
  ip_address  VARCHAR(45)   DEFAULT NULL,
  user_agent  VARCHAR(255)  DEFAULT NULL,
  mail_sent   TINYINT(1)    NOT NULL DEFAULT 0,
  status      ENUM('new','contacted','qualified','closed') NOT NULL DEFAULT 'new',
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_leads_created (created_at),
  KEY idx_leads_email (email),
  KEY idx_leads_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
