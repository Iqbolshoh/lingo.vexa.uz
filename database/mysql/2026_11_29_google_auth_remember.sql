-- Google sign-in and persistent "remember me" devices (2026-11-29).
ALTER TABLE users
    ADD COLUMN google_id VARCHAR(64) NULL UNIQUE AFTER password_hash,
    ADD COLUMN avatar_url VARCHAR(500) NULL AFTER google_id,
    ADD COLUMN email_verified_at DATETIME NULL AFTER avatar_url;

CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector CHAR(24) NOT NULL UNIQUE,
    validator_hash CHAR(64) NOT NULL,
    user_agent VARCHAR(255) NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    last_used_at DATETIME NOT NULL,
    KEY idx_remember_user (user_id),
    CONSTRAINT fk_remember_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
