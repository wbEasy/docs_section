CREATE TABLE IF NOT EXISTS `{TP}mod_docs_section` (
  `section_id`    INT        NOT NULL DEFAULT 0,
  `page_id`       INT        NOT NULL DEFAULT 0,
  `content`       LONGTEXT   NOT NULL,
  `text`          LONGTEXT   NOT NULL,
  `owner_id`      INT        NOT NULL DEFAULT 0,
  `lock_edit`     TINYINT(1) NOT NULL DEFAULT 0,
  `owner_only`    TINYINT(1) NOT NULL DEFAULT 0,
  `hide_frontend` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`section_id`)
){TABLE_ENGINE};

CREATE TABLE IF NOT EXISTS `{TP}mod_docs_section_versions` (
  `id`         INT        NOT NULL AUTO_INCREMENT,
  `section_id` INT        NOT NULL DEFAULT 0,
  `content`    LONGTEXT   NOT NULL,
  `saved_by`   INT        NOT NULL DEFAULT 0,
  `saved_at`   INT        NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `section_id` (`section_id`)
){TABLE_ENGINE};
