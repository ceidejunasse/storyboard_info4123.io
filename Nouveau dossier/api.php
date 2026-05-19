<?php
header('Content-Type: application/json');
require_once 'config/db.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Réponse JSON générique
function jsonResponse($status, $message, $data = null) {
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

try {
    switch ($action) {
        // Récupérer tous les modules
        case 'get_modules':
            $modules = getAllModules();
            jsonResponse('success', 'Modules récupérés', $modules);
            break;

        // Récupérer un module spécifique
        case 'get_module':
            $module_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if (!$module_id) {
                jsonResponse('error', 'ID du module manquant');
            }
            $module = getModuleDetails($module_id);
            if (!$module) {
                jsonResponse('error', 'Module non trouvé');
            }
            jsonResponse('success', 'Module récupéré', $module);
            break;

        // Créer un nouveau module
        case 'create_module':
            if ($request_method !== 'POST') {
                jsonResponse('error', 'Méthode POST requise');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            
            $title = $data['title'] ?? '';
            $description = $data['description'] ?? '';
            $duration = (int)($data['duration_seconds'] ?? 0);
            $status = $data['status'] ?? 'draft';
            
            if (!$title) {
                jsonResponse('error', 'Le titre est obligatoire');
            }
            
            // Récupérer le prochain ordre
            $result = $pdo->query("SELECT MAX(order_seq) as max_order FROM modules")->fetch();
            $next_order = ($result['max_order'] ?? 0) + 1;
            
            $stmt = $pdo->prepare("
                INSERT INTO modules (title, description, duration_seconds, status, order_seq)
                VALUES (?, ?, ?, ?, ?)
            ");
            
            if ($stmt->execute([$title, $description, $duration, $status, $next_order])) {
                $module_id = $pdo->lastInsertId();
                jsonResponse('success', 'Module créé avec succès', ['id' => $module_id]);
            } else {
                jsonResponse('error', 'Erreur lors de la création');
            }
            break;

        // Mettre à jour un module
        case 'update_module':
            if ($request_method !== 'POST') {
                jsonResponse('error', 'Méthode POST requise');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            
            $module_id = (int)($data['id'] ?? 0);
            $title = $data['title'] ?? '';
            $description = $data['description'] ?? '';
            $status = $data['status'] ?? '';
            
            if (!$module_id || !$title) {
                jsonResponse('error', 'ID et titre obligatoires');
            }
            
            $stmt = $pdo->prepare("
                UPDATE modules 
                SET title = ?, description = ?, status = ?
                WHERE id = ?
            ");
            
            if ($stmt->execute([$title, $description, $status, $module_id])) {
                jsonResponse('success', 'Module mis à jour');
            } else {
                jsonResponse('error', 'Erreur lors de la mise à jour');
            }
            break;

        // Supprimer un module
        case 'delete_module':
            $module_id = (int)($_GET['id'] ?? 0);
            if (!$module_id) {
                jsonResponse('error', 'ID du module manquant');
            }
            
            $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
            if ($stmt->execute([$module_id])) {
                jsonResponse('success', 'Module supprimé');
            } else {
                jsonResponse('error', 'Erreur lors de la suppression');
            }
            break;

        // Créer une animation
        case 'create_animation':
            if ($request_method !== 'POST') {
                jsonResponse('error', 'Méthode POST requise');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            
            $module_id = (int)($data['module_id'] ?? 0);
            $title = $data['title'] ?? '';
            $description = $data['description'] ?? '';
            $duration = (int)($data['duration_seconds'] ?? 0);
            
            if (!$module_id || !$title) {
                jsonResponse('error', 'Module ID et titre obligatoires');
            }
            
            $result = $pdo->query("SELECT MAX(order_seq) as max_order FROM animations WHERE module_id = " . $module_id)->fetch();
            $next_order = ($result['max_order'] ?? 0) + 1;
            
            $stmt = $pdo->prepare("
                INSERT INTO animations (module_id, title, description, duration_seconds, status, order_seq)
                VALUES (?, ?, ?, ?, 'draft', ?)
            ");
            
            if ($stmt->execute([$module_id, $title, $description, $duration, $next_order])) {
                $anim_id = $pdo->lastInsertId();
                jsonResponse('success', 'Animation créée', ['id' => $anim_id]);
            } else {
                jsonResponse('error', 'Erreur lors de la création');
            }
            break;

        // Créer une scène
        case 'create_scene':
            if ($request_method !== 'POST') {
                jsonResponse('error', 'Méthode POST requise');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            
            $animation_id = (int)($data['animation_id'] ?? 0);
            $title = $data['title'] ?? '';
            $visual = $data['visual_description'] ?? '';
            $animation_action = $data['animation_action'] ?? '';
            $dialogue = $data['dialogue'] ?? '';
            $duration = (int)($data['duration_seconds'] ?? 0);
            
            if (!$animation_id || !$title) {
                jsonResponse('error', 'Animation ID et titre obligatoires');
            }
            
            $result = $pdo->query("SELECT MAX(order_seq) as max_order FROM scenes WHERE animation_id = " . $animation_id)->fetch();
            $next_order = ($result['max_order'] ?? 0) + 1;
            
            $stmt = $pdo->prepare("
                INSERT INTO scenes (animation_id, title, visual_description, animation_action, dialogue, duration_seconds, status, order_seq)
                VALUES (?, ?, ?, ?, ?, ?, 'draft', ?)
            ");
            
            if ($stmt->execute([$animation_id, $title, $visual, $animation_action, $dialogue, $duration, $next_order])) {
                $scene_id = $pdo->lastInsertId();
                jsonResponse('success', 'Scène créée', ['id' => $scene_id]);
            } else {
                jsonResponse('error', 'Erreur lors de la création');
            }
            break;

        // Récupérer les statistiques
        case 'get_stats':
            $stats = getProjectStats();
            $completion = getCompletionPercentage();
            $stats['completion'] = $completion;
            jsonResponse('success', 'Statistiques', $stats);
            break;

        // Mettre à jour le statut d'un module
        case 'update_status':
            if ($request_method !== 'POST') {
                jsonResponse('error', 'Méthode POST requise');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            
            $id = (int)($data['id'] ?? 0);
            $type = $data['type'] ?? 'module'; // module, animation, scene
            $status = $data['status'] ?? '';
            
            if (!$id || !$status) {
                jsonResponse('error', 'ID et statut obligatoires');
            }
            
            $table = $type . 's';
            $stmt = $pdo->prepare("UPDATE " . $table . " SET status = ? WHERE id = ?");
            
            if ($stmt->execute([$status, $id])) {
                jsonResponse('success', ucfirst($type) . ' mis à jour');
            } else {
                jsonResponse('error', 'Erreur lors de la mise à jour');
            }
            break;

        default:
            jsonResponse('error', 'Action non reconnue');
            break;
    }
} catch (Exception $e) {
    jsonResponse('error', 'Erreur serveur: ' . $e->getMessage());
}
?>
