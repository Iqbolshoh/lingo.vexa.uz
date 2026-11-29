-- Pilot programme: groups with recorded consent, lesson feedback, Premium interest (no payment).
ALTER TABLE users
    ADD COLUMN pilot_group VARCHAR(20) NULL AFTER track,
    ADD COLUMN consent_by VARCHAR(10) NULL AFTER consent_status,
    ADD COLUMN consent_at DATETIME NULL AFTER consent_by;

CREATE TABLE IF NOT EXISTS lesson_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment VARCHAR(500) NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uq_feedback_user_lesson (user_id, lesson_id),
    KEY idx_feedback_lesson (lesson_id),
    CONSTRAINT fk_feedback_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_feedback_lesson FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS premium_interest (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    plan VARCHAR(20) NOT NULL,
    source VARCHAR(40) NULL,
    created_at DATETIME NOT NULL,
    KEY idx_premium_plan (plan),
    CONSTRAINT fk_premium_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
