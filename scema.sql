CREATE TABLE IF NOT EXISTS `decisions` (
  `id`             INT            NOT NULL AUTO_INCREMENT,
  `deck_name`      VARCHAR(100)   NOT NULL DEFAULT 'one-time',
  `options`        TEXT           NOT NULL,
  `chosen_option`  VARCHAR(255)   NOT NULL DEFAULT '',
  `dice_type`      VARCHAR(10)    NOT NULL DEFAULT 'd20',
  `roll_value`     INT            NOT NULL DEFAULT 0,
  `flavor_text`    TEXT,
  `created_at`     DATETIME       NOT NULL DEFAULT NOW(),

  PRIMARY KEY (`id`),
  INDEX `idx_deck_name`  (`deck_name`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;