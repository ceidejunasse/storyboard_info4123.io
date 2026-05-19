<?php
require_once 'config/db.php';

// Récupérer les modules
$modules = getAllModules();
$stats = getProjectStats();
$completion = getCompletionPercentage();

// Traiter les actions de formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_module':
                $title = $_POST['title'] ?? '';
                $description = $_POST['description'] ?? '';
                $duration = (int)($_POST['duration_seconds'] ?? 0);
                
                if ($title) {
                    $result = $pdo->query("SELECT MAX(order_seq) as max_order FROM modules")->fetch();
                    $next_order = ($result['max_order'] ?? 0) + 1;
                    
                    $stmt = $pdo->prepare("
                        INSERT INTO modules (title, description, duration_seconds, status, order_seq)
                        VALUES (?, ?, ?, 'draft', ?)
                    ");
                    $stmt->execute([$title, $description, $duration, $next_order]);
                    
                    $_SESSION['success'] = 'Module créé avec succès !';
                    header('Location: manage.php');
                    exit;
                }
                break;

            case 'update_module':
                $id = (int)($_POST['id'] ?? 0);
                $title = $_POST['title'] ?? '';
                $description = $_POST['description'] ?? '';
                $status = $_POST['status'] ?? 'draft';
                
                if ($id && $title) {
                    $stmt = $pdo->prepare("
                        UPDATE modules SET title = ?, description = ?, status = ? WHERE id = ?
                    ");
                    $stmt->execute([$title, $description, $status, $id]);
                    
                    $_SESSION['success'] = 'Module mis à jour !';
                    header('Location: manage.php');
                    exit;
                }
                break;

            case 'delete_module':
                $id = (int)($_POST['id'] ?? 0);
                if ($id) {
                    $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    $_SESSION['success'] = 'Module supprimé !';
                    header('Location: manage.php');
                    exit;
                }
                break;
        }
    }
}

// Récupérer le module en édition si nécessaire
$edit_module = null;
if (isset($_GET['edit'])) {
    $edit_module = getModuleDetails((int)$_GET['edit']);
}

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Modules - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3366ff;
            --secondary: #667eea;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --dark: #0f172a;
            --light: #f8fafc;
            --border-color: #e2e8f0;
            --text-muted: #64748b;
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f0f4f8 100%);
            color: var(--dark);
            min-height: 100vh;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header {
            padding: 2rem;
            background: white;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .breadcrumb-nav a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .main-container {
            padding: 2rem;
        }

        .alert {
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Section */
        .form-section {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .form-section h3 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(51, 102, 255, 0.1);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(51, 102, 255, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-secondary {
            background: var(--light);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background: var(--border-color);
            color: var(--dark);
            text-decoration: none;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #d63031;
            color: white;
            text-decoration: none;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        /* Modules Table */
        .modules-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, rgba(51, 102, 255, 0.05), rgba(102, 126, 234, 0.05));
            border-bottom: 2px solid var(--border-color);
        }

        .table th {
            font-weight: 600;
            color: var(--dark);
            padding: 1.25rem;
            vertical-align: middle;
        }

        .table td {
            padding: 1.25rem;
            vertical-align: middle;
            border-color: var(--border-color);
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: var(--light);
        }

        .module-title {
            font-weight: 600;
            color: var(--dark);
        }

        .duration-badge {
            background: rgba(51, 102, 255, 0.1);
            color: var(--primary);
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-draft { background: #fef3c7; color: #92400e; }
        .status-in_progress { background: #bfdbfe; color: #1e3a8a; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-published { background: #c7d2fe; color: #312e81; }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: var(--shadow-md);
            border-left: 4px solid var(--primary);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }

            .table {
                font-size: 0.9rem;
            }

            .table th, .table td {
                padding: 0.75rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .form-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-clapperboard"></i> Les Outils Numériques
            </a>
            <span class="text-muted">
                <a href="index.php" style="color: var(--primary); text-decoration: none; margin-right: 1rem;">
                    <i class="fas fa-home"></i> Tableau de Bord
                </a>
                <a href="salle-multimedia.php" style="color: var(--primary); text-decoration: none;">
                    <i class="fas fa-video"></i> Salle Multimédia
                </a>
            </span>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container-fluid">
            <div class="breadcrumb-nav">
                <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
                <span>/</span>
                <span><i class="fas fa-cog"></i> Gestion des Modules</span>
            </div>
            <h1><i class="fas fa-tasks"></i> Gestion des Modules</h1>
            <p style="color: var(--text-muted); margin: 0;">Créer, modifier et supprimer les modules du projet</p>
        </div>
    </div>

    <div class="main-container">
        <div class="container-fluid">
            <!-- Messages -->
            <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Statistiques -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-value"><?php echo $stats['modules']; ?></div>
                    <div class="stat-label">Total Modules</div>
                </div>
                <div class="stat-box" style="border-left-color: var(--success);">
                    <div class="stat-value" style="color: var(--success);"><?php echo $stats['animations']; ?></div>
                    <div class="stat-label">Animations</div>
                </div>
                <div class="stat-box" style="border-left-color: var(--warning);">
                    <div class="stat-value" style="color: var(--warning);"><?php echo $stats['scenes']; ?></div>
                    <div class="stat-label">Scènes</div>
                </div>
                <div class="stat-box" style="border-left-color: var(--info);">
                    <div class="stat-value" style="color: var(--info);"><?php echo $completion; ?>%</div>
                    <div class="stat-label">Progression</div>
                </div>
            </div>

            <!-- Formulaire de création/édition -->
            <div class="form-section">
                <h3>
                    <i class="fas fa-<?php echo $edit_module ? 'edit' : 'plus-circle'; ?>"></i>
                    <?php echo $edit_module ? 'Modifier le Module' : 'Créer un Nouveau Module'; ?>
                </h3>

                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="<?php echo $edit_module ? 'update_module' : 'create_module'; ?>">
                    
                    <?php if ($edit_module): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_module['id']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title" class="form-label">Titre du Module</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="title" 
                                    name="title" 
                                    value="<?php echo $edit_module['title'] ?? ''; ?>"
                                    placeholder="Ex: Module 1 : Qu'est-ce qu'un outil numérique ?"
                                    required
                                >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="duration" class="form-label">Durée (secondes)</label>
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    id="duration" 
                                    name="duration_seconds" 
                                    value="<?php echo $edit_module['duration_seconds'] ?? '180'; ?>"
                                    min="0"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea 
                            class="form-control" 
                            id="description" 
                            name="description" 
                            rows="4"
                            placeholder="Décrivez le contenu de ce module..."
                        ><?php echo $edit_module['description'] ?? ''; ?></textarea>
                    </div>

                    <?php if ($edit_module): ?>
                    <div class="form-group">
                        <label for="status" class="form-label">Statut</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft" <?php echo $edit_module['status'] === 'draft' ? 'selected' : ''; ?>>Brouillon</option>
                            <option value="in_progress" <?php echo $edit_module['status'] === 'in_progress' ? 'selected' : ''; ?>>En Cours</option>
                            <option value="completed" <?php echo $edit_module['status'] === 'completed' ? 'selected' : ''; ?>>Complété</option>
                            <option value="published" <?php echo $edit_module['status'] === 'published' ? 'selected' : ''; ?>>Publié</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-<?php echo $edit_module ? 'save' : 'check'; ?>"></i>
                            <?php echo $edit_module ? 'Mettre à Jour' : 'Créer le Module'; ?>
                        </button>
                        <?php if ($edit_module): ?>
                        <a href="manage.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tableau des modules -->
            <div class="modules-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Animations</th>
                            <th>Scènes</th>
                            <th>Durée</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $module): ?>
                        <tr>
                            <td class="module-title"><?php echo $module['title']; ?></td>
                            <td><?php echo $module['animation_count']; ?></td>
                            <td><?php echo $module['scene_count']; ?></td>
                            <td>
                                <span class="duration-badge">
                                    <i class="fas fa-clock"></i> <?php echo round($module['duration_seconds'] / 60); ?> min
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $module['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $module['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="module-detail.php?id=<?php echo $module['id']; ?>" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                    <a href="manage.php?edit=<?php echo $module['id']; ?>" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
                                        <input type="hidden" name="action" value="delete_module">
                                        <input type="hidden" name="id" value="<?php echo $module['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if (empty($modules)): ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h4>Aucun module</h4>
                    <p>Créez votre premier module en utilisant le formulaire ci-dessus</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
