<?php
require_once 'config/db.php';

$module_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$module_id) {
    header('Location: index.php');
    exit;
}

$module = getModuleDetails($module_id);

if (!$module) {
    header('Location: index.php');
    exit;
}

$total_duration = 0;
$total_scenes = 0;
foreach ($module['animations'] as $animation) {
    $total_duration += $animation['duration_seconds'];
    $total_scenes += count($animation['scenes']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $module['title']; ?> - Dashboard</title>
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
            --shadow-lg: 0 12px 24px rgba(0, 0, 0, 0.12);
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

        .main-container {
            padding: 2rem;
        }

        .breadcrumb {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .module-header {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
            border-left: 5px solid var(--primary);
        }

        .module-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .module-header p {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 1rem;
        }

        .module-meta {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
        }

        .meta-item i {
            color: var(--primary);
            width: 20px;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: capitalize;
        }

        .status-draft { background: #fef3c7; color: #92400e; }
        .status-in_progress { background: #bfdbfe; color: #1e3a8a; }
        .status-completed { background: #d1fae5; color: #065f46; }

        .animations-container {
            display: grid;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .animation-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
        }

        .animation-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .animation-header {
            background: linear-gradient(135deg, rgba(51, 102, 255, 0.05), rgba(102, 126, 234, 0.05));
            padding: 1.5rem;
            border-bottom: 2px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .animation-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
        }

        .animation-duration {
            background: var(--primary);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .animation-body {
            padding: 1.5rem;
        }

        .animation-description {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .scenes-list {
            list-style: none;
        }

        .scene-item {
            background: var(--light);
            border-left: 4px solid var(--info);
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .scene-item:hover {
            background: white;
            box-shadow: var(--shadow-md);
            transform: translateX(4px);
            border-left-color: var(--primary);
        }

        .scene-number {
            display: inline-block;
            width: 35px;
            height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 35px;
            font-weight: 700;
            margin-right: 0.75rem;
            font-size: 0.9rem;
        }

        .scene-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1.05rem;
        }

        .scene-duration {
            display: inline-block;
            background: rgba(51, 102, 255, 0.1);
            color: var(--primary);
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .scene-details {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .scene-details p {
            margin: 0.5rem 0 0 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .scene-details strong {
            color: var(--dark);
            display: block;
            margin-top: 0.75rem;
            font-size: 0.9rem;
        }

        .scene-status {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
            margin-top: 0.75rem;
        }

        .status-draft { background: #fef3c7; color: #92400e; }
        .status-in_progress { background: #bfdbfe; color: #1e3a8a; }
        .status-completed { background: #d1fae5; color: #065f46; }

        .scene-status.status-draft { background: #fef3c7; color: #92400e; }
        .scene-status.status-in_progress { background: #bfdbfe; color: #1e3a8a; }
        .scene-status.status-completed { background: #d1fae5; color: #065f46; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .main-container { padding: 1rem; }
            .module-header h1 { font-size: 1.5rem; }
            .animation-header { flex-direction: column; align-items: flex-start; }
            .module-meta { gap: 1rem; }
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
        </div>
    </nav>

    <div class="main-container">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
                <span class="mx-2">/</span>
                <span><?php echo $module['title']; ?></span>
            </div>

            <!-- Module Header -->
            <div class="module-header">
                <h1><?php echo $module['title']; ?></h1>
                <p><?php echo $module['description']; ?></p>
                <span class="status-badge status-<?php echo $module['status']; ?>">
                    <?php echo ucfirst(str_replace('_', ' ', $module['status'])); ?>
                </span>
                <div class="module-meta">
                    <div class="meta-item">
                        <i class="fas fa-play-circle"></i>
                        <span><?php echo count($module['animations']); ?> Animation<?php echo count($module['animations']) > 1 ? 's' : ''; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-images"></i>
                        <span><?php echo $total_scenes; ?> Scène<?php echo $total_scenes > 1 ? 's' : ''; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span><?php echo round($total_duration / 60); ?> minutes</span>
                    </div>
                </div>
            </div>

            <!-- Animations -->
            <div class="animations-container">
                <?php
                foreach ($module['animations'] as $anim_idx => $animation):
                ?>
                <div class="animation-card">
                    <div class="animation-header">
                        <div>
                            <div class="animation-title">
                                <i class="fas fa-clapperboard" style="color: var(--primary); margin-right: 0.5rem;"></i>
                                <?php echo $animation['title']; ?>
                            </div>
                        </div>
                        <div class="animation-duration">
                            <i class="fas fa-hourglass-end"></i> <?php echo $animation['duration_seconds']; ?>s
                        </div>
                    </div>

                    <div class="animation-body">
                        <p class="animation-description"><?php echo $animation['description']; ?></p>

                        <h5 style="font-weight: 600; margin-bottom: 1.5rem; color: var(--dark);">
                            <i class="fas fa-list" style="color: var(--info);"></i> Scènes (<?php echo count($animation['scenes']); ?>)
                        </h5>

                        <ul class="scenes-list">
                            <?php
                            foreach ($animation['scenes'] as $scene_idx => $scene):
                            ?>
                            <li class="scene-item" onclick="toggleSceneDetails(this)">
                                <div>
                                    <span class="scene-number"><?php echo $scene_idx + 1; ?></span>
                                    <span class="scene-title"><?php echo $scene['title']; ?></span>
                                    <span class="scene-duration"><i class="fas fa-clock"></i> <?php echo $scene['duration_seconds']; ?>s</span>
                                </div>

                                <div class="scene-details" style="display: none;">
                                    <strong><i class="fas fa-eye"></i> Visuel :</strong>
                                    <p><?php echo $scene['visual_description']; ?></p>

                                    <strong><i class="fas fa-film"></i> Animation :</strong>
                                    <p><?php echo $scene['animation_action']; ?></p>

                                    <strong><i class="fas fa-microphone"></i> Dialogue :</strong>
                                    <p><?php echo $scene['dialogue']; ?></p>

                                    <span class="scene-status status-<?php echo $scene['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $scene['status'])); ?>
                                    </span>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSceneDetails(element) {
            const details = element.querySelector('.scene-details');
            if (details) {
                if (details.style.display === 'none') {
                    details.style.display = 'block';
                    element.style.background = 'white';
                } else {
                    details.style.display = 'none';
                    element.style.background = 'var(--light)';
                }
            }
        }
    </script>
</body>
</html>
