<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Outils Numériques - Accueil Complet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3366ff;
            --secondary-purple: #667eea;
            --accent-orange: #f59e0b;
            --success-green: #10b981;
            --danger-red: #ef4444;
            --info-cyan: #06b6d4;
            --dark-gray: #0f172a;
            --light-gray: #f8fafc;
            --border-gray: #e2e8f0;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark-gray);
        }

        body {
            background: linear-gradient(135deg, var(--secondary-purple) 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
        }

        /* Header Hero */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-purple) 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
            animation: slideDown 0.8s ease-out;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .hero-content p {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-family: 'Poppins', sans-serif;
        }

        .btn-hero.primary {
            background: white;
            color: var(--primary-blue);
        }

        .btn-hero.primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }

        .btn-hero.secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-hero.secondary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-4px);
        }

        /* Main Content */
        .main-container {
            max-width: 1400px;
            margin: -3rem auto 0;
            padding: 0 1rem;
            position: relative;
            z-index: 10;
        }

        /* Card Grid */
        .features-section {
            padding: 3rem 0;
        }

        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out both;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-gray);
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .feature-list {
            list-style: none;
            margin-bottom: 1.5rem;
        }

        .feature-list li {
            padding: 0.5rem 0;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .feature-list li:before {
            content: '✓ ';
            color: var(--success-green);
            font-weight: 700;
            margin-right: 0.75rem;
        }

        .btn-card {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple));
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .btn-card:hover {
            transform: translateX(4px);
            box-shadow: 0 8px 20px rgba(51, 102, 255, 0.3);
            color: white;
        }

        /* Module Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .module-mini-card {
            background: linear-gradient(135deg, #f8fafc 0%, white 100%);
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px solid var(--border-gray);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .module-mini-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(51, 102, 255, 0.2);
        }

        .module-number {
            display: inline-block;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple));
            color: white;
            border-radius: 50%;
            line-height: 50px;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .module-mini-card h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-size: 1.05rem;
        }

        .module-mini-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Resources Section */
        .resources-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin: 3rem 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .resources-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--dark-gray);
        }

        .resource-table {
            width: 100%;
            border-collapse: collapse;
        }

        .resource-table th {
            background: linear-gradient(135deg, rgba(51, 102, 255, 0.05), rgba(102, 126, 234, 0.05));
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark-gray);
            border-bottom: 2px solid var(--border-gray);
        }

        .resource-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-gray);
        }

        .resource-table tr:hover {
            background: var(--light-gray);
        }

        .file-type {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            background: var(--light-gray);
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary-blue);
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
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

        /* Footer */
        .footer-section {
            background: var(--dark-gray);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            margin-top: 4rem;
        }

        .footer-section p {
            margin: 0;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-hero {
                width: 100%;
                justify-content: center;
            }

            .resource-table {
                font-size: 0.9rem;
            }

            .resource-table th,
            .resource-table td {
                padding: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>🎬 Les Outils Numériques</h1>
            <p>Plateforme d'Animation Pédagogique Interactive</p>
            <div class="hero-buttons">
                <a href="index.php" class="btn-hero primary">
                    <i class="fas fa-chart-line"></i> Tableau de Bord
                </a>
                <a href="salle-multimedia-v2.php" class="btn-hero secondary">
                    <i class="fas fa-video"></i> Salle Multimédia
                </a>
                <a href="manage.php" class="btn-hero secondary">
                    <i class="fas fa-cog"></i> Gestion
                </a>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Features Section -->
        <div class="features-section">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Dashboard Dynamique</h3>
                        <p>Visualisez l'avancement complet de votre projet d'animation</p>
                        <ul class="feature-list">
                            <li>Statistiques en temps réel</li>
                            <li>Cartes de modules animées</li>
                            <li>Progression globale</li>
                            <li>Équipe du projet</li>
                        </ul>
                        <a href="index.php" class="btn-card">
                            <i class="fas fa-arrow-right"></i> Accéder
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">🎬</div>
                        <h3>Salle Multimédia</h3>
                        <p>Scène interactive avec personnages animés et éléments technologiques</p>
                        <ul class="feature-list">
                            <li>Professeur et Élève</li>
                            <li>Ordinateur interactif</li>
                            <li>Imprimante & Routeur</li>
                            <li>Dialogues contextuels</li>
                        </ul>
                        <a href="salle-multimedia-v2.php" class="btn-card">
                            <i class="fas fa-arrow-right"></i> Visiter
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">📖</div>
                        <h3>Détail des Modules</h3>
                        <p>Explorez chaque module avec ses animations et scènes</p>
                        <ul class="feature-list">
                            <li>Définitions complètes</li>
                            <li>Compositions d'ordinateurs</li>
                            <li>Périphériques & outils</li>
                            <li>Règles de sécurité</li>
                        </ul>
                        <a href="module-detail.php?id=1" class="btn-card">
                            <i class="fas fa-arrow-right"></i> Découvrir
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">⚙️</div>
                        <h3>Gestion Complète</h3>
                        <p>Créez, modifiez et gérez tous vos modules facilement</p>
                        <ul class="feature-list">
                            <li>CRUD des modules</li>
                            <li>Gestion du statut</li>
                            <li>Durées et descriptions</li>
                            <li>Interface intuitive</li>
                        </ul>
                        <a href="manage.php" class="btn-card">
                            <i class="fas fa-arrow-right"></i> Gérer
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modules Grid -->
        <div class="resources-section">
            <h2><i class="fas fa-book"></i> Les 4 Modules du Projet</h2>
            <div class="modules-grid">
                <a href="module-detail.php?id=1" class="module-mini-card">
                    <div class="module-number">1</div>
                    <h4>Qu'est-ce qu'un outil numérique ?</h4>
                    <p>Définition & inventaire (180s)</p>
                </a>
                <a href="module-detail.php?id=2" class="module-mini-card">
                    <div class="module-number">2</div>
                    <h4>Composition d'un Ordinateur</h4>
                    <p>Composants internes (180s)</p>
                </a>
                <a href="module-detail.php?id=3" class="module-mini-card">
                    <div class="module-number">3</div>
                    <h4>Périphériques & Autres Outils</h4>
                    <p>Galerie interactive (180s)</p>
                </a>
                <a href="module-detail.php?id=4" class="module-mini-card">
                    <div class="module-number">4</div>
                    <h4>Règles d'Utilisation & Protection</h4>
                    <p>Bonnes pratiques (180s)</p>
                </a>
            </div>
        </div>

        <!-- Resources Table -->
        <div class="resources-section">
            <h2><i class="fas fa-file"></i> Fichiers du Projet</h2>
            <table class="resource-table">
                <thead>
                    <tr>
                        <th>Fichier</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Lien</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>index.php</strong></td>
                        <td><span class="file-type">PHP</span></td>
                        <td>Dashboard principal avec statistiques</td>
                        <td><a href="index.php" class="btn-card" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Accéder</a></td>
                    </tr>
                    <tr>
                        <td><strong>salle-multimedia-v2.php</strong></td>
                        <td><span class="file-type">PHP</span></td>
                        <td>Illustration complète de la salle interactive</td>
                        <td><a href="salle-multimedia-v2.php" class="btn-card" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Visiter</a></td>
                    </tr>
                    <tr>
                        <td><strong>module-detail.php</strong></td>
                        <td><span class="file-type">PHP</span></td>
                        <td>Détails complets d'un module</td>
                        <td><a href="module-detail.php?id=1" class="btn-card" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Voir</a></td>
                    </tr>
                    <tr>
                        <td><strong>manage.php</strong></td>
                        <td><span class="file-type">PHP</span></td>
                        <td>Gestion CRUD des modules</td>
                        <td><a href="manage.php" class="btn-card" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Gérer</a></td>
                    </tr>
                    <tr>
                        <td><strong>api.php</strong></td>
                        <td><span class="file-type">API</span></td>
                        <td>API REST pour opérations CRUD</td>
                        <td><span class="file-type">Backend</span></td>
                    </tr>
                    <tr>
                        <td><strong>config/db.php</strong></td>
                        <td><span class="file-type">CONFIG</span></td>
                        <td>Configuration de la base de données</td>
                        <td><span class="file-type">Backend</span></td>
                    </tr>
                    <tr>
                        <td><strong>database.sql</strong></td>
                        <td><span class="file-type">SQL</span></td>
                        <td>Script de création de la BDD</td>
                        <td><span class="file-type">Database</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Statistics Cards -->
        <div class="resources-section">
            <h2><i class="fas fa-chart-bar"></i> Statistiques du Projet</h2>
            <div class="row" style="margin-top: 1.5rem;">
                <div class="col-md-3 col-6" style="margin-bottom: 1rem;">
                    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple)); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700;">4</div>
                        <div style="opacity: 0.9;">Modules</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" style="margin-bottom: 1rem;">
                    <div style="background: linear-gradient(135deg, var(--accent-orange), #f0a000); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700;">9</div>
                        <div style="opacity: 0.9;">Animations</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" style="margin-bottom: 1rem;">
                    <div style="background: linear-gradient(135deg, var(--success-green), #059669); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700;">5+</div>
                        <div style="opacity: 0.9;">Scènes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" style="margin-bottom: 1rem;">
                    <div style="background: linear-gradient(135deg, var(--info-cyan), #0891b2); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700;">4</div>
                        <div style="opacity: 0.9;">Contributeurs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-section">
        <p><strong>Les Outils Numériques</strong> - Plateforme d'Animation Pédagogique Interactive</p>
        <p style="margin-top: 0.5rem;">Créée avec <i class="fas fa-heart" style="color: var(--danger-red);"></i> en PHP, Bootstrap & MySQL</p>
        <p style="margin-top: 1rem; font-size: 0.9rem;">© 2024 Studio d'Animation Pédagogique | Cameroun</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
