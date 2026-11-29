<?php

declare(strict_types=1);

const SCHEMA_VERSION = 6;

function migrate(PDO $pdo): void
{
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'mysql') {
        $pdo->exec('CREATE TABLE IF NOT EXISTS `startup_meta` (`key` VARCHAR(191) PRIMARY KEY, `value` TEXT)');
        $version = (int) ($pdo->query("SELECT `value` FROM `startup_meta` WHERE `key` = 'schema_version'")->fetchColumn() ?: 0);
    } else {
        $pdo->exec('CREATE TABLE IF NOT EXISTS startup_meta (key TEXT PRIMARY KEY, value TEXT)');
        $version = (int) ($pdo->query("SELECT value FROM startup_meta WHERE key = 'schema_version'")->fetchColumn() ?: 0);
    }
    if ($version >= SCHEMA_VERSION) {
        return;
    }
    if ($version >= 1) {
        if ($version < 2) {
            migrate_v2($pdo);
        }
        if ($version < 3) {
            migrate_v3($pdo);
        }
        if ($version < 4) {
            migrate_v4($pdo);
        }
        if ($version < 5) {
            migrate_v5($pdo);
        }
        migrate_v6($pdo);
        return;
    }

    $pdo->beginTransaction();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            role TEXT NOT NULL DEFAULT 'student',
            display_name TEXT NOT NULL,
            email TEXT UNIQUE,
            password_hash TEXT NOT NULL,
            age_band TEXT DEFAULT '7-8',
            language_level TEXT DEFAULT 'A0',
            timezone TEXT DEFAULT 'America/New_York',
            consent_status INTEGER NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS enrollments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            parent_name TEXT NOT NULL,
            parent_email TEXT NOT NULL,
            parent_phone TEXT,
            child_name TEXT NOT NULL,
            child_age TEXT NOT NULL,
            language_level TEXT NOT NULL,
            timezone TEXT NOT NULL,
            notes TEXT,
            consent INTEGER NOT NULL DEFAULT 1,
            status TEXT NOT NULL DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS courses (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            level TEXT NOT NULL DEFAULT 'A0-A1',
            age_range TEXT NOT NULL DEFAULT '7-11 yosh',
            description TEXT,
            status TEXT NOT NULL DEFAULT 'published'
        );

        CREATE TABLE IF NOT EXISTS lessons (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sequence_number INTEGER NOT NULL UNIQUE,
            title TEXT NOT NULL,
            title_en TEXT NOT NULL,
            objective TEXT NOT NULL,
            duration_min INTEGER NOT NULL DEFAULT 5,
            video_url TEXT,
            video_subtitles TEXT,
            summary TEXT,
            prerequisite_lesson_id INTEGER,
            passing_score INTEGER NOT NULL DEFAULT 80,
            status TEXT NOT NULL DEFAULT 'published'
        );

        CREATE TABLE IF NOT EXISTS vocabulary (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lesson_id INTEGER NOT NULL REFERENCES lessons(id) ON DELETE CASCADE,
            word_uz TEXT NOT NULL,
            word_en TEXT NOT NULL,
            pronunciation TEXT,
            icon TEXT NOT NULL DEFAULT '📘',
            example TEXT
        );

        CREATE TABLE IF NOT EXISTS quizzes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lesson_id INTEGER NOT NULL REFERENCES lessons(id) ON DELETE CASCADE,
            title TEXT NOT NULL,
            pass_score INTEGER NOT NULL DEFAULT 80
        );

        CREATE TABLE IF NOT EXISTS questions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            quiz_id INTEGER NOT NULL REFERENCES quizzes(id) ON DELETE CASCADE,
            prompt TEXT NOT NULL,
            prompt_en TEXT,
            options_json TEXT NOT NULL,
            correct_index INTEGER NOT NULL,
            explanation TEXT,
            order_num INTEGER NOT NULL DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS quiz_attempts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            quiz_id INTEGER NOT NULL REFERENCES quizzes(id) ON DELETE CASCADE,
            lesson_id INTEGER NOT NULL REFERENCES lessons(id) ON DELETE CASCADE,
            score INTEGER NOT NULL,
            total INTEGER NOT NULL,
            percent INTEGER NOT NULL,
            passed INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS lesson_progress (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            lesson_id INTEGER NOT NULL REFERENCES lessons(id) ON DELETE CASCADE,
            status TEXT NOT NULL DEFAULT 'locked',
            best_score INTEGER NOT NULL DEFAULT 0,
            completed_at DATETIME,
            manual_override INTEGER NOT NULL DEFAULT 0,
            UNIQUE (user_id, lesson_id)
        );

        CREATE TABLE IF NOT EXISTS badges (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            icon TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS user_badges (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            badge_code TEXT NOT NULL REFERENCES badges(code) ON DELETE CASCADE,
            earned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE (user_id, badge_code)
        );

        CREATE TABLE IF NOT EXISTS live_sessions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            starts_at DATETIME NOT NULL,
            timezone TEXT NOT NULL DEFAULT 'America/New_York (EST)',
            zoom_url TEXT NOT NULL,
            mentor_name TEXT NOT NULL DEFAULT 'Gulomov Ustoz',
            status TEXT NOT NULL DEFAULT 'scheduled'
        );
    ");

    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '1')")->execute();
    $pdo->commit();

    migrate_v2($pdo);
    migrate_v3($pdo);
    migrate_v4($pdo);
    migrate_v5($pdo);
    migrate_v6($pdo);
}

/**
 * Version 2: multi-course catalogue, reading + culture blocks, Englify-style
 * exercise types, persisted quiz details, XP/coins/streak and login throttling.
 */
function migrate_v2(PDO $pdo): void
{
    $pdo->beginTransaction();

    $addColumn = static function (string $table, string $definition) use ($pdo): void {
        $name = strtok($definition, ' ');
        $columns = array_column($pdo->query("PRAGMA table_info({$table})")->fetchAll(PDO::FETCH_ASSOC), 'name');
        if (!in_array($name, $columns, true)) {
            $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$definition}");
        }
    };

    $addColumn('courses', "subtitle TEXT");
    $addColumn('courses', "category TEXT NOT NULL DEFAULT 'language'");
    $addColumn('courses', "icon TEXT NOT NULL DEFAULT 'book-open'");
    $addColumn('courses', "theme TEXT NOT NULL DEFAULT 'lapis'");
    $addColumn('courses', "sort_order INTEGER NOT NULL DEFAULT 0");
    $addColumn('courses', "created_at DATETIME");

    $addColumn('lessons', "course_id INTEGER NOT NULL DEFAULT 1");
    $addColumn('lessons', "position INTEGER NOT NULL DEFAULT 0");
    $addColumn('lessons', "reading_uz TEXT");
    $addColumn('lessons', "reading_en TEXT");
    $addColumn('lessons', "culture_title TEXT");
    $addColumn('lessons', "culture_note TEXT");
    $addColumn('lessons', "icon TEXT NOT NULL DEFAULT 'book-open'");

    $addColumn('questions', "type TEXT NOT NULL DEFAULT 'choice'");
    $addColumn('questions', "answer_text TEXT");
    $addColumn('questions', "audio_text TEXT");

    $addColumn('quiz_attempts', "details_json TEXT");
    $addColumn('quiz_attempts', "xp_earned INTEGER NOT NULL DEFAULT 0");

    $addColumn('lesson_progress', "game_done INTEGER NOT NULL DEFAULT 0");

    $addColumn('users', "xp INTEGER NOT NULL DEFAULT 0");
    $addColumn('users', "coins INTEGER NOT NULL DEFAULT 0");
    $addColumn('users', "streak_days INTEGER NOT NULL DEFAULT 0");
    $addColumn('users', "last_active_date TEXT");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS login_attempts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ip TEXT NOT NULL,
            identifier TEXT,
            created_at INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_login_attempts_ip ON login_attempts (ip, created_at);
        CREATE INDEX IF NOT EXISTS idx_lessons_course ON lessons (course_id, position);
        CREATE INDEX IF NOT EXISTS idx_attempts_user ON quiz_attempts (user_id, lesson_id);
    ");

    // Existing lessons belong to course 1 in their old order.
    $pdo->exec("UPDATE lessons SET position = sequence_number WHERE position = 0");

    require_once __DIR__ . '/content_v2.php';
    seed_v2_content($pdo);

    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '2')")->execute();
    $pdo->commit();
}

/** Version 3: audience is everyone (kids, adults, tourists) + the travellers course. */
function migrate_v3(PDO $pdo): void
{
    $pdo->beginTransaction();
    require_once __DIR__ . '/content_v2.php';
    require_once __DIR__ . '/content_v3.php';
    seed_v3_content($pdo);
    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '3')")->execute();
    $pdo->commit();
}

/** Version 4: onboarding profile (motives, places, interests, level, daily goal) and daily activity log for statistics. */
function migrate_v4(PDO $pdo): void
{
    $pdo->beginTransaction();
    $columns = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    foreach ([
        'onboarded_at DATETIME',
        'motives_json TEXT',
        'places_json TEXT',
        'interests_json TEXT',
        'self_level TEXT',
        "daily_goal_xp INTEGER NOT NULL DEFAULT 50",
        'placement_score INTEGER',
        'last_seen_at DATETIME',
    ] as $definition) {
        if (!in_array(strtok($definition, ' '), $columns, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN {$definition}");
        }
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS activity_days (
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            day TEXT NOT NULL,
            PRIMARY KEY (user_id, day)
        );
        CREATE INDEX IF NOT EXISTS idx_activity_day ON activity_days (day);
        INSERT OR IGNORE INTO activity_days (user_id, day) SELECT user_id, date(created_at) FROM quiz_attempts;
        INSERT OR IGNORE INTO activity_days (user_id, day) SELECT id, date(created_at) FROM users WHERE created_at IS NOT NULL;
    ");
    // Old rows stored labels like "America/New_York (EST)"; keep only the zone id.
    $pdo->exec("UPDATE users SET timezone = substr(timezone, 1, instr(timezone, ' ') - 1) WHERE instr(timezone, ' ') > 0");
    $pdo->exec("UPDATE enrollments SET timezone = substr(timezone, 1, instr(timezone, ' ') - 1) WHERE instr(timezone, ' ') > 0");
    // Accounts that existed before onboarding are not forced through it as admins.
    $pdo->exec("UPDATE users SET onboarded_at = datetime('now') WHERE role = 'admin' AND onboarded_at IS NULL");
    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '4')")->execute();
    $pdo->commit();
}

/** Version 5: English versions of course and lesson texts for the English interface. */
function migrate_v5(PDO $pdo): void
{
    $pdo->beginTransaction();
    foreach (['courses' => ['title_en', 'subtitle_en', 'description_en'], 'lessons' => ['objective_en', 'summary_en', 'culture_title_en', 'culture_note_en']] as $table => $cols) {
        $existing = array_column($pdo->query("PRAGMA table_info({$table})")->fetchAll(PDO::FETCH_ASSOC), 'name');
        foreach ($cols as $col) {
            if (!in_array($col, $existing, true)) {
                $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$col} TEXT");
            }
        }
    }
    require_once __DIR__ . '/content_v5.php';
    seed_v5_content($pdo);
    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '5')")->execute();
    $pdo->commit();
}

/** Version 6: admin action journal (who changed what in the admin panel, and when; times in UTC). */
function migrate_v6(PDO $pdo): void
{
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        // MySQL commits DDL implicitly, so this step runs without a transaction; IF NOT EXISTS makes it safe to repeat.
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_actions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                action VARCHAR(40) NOT NULL,
                target_type VARCHAR(20) NOT NULL DEFAULT '',
                target_id INT NULL,
                summary VARCHAR(255) NOT NULL,
                ip VARCHAR(45) NULL,
                created_at DATETIME NOT NULL,
                KEY idx_admin_actions_created (created_at),
                KEY idx_admin_actions_user (user_id, created_at),
                CONSTRAINT fk_admin_actions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        $pdo->exec("REPLACE INTO startup_meta (`key`, `value`) VALUES ('schema_version', '6')");
        return;
    }
    $pdo->beginTransaction();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin_actions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
            action TEXT NOT NULL,
            target_type TEXT NOT NULL DEFAULT '',
            target_id INTEGER,
            summary TEXT NOT NULL,
            ip TEXT,
            created_at DATETIME NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_admin_actions_created ON admin_actions (created_at);
        CREATE INDEX IF NOT EXISTS idx_admin_actions_user ON admin_actions (user_id, created_at);
    ");
    $pdo->prepare("INSERT OR REPLACE INTO startup_meta (key, value) VALUES ('schema_version', '6')")->execute();
    $pdo->commit();
}
