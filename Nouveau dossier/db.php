<?php
// config/db.php - Configuration de la base de données

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'animation_project');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Fonction pour obtenir les statistiques globales
function getProjectStats() {
    global $pdo;
    
    $stats = [
        'modules' => $pdo->query("SELECT COUNT(*) as count FROM modules")->fetch()['count'],
        'animations' => $pdo->query("SELECT COUNT(*) as count FROM animations")->fetch()['count'],
        'scenes' => $pdo->query("SELECT COUNT(*) as count FROM scenes")->fetch()['count'],
        'resources' => $pdo->query("SELECT COUNT(*) as count FROM resources")->fetch()['count'],
        'contributors' => $pdo->query("SELECT COUNT(*) as count FROM contributors")->fetch()['count'],
    ];
    
    // Durée totale
    $stats['total_duration'] = $pdo->query("SELECT COALESCE(SUM(duration_seconds), 0) as total FROM modules")->fetch()['total'];
    
    // Statut des modules
    $statuses = $pdo->query("SELECT status, COUNT(*) as count FROM modules GROUP BY status")->fetchAll();
    foreach ($statuses as $status) {
        $stats['status_' . $status['status']] = $status['count'];
    }
    
    return $stats;
}

// Fonction pour obtenir tous les modules avec leurs animations
function getAllModules() {
    global $pdo;
    
    $query = "
        SELECT 
            m.id, m.title, m.description, m.duration_seconds, m.status,
            COUNT(DISTINCT a.id) as animation_count,
            COUNT(DISTINCT s.id) as scene_count
        FROM modules m
        LEFT JOIN animations a ON m.id = a.module_id
        LEFT JOIN scenes s ON a.id = s.animation_id
        GROUP BY m.id
        ORDER BY m.order_seq
    ";
    
    return $pdo->query($query)->fetchAll();
}

// Fonction pour obtenir un module avec toutes ses données
function getModuleDetails($module_id) {
    global $pdo;
    
    $module = $pdo->query("SELECT * FROM modules WHERE id = " . (int)$module_id)->fetch();
    
    if (!$module) return null;
    
    $module['animations'] = $pdo->query(
        "SELECT a.*, COUNT(DISTINCT s.id) as scene_count 
         FROM animations a 
         LEFT JOIN scenes s ON a.id = s.animation_id 
         WHERE a.module_id = " . (int)$module_id . " 
         GROUP BY a.id 
         ORDER BY a.order_seq"
    )->fetchAll();
    
    foreach ($module['animations'] as &$animation) {
        $animation['scenes'] = $pdo->query(
            "SELECT s.*, COUNT(DISTINCT r.id) as resource_count 
             FROM scenes s 
             LEFT JOIN resources r ON s.id = r.scene_id 
             WHERE s.animation_id = " . (int)$animation['id'] . " 
             GROUP BY s.id 
             ORDER BY s.order_seq"
        )->fetchAll();
    }
    
    return $module;
}

// Fonction pour obtenir les contributeurs
function getContributors() {
    global $pdo;
    return $pdo->query("SELECT * FROM contributors ORDER BY name")->fetchAll();
}

// Fonction pour calculer le pourcentage de complétion
function getCompletionPercentage() {
    global $pdo;
    
    $total = $pdo->query("SELECT COUNT(*) as count FROM modules")->fetch()['count'];
    if ($total == 0) return 0;
    
    $completed = $pdo->query("SELECT COUNT(*) as count FROM modules WHERE status = 'completed'")->fetch()['count'];
    
    return round(($completed / $total) * 100);
}
?>
