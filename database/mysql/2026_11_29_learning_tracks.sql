-- Learning tracks from the methodology plan: travel, diaspora, ru (Russian speakers), culture.
ALTER TABLE users ADD COLUMN track VARCHAR(20) NULL AFTER language_level;
ALTER TABLE courses ADD COLUMN track VARCHAR(20) NULL AFTER category;
UPDATE courses SET track = 'diaspora' WHERE id = 1;
UPDATE courses SET track = 'culture' WHERE id = 2;
UPDATE courses SET track = 'travel' WHERE id = 3;
-- Existing learners: derive the track from their onboarding motives.
UPDATE users SET track = 'travel' WHERE role = 'student' AND track IS NULL AND motives_json LIKE '%"travel"%';
UPDATE users SET track = 'diaspora' WHERE role = 'student' AND track IS NULL AND (motives_json LIKE '%"family"%' OR motives_json LIKE '%"friends"%');
UPDATE users SET track = 'culture' WHERE role = 'student' AND track IS NULL AND motives_json LIKE '%"culture"%';
