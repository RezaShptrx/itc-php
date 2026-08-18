<?php
// config.php - Global settings & session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =========================================================================
// DATABASE CONFIGURATION (MySQL / MariaDB)
// =========================================================================
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'itc_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_CHARSET', 'utf8mb4');

/**
 * Helper function to create a PDO Database Connection
 * Usage: $pdo = get_db_connection();
 */
function get_db_connection() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            return null;
        }
    }
    return $pdo;
}

// API Backend Base URL (NestJS)
define('API_BASE_URL', 'http://localhost:3000');

// =========================================================================
// DATABASE HELPER FUNCTIONS (MySQL PDO Operations)
// =========================================================================

function db_get_users() {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT id, name, email, role, class, division, status, phone FROM users ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return $_SESSION['users'] ?? [];
}

function db_get_user_by_email($email) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1");
            $stmt->execute(['email' => $email]);
            return $stmt->fetch() ?: null;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    foreach ($_SESSION['users'] ?? [] as $u) {
        if (strtolower($u['email']) === strtolower($email)) return $u;
    }
    return null;
}

function db_get_user_by_id($id) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch() ?: null;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    foreach ($_SESSION['users'] ?? [] as $u) {
        if ((string)$u['id'] === (string)$id) return $u;
    }
    return null;
}

function db_get_registration_by_email($email) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM registrations WHERE LOWER(email) = LOWER(:email) ORDER BY id DESC LIMIT 1");
            $stmt->execute(['email' => $email]);
            return $stmt->fetch() ?: null;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return null;
}

function db_add_user($name, $email, $password, $role = 'member', $class = 'XI RPL 1', $division = 'Web Development', $status = 'Aktif', $phone = '') {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, class, division, status, phone) VALUES (:name, :email, :password, :role, :class, :division, :status, :phone)");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'class' => $class,
                'division' => $division,
                'status' => $status,
                'phone' => $phone
            ]);
            $new_id = $pdo->lastInsertId();
            return [
                'id' => $new_id,
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'class' => $class,
                'division' => $division,
                'status' => $status,
                'phone' => $phone
            ];
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    // Fallback to session
    $new_id = (string)(count($_SESSION['users'] ?? []) + 101);
    $user = [
        'id' => $new_id,
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'role' => $role,
        'class' => $class,
        'division' => $division,
        'status' => $status,
        'phone' => $phone
    ];
    $_SESSION['users'][] = $user;
    return $user;
}

function db_update_user($id, $params = []) {
    $pdo = get_db_connection();
    if ($pdo && !empty($params)) {
        try {
            $fields = [];
            $values = ['id' => $id];
            foreach ($params as $key => $val) {
                $fields[] = "`$key` = :$key";
                $values[$key] = $val;
            }
            $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    // Fallback to session
    foreach ($_SESSION['users'] ?? [] as &$u) {
        if ((string)$u['id'] === (string)$id) {
            foreach ($params as $k => $v) $u[$k] = $v;
            return true;
        }
    }
    return false;
}

function db_delete_user($id) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id AND role != 'admin'");
            return $stmt->execute(['id' => $id]);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    // Fallback
    if (isset($_SESSION['users'])) {
        $_SESSION['users'] = array_values(array_filter($_SESSION['users'], function($u) use ($id) {
            return (string)$u['id'] !== (string)$id;
        }));
    }
    return true;
}

function db_get_sessions() {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM sessions ORDER BY id DESC");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return $_SESSION['sessions'] ?? [];
}

function db_add_session($name, $date, $status = 'active') {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO sessions (name, date, status) VALUES (:name, :date, :status)");
            $stmt->execute(['name' => $name, 'date' => $date, 'status' => $status]);
            return true;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    $_SESSION['sessions'][] = ['id' => (string)(count($_SESSION['sessions'] ?? []) + 1), 'name' => $name, 'date' => $date, 'status' => $status];
    return true;
}

function db_update_session_status($id, $status) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE sessions SET status = :status WHERE id = :id");
            return $stmt->execute(['status' => $status, 'id' => $id]);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    foreach ($_SESSION['sessions'] ?? [] as &$s) {
        if ((string)$s['id'] === (string)$id) {
            $s['status'] = $status;
            return true;
        }
    }
    return false;
}

function db_update_session($id, $name, $date, $status) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE sessions SET name = :name, date = :date, status = :status WHERE id = :id");
            return $stmt->execute([
                'name' => $name,
                'date' => $date,
                'status' => $status,
                'id' => $id
            ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    foreach ($_SESSION['sessions'] ?? [] as &$s) {
        if ((string)$s['id'] === (string)$id) {
            $s['name'] = $name;
            $s['date'] = $date;
            $s['status'] = $status;
            return true;
        }
    }
    return false;
}

function db_get_attendance_logs($limit = null) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $sql = "SELECT id, student_name AS studentName, DATE_FORMAT(attended_at, '%H:%i:%s') AS time, DATE(attended_at) AS date, status FROM attendance_logs ORDER BY id DESC";
            if ($limit !== null) {
                $sql .= " LIMIT " . (int)$limit;
            }
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return $_SESSION['attendance_logs'] ?? [];
}

function db_get_weekly_attendance() {
    $pdo = get_db_connection();
    $days_map = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
        'Sunday'    => 'Minggu'
    ];

    $start_of_week = date('Y-m-d', strtotime('monday this week'));
    $end_of_week   = date('Y-m-d', strtotime('sunday this week'));

    $counts_by_date = [];
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("
                SELECT DATE(attended_at) AS log_date, COUNT(*) AS total
                FROM attendance_logs 
                WHERE DATE(attended_at) BETWEEN :start_date AND :end_date 
                  AND status IN ('Hadir', 'Terlambat')
                GROUP BY DATE(attended_at)
            ");
            $stmt->execute(['start_date' => $start_of_week, 'end_date' => $end_of_week]);
            $rows = $stmt->fetchAll();
            foreach ($rows as $r) {
                $counts_by_date[$r['log_date']] = (int)$r['total'];
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    } else {
        // Fallback for session storage if DB is unreachable
        $logs = $_SESSION['attendance_logs'] ?? [];
        foreach ($logs as $log) {
            $status = $log['status'] ?? 'Hadir';
            if ($status === 'Hadir' || $status === 'Terlambat') {
                $log_date = isset($log['attended_at']) ? date('Y-m-d', strtotime($log['attended_at'])) : date('Y-m-d');
                if ($log_date >= $start_of_week && $log_date <= $end_of_week) {
                    $counts_by_date[$log_date] = ($counts_by_date[$log_date] ?? 0) + 1;
                }
            }
        }
    }

    $labels = [];
    $data = [];
    $details = [];

    for ($i = 0; $i < 7; $i++) {
        $timestamp = strtotime("monday this week +$i days");
        $date_str = date('Y-m-d', $timestamp);
        $english_day = date('l', $timestamp);
        $indo_day = $days_map[$english_day] ?? $english_day;
        $count = $counts_by_date[$date_str] ?? 0;

        $labels[] = $indo_day;
        $data[] = $count;
        $details[] = [
            'day'   => $indo_day,
            'date'  => $date_str,
            'count' => $count
        ];
    }

    return [
        'labels'  => $labels,
        'data'    => $data,
        'details' => $details
    ];
}

function db_get_today_attendance_count() {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) AS total FROM attendance_logs WHERE DATE(attended_at) = CURDATE() AND status IN ('Hadir', 'Terlambat')");
            $row = $stmt->fetch();
            return (int)($row['total'] ?? 0);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    // Fallback
    $today = date('Y-m-d');
    $count = 0;
    foreach ($_SESSION['attendance_logs'] ?? [] as $l) {
        $status = $l['status'] ?? 'Hadir';
        $log_date = isset($l['attended_at']) ? date('Y-m-d', strtotime($l['attended_at'])) : date('Y-m-d');
        if ($log_date === $today && ($status === 'Hadir' || $status === 'Terlambat')) {
            $count++;
        }
    }
    return $count;
}

function db_has_user_attended_today($user_id) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM attendance_logs WHERE user_id = :user_id AND DATE(attended_at) = CURDATE() AND status IN ('Hadir', 'Terlambat')");
            $stmt->execute(['user_id' => $user_id]);
            $row = $stmt->fetch();
            return ((int)($row['total'] ?? 0)) > 0;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return !empty($_SESSION['attended_today_' . $user_id]);
}

function db_get_user_attendance_history($user_id, $limit = 10) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT id, attended_at, status FROM attendance_logs WHERE user_id = :user_id ORDER BY attended_at DESC LIMIT :limit");
            $stmt->bindValue(':user_id', (int)$user_id, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return [];
}

function db_add_attendance_log($user_id, $student_name, $status = 'Hadir', $session_id = null) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO attendance_logs (user_id, session_id, student_name, status) VALUES (:user_id, :session_id, :student_name, :status)");
            $stmt->execute([
                'user_id' => $user_id,
                'session_id' => $session_id,
                'student_name' => $student_name,
                'status' => $status
            ]);
            return true;
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    $_SESSION['attendance_logs'][] = [
        'id' => time(),
        'studentName' => $student_name,
        'time' => date('H:i:s'),
        'attended_at' => date('Y-m-d H:i:s'),
        'status' => $status
    ];
    return true;
}

function db_update_log_status($log_id, $status) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE attendance_logs SET status = :status WHERE id = :id");
            return $stmt->execute(['status' => $status, 'id' => $log_id]);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    foreach ($_SESSION['attendance_logs'] ?? [] as &$l) {
        if ((string)$l['id'] === (string)$log_id) {
            $l['status'] = $status;
            return true;
        }
    }
    return false;
}

function db_add_registration($full_name, $email, $class_name, $division, $reason_join, $division_reason) {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO registrations (full_name, email, class_name, division, reason_join, division_reason) VALUES (:full_name, :email, :class_name, :division, :reason_join, :division_reason)");
            return $stmt->execute([
                'full_name' => $full_name,
                'email' => $email,
                'class_name' => $class_name,
                'division' => $division,
                'reason_join' => $reason_join,
                'division_reason' => $division_reason
            ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }
    return true;
}

// Authentication Helpers
function is_logged_in() {
    return isset($_SESSION['user']);
}

function get_logged_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function require_role($role) {
    require_login();
    $user = get_logged_user();
    if ($user['role'] !== $role) {
        header('Location: dashboard.php');
        exit();
    }
}
