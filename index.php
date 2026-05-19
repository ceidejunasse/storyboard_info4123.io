<?php
require_once 'config/db.php';

$stats = getProjectStats();
$modules = getAllModules();
$completion = getCompletionPercentage();
$contributors = getContributors();

// Préparer les données pour les graphiques
$modulesTitles = array_map(fn($m) => $m['title'], $modules);
$modulesProgress = array_map(fn($m) => $m['status'], $modules);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Les Outils Numériques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css" rel="stylesheet">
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
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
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
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand i {
            margin-right: 0.5rem;
        }

        /* Main Container */
        .main-container {
            padding: 2rem;
        }

        /* Header Section */
        .header-section {
            margin-bottom: 3rem;
            animation: slideDown 0.6s ease-out;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .header-section p {
            font-size: 1.1rem;
            color: var(--text-muted);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            border-left: 4px solid var(--primary);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .stat-card.primary { border-left-color: var(--primary); }
        .stat-card.success { border-left-color: var(--success); }
        .stat-card.warning { border-left-color: var(--warning); }
        .stat-card.info { border-left-color: var(--info); }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-card.primary .stat-icon { background: rgba(51, 102, 255, 0.1); color: var(--primary); }
        .stat-card.success .stat-icon { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-card.warning .stat-icon { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-card.info .stat-icon { background: rgba(6, 182, 212, 0.1); color: var(--info); }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Progress Bar */
        .progress-section {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-sm);
            animation: fadeInUp 0.6s ease-out;
        }

        .progress-section h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }

        .progress-wrapper {
            margin-bottom: 1.5rem;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .progress-label .label-text {
            font-weight: 500;
            color: var(--dark);
        }

        .progress-label .percentage {
            color: var(--primary);
            font-weight: 600;
        }

        .progress {
            height: 8px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            height: 100%;
            border-radius: 10px;
            transition: width 0.6s ease;
        }

        /* Modules Grid */
        .modules-section {
            margin-bottom: 3rem;
        }

        .modules-section h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--dark);
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .module-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
            cursor: pointer;
            border: 1px solid var(--border-color);
        }

        .module-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-8px);
            border-color: var(--primary);
        }

        .module-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .module-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        }

        .module-number {
            display: inline-block;
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            text-align: center;
            line-height: 35px;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .module-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .module-duration {
            font-size: 0.85rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .module-body {
            padding: 1.5rem;
        }

        .module-desc {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .module-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .module-stat {
            background: var(--light);
            padding: 0.75rem;
            border-radius: 8px;
            text-align: center;
        }

        .module-stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .module-stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
        }

        .module-status {
            display: inline-block;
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

        .module-footer {
            border-top: 1px solid var(--border-color);
            padding-top: 1rem;
            margin-top: 1rem;
            text-align: center;
        }

        .module-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .module-footer a:hover {
            color: var(--secondary);
        }

        /* Contributors */
        .contributors-section {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-sm);
            animation: fadeInUp 0.7s ease-out;
        }

        .contributors-section h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .contributors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1.5rem;
        }

        .contributor-card {
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            background: var(--light);
            transition: all 0.3s ease;
        }

        .contributor-card:hover {
            background: white;
            box-shadow: var(--shadow-md);
            transform: translateY(-4px);
        }

        .contributor-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .contributor-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .contributor-role {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Animations */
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

        /* Responsive */
        @media (max-width: 768px) {
            .main-container { padding: 1rem; }
            .header-section h1 { font-size: 1.8rem; }
            .modules-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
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
            <span class="text-muted ms-auto">
                <i class="fas fa-film"></i> Projet Pédagogique d'Animation
            </span>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="main-container">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="header-section">
                <h1><i class="fas fa-gauge-high"></i> Tableau de Bord</h1>
                <p>Suivi en temps réel du projet d'animation pédagogique</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card primary">
                    <div class="stat-icon"><i class="fas fa-book"></i></div>
                    <div class="stat-value"><?php echo $stats['modules']; ?></div>
                    <div class="stat-label">Modules</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-icon"><i class="fas fa-play-circle"></i></div>
                    <div class="stat-value"><?php echo $stats['animations']; ?></div>
                    <div class="stat-label">Animations</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-icon"><i class="fas fa-images"></i></div>
                    <div class="stat-value"><?php echo $stats['scenes']; ?></div>
                    <div class="stat-label">Scènes</div>
                </div>
                <div class="stat-card info">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-value"><?php echo $stats['contributors']; ?></div>
                    <div class="stat-label">Contributeurs</div>
                </div>
            </div>

            <!-- Progress Section -->
            <div class="progress-section">
                <h3><i class="fas fa-tasks"></i> Progression Globale du Projet</h3>
                
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span class="label-text">Taux de Complétion</span>
                        <span class="percentage"><?php echo $completion; ?>%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: <?php echo $completion; ?>%"></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
                    <?php
                    $statuses = ['draft' => 'Brouillon', 'in_progress' => 'En Cours', 'completed' => 'Complété'];
                    foreach ($statuses as $key => $label) {
                        $count = $stats['status_' . $key] ?? 0;
                        $percentage = $count > 0 ? round(($count / $stats['modules']) * 100) : 0;
                    ?>
                    <div>
                        <div class="progress-label">
                            <span class="label-text"><?php echo $label; ?></span>
                            <span class="percentage"><?php echo $count; ?></span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: 
                                <?php echo $key === 'draft' ? '#f59e0b' : ($key === 'in_progress' ? '#3b82f6' : '#10b981'); ?>"></div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Modules Section -->
            <div class="modules-section">
                <h2><i class="fas fa-folder-open"></i> Modules du Projet</h2>
                <div class="modules-grid">
                    <?php
                    $moduleNum = 1;
                    foreach ($modules as $module):
                    ?>
                    <div class="module-card">
                        <div class="module-header">
                            <div class="module-number"><?php echo $moduleNum; ?></div>
                            <div class="module-title"><?php echo $module['title']; ?></div>
                            <div class="module-duration">
                                <i class="fas fa-clock"></i> <?php echo round($module['duration_seconds'] / 60); ?> min
                            </div>
                        </div>

                        <div class="module-body">
                            <p class="module-desc"><?php echo substr($module['description'], 0, 100); ?>...</p>

                            <div class="module-stats">
                                <div class="module-stat">
                                    <div class="module-stat-value"><?php echo $module['animation_count']; ?></div>
                                    <div class="module-stat-label">Animations</div>
                                </div>
                                <div class="module-stat">
                                    <div class="module-stat-value"><?php echo $module['scene_count']; ?></div>
                                    <div class="module-stat-label">Scènes</div>
                                </div>
                            </div>

                            <div>
                                <span class="module-status status-<?php echo $module['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $module['status'])); ?>
                                </span>
                            </div>

                            <div class="module-footer">
                                <a href="module-detail.php?id=<?php echo $module['id']; ?>">
                                    Voir Détails <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php $moduleNum++; endforeach; ?>
                </div>
            </div>

            <!-- Contributors Section -->
            <div class="contributors-section">
                <h3><i class="fas fa-users-cog"></i> Équipe du Projet</h3>
                <div class="contributors-grid">
                    <?php foreach ($contributors as $contributor): ?>
                    <div class="contributor-card">
                        <div class="contributor-avatar" style="background: <?php echo $contributor['color_code']; ?>">
                            <?php echo strtoupper(substr($contributor['name'], 0, 2)); ?>
                        </div>
                        <div class="contributor-name"><?php echo $contributor['name']; ?></div>
                        <div class="contributor-role"><?php echo $contributor['role']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // Animation des barres de progression
        document.querySelectorAll('.progress-bar').forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });

        // Interaction avec les cartes
        document.querySelectorAll('.module-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
    </script>
</body>
</html>
