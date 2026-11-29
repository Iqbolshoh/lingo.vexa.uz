-- Pre-test / post-test per course: same questions before the first and after the last lesson.
CREATE TABLE IF NOT EXISTS course_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    kind VARCHAR(10) NOT NULL,
    score INT NOT NULL,
    correct INT NOT NULL,
    total INT NOT NULL,
    answers_json TEXT NULL,
    created_at DATETIME NOT NULL,
    KEY idx_course_tests_user (user_id, course_id, kind),
    KEY idx_course_tests_course (course_id, kind),
    CONSTRAINT fk_course_tests_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_course_tests_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
