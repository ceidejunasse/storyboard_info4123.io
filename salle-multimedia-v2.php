<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salle Multimédia - Les Outils Numériques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3366ff;
            --primary-dark: #1e40af;
            --secondary-purple: #667eea;
            --accent-orange: #f59e0b;
            --accent-gold: #fbbf24;
            --success-green: #10b981;
            --light-gray: #f8fafc;
            --dark-gray: #0f172a;
            --border-gray: #e2e8f0;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem 0;
        }

        .top-nav {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            z-index: 100;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .nav-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .nav-links a:hover {
            background: var(--light-gray);
            color: var(--primary-blue);
        }

        .nav-links a.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple));
            color: white;
        }

        .main-content {
            width: 100%;
            max-width: 1400px;
            margin-top: 70px;
            padding: 2rem;
            flex: 1;
        }

        /* Salle Multimédia Container */
        .multimedia-room-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        .room-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-purple) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .room-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .room-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .room-content {
            padding: 3rem 2rem;
            position: relative;
            background: linear-gradient(to bottom, #f8fafc 0%, #ffffff 50%);
            min-height: 700px;
        }

        /* SVG Illustration */
        .illustration-container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        svg {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.15));
        }

        /* Zone interactive */
        .interactive-zone {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .interactive-zone:hover {
            filter: brightness(1.1);
        }

        /* Légende/Informations */
        .legend-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-gray);
        }

        .legend-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .legend-item {
            padding: 1.5rem;
            background: var(--light-gray);
            border-radius: 12px;
            border-left: 4px solid var(--primary-blue);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .legend-item:hover {
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }

        .legend-item.orange {
            border-left-color: var(--accent-orange);
        }

        .legend-item.green {
            border-left-color: var(--success-green);
        }

        .legend-item.purple {
            border-left-color: var(--secondary-purple);
        }

        .legend-icon {
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }

        .legend-item h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
        }

        .legend-item p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Quick Links */
        .quick-links {
            margin-top: 2rem;
            text-align: center;
        }

        .quick-links h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--dark-gray);
        }

        .button-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn-link {
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
        }

        .btn-link.primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple));
            color: white;
        }

        .btn-link.primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(51, 102, 255, 0.3);
        }

        .btn-link.secondary {
            background: var(--light-gray);
            color: var(--dark-gray);
            border: 2px solid var(--accent-orange);
        }

        .btn-link.secondary:hover {
            background: var(--accent-orange);
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        }

        .btn-link.success {
            background: var(--success-green);
            color: white;
        }

        .btn-link.success:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .room-header h1 {
                font-size: 1.8rem;
            }

            .room-content {
                padding: 2rem 1rem;
            }

            .nav-links {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .button-group {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-nav {
                padding: 1rem;
            }

            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .room-header h1 {
                font-size: 1.5rem;
            }

            .main-content {
                margin-top: 120px;
                padding: 1rem;
            }

            .legend-grid {
                grid-template-columns: 1fr;
            }
        }

        .tooltip-info {
            position: absolute;
            background: rgba(15, 23, 42, 0.95);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            pointer-events: none;
            z-index: 1000;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .interactive-zone:hover .tooltip-info {
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="top-nav">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <i class="fas fa-clapperboard"></i> Les Outils Numériques
            </a>
            <div class="nav-links">
                <a href="index.php">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="manage.php">
                    <i class="fas fa-cog"></i> Gestion
                </a>
                <a href="salle-multimedia-v2.php" class="active">
                    <i class="fas fa-video"></i> Salle Multimédia
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="multimedia-room-container">
            <div class="room-header">
                <h1>🎬 Salle Multimédia Interactive</h1>
                <p>Découvrez les outils numériques en action</p>
            </div>

            <div class="room-content">
                <!-- Illustration SVG -->
                <div class="illustration-container">
                        <img src="OIP.webp" alt="" srcset="" style="max-width: 900px;">
                        <!-- Fond de la salle -->
                        <defs>
                            <linearGradient id="wallGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#f0f4f8;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#e2e8f0;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="floorGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#cbd5e1;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#94a3b8;stop-opacity:1" />
                            </linearGradient>
                        </defs>


                        <!-- PROFESSEUR (gauche) -->
                        <g id="professor" class="interactive-zone" onclick="showProfessorInfo()">
                            <!-- Pieds -->
                            <circle cx="200" cy="560" r="8" fill="#8b4513"/>
                            <circle cx="230" cy="560" r="8" fill="#8b4513"/>
                            
                            <!-- Jambes -->
                            <rect x="196" y="520" width="8" height="40" fill="#2f4f4f" rx="4"/>
                            <rect x="226" y="520" width="8" height="40" fill="#2f4f4f" rx="4"/>
                            
                            <!-- Corps (costume bleu) -->
                            <ellipse cx="215" cy="480" rx="35" ry="50" fill="#3366ff" stroke="#1e40af" stroke-width="2"/>
                            
                            <!-- Cravate rouge -->
                            <polygon points="215,430 210,460 220,460" fill="#ef4444"/>
                            
                            <!-- Chemise blanche -->
                            <rect x="205" y="420" width="20" height="35" fill="white"/>
                            
                            <!-- Bras droit levé (pointant) -->
                            <line x1="250" y1="460" x2="310" y2="380" stroke="#d2691e" stroke-width="10" stroke-linecap="round"/>
                            <circle cx="310" cy="380" r="8" fill="#d2691e"/>
                            
                            <!-- Bras gauche -->
                            <line x1="180" y1="460" x2="140" y2="480" stroke="#d2691e" stroke-width="10" stroke-linecap="round"/>
                            <circle cx="140" cy="480" r="8" fill="#d2691e"/>
                            
                            <!-- Cou -->
                            <rect x="208" y="410" width="14" height="15" fill="#d2691e"/>
                            
                            <!-- Tête -->
                            <circle cx="215" cy="395" r="18" fill="#d2691e" stroke="#8b4513" stroke-width="1"/>
                            
                            <!-- Cheveux -->
                            <path d="M 197 385 Q 215 370 233 385" fill="#4a4a4a"/>
                            
                            <!-- Yeux -->
                            <circle cx="209" cy="393" r="2" fill="#000"/>
                            <circle cx="221" cy="393" r="2" fill="#000"/>
                            
                            <!-- Sourire -->
                            <path d="M 209 400 Q 215 404 221 400" stroke="#000" stroke-width="1.5" fill="none"/>
                            
                            <!-- Lunettes -->
                            <circle cx="205" cy="390" r="5" fill="none" stroke="#333" stroke-width="1.5"/>
                            <circle cx="225" cy="390" r="5" fill="none" stroke="#333" stroke-width="1.5"/>
                            <line x1="210" y1="390" x2="220" y2="390" stroke="#333" stroke-width="1.5"/>
                            
                            <div class="tooltip-info">Prof. - Cliquez</div>
                        </g>

                        <!-- ÉLÈVE (droite) -->
                        <g id="student" class="interactive-zone" onclick="showStudentInfo()">
                            <!-- Pieds -->
                            <circle cx="760" cy="560" r="8" fill="#8b4513"/>
                            <circle cx="790" cy="560" r="8" fill="#8b4513"/>
                            
                            <!-- Jambes -->
                            <rect x="756" y="520" width="8" height="40" fill="#4169e1" rx="4"/>
                            <rect x="786" y="520" width="8" height="40" fill="#4169e1" rx="4"/>
                            
                            <!-- Jupe bleue -->
                            <polygon points="740,480 800,480 805,520 735,520" fill="#1e90ff" stroke="#0047ab" stroke-width="2"/>
                            
                            <!-- Corps (uniforme) -->
                            <rect x="740" y="430" width="60" height="55" fill="#ff6b6b" stroke="#d63031" stroke-width="2" rx="5"/>
                            
                            <!-- Col blanc -->
                            <polygon points="750,430 760,430 765,445 750,445" fill="white"/>
                            <polygon points="760,430 770,430 770,445 760,445" fill="white"/>
                            
                            <!-- Bras droit levé (excité) -->
                            <line x1="800" y1="450" x2="830" y2="360" stroke="#f9a825" stroke-width="9" stroke-linecap="round"/>
                            <circle cx="830" cy="360" r="8" fill="#f9a825"/>
                            
                            <!-- Bras gauche -->
                            <line x1="740" y1="450" x2="710" y2="470" stroke="#f9a825" stroke-width="9" stroke-linecap="round"/>
                            <circle cx="710" cy="470" r="8" fill="#f9a825"/>
                            
                            <!-- Cou -->
                            <rect x="763" y="415" width="14" height="15" fill="#f9a825"/>
                            
                            <!-- Tête -->
                            <circle cx="770" cy="400" r="18" fill="#f9a825" stroke="#d4860e" stroke-width="1"/>
                            
                            <!-- Cheveux boucles (brun) -->
                            <circle cx="752" cy="385" r="6" fill="#8b4513"/>
                            <circle cx="762" cy="378" r="6" fill="#8b4513"/>
                            <circle cx="778" cy="378" r="6" fill="#8b4513"/>
                            <circle cx="788" cy="385" r="6" fill="#8b4513"/>
                            
                            <!-- Yeux -->
                            <circle cx="764" cy="398" r="2" fill="#000"/>
                            <circle cx="776" cy="398" r="2" fill="#000"/>
                            
                            <!-- Sourire enthousiaste -->
                            <path d="M 764 405 Q 770 410 776 405" stroke="#000" stroke-width="1.5" fill="none"/>
                            <circle cx="770" cy="410" r="1.5" fill="#000"/>
                            
                            <div class="tooltip-info">Élève - Cliquez</div>
                        </g>

                        <!-- Flèche de communication -->
                        <defs>
                            <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                                <polygon points="0 0, 10 3, 0 6" fill="#667eea"/>
                            </marker>
                        </defs>
                        <path d="M 240 380 Q 500 340 750 380" stroke="#667eea" stroke-width="2" fill="none" marker-end="url(#arrowhead)" stroke-dasharray="5,5"/>

                    </svg>
                </div>

                <!-- Légende et Informations -->
                <div class="legend-section">
                    <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-gray);">
                        <i class="fas fa-info-circle" style="color: var(--primary-blue);"></i> Les Éléments de la Salle
                    </h2>

                    <div class="legend-grid">
                        <div class="legend-item" onclick="navigateTo('index.php')">
                            <div class="legend-icon">💻</div>
                            <h4>Ordinateur</h4>
                            <p>Poste de travail principal - Accédez au Module 2 sur la Composition</p>
                        </div>

                        <div class="legend-item orange" onclick="navigateTo('module-detail.php?id=3')">
                            <div class="legend-icon">🖨️</div>
                            <h4>Imprimante</h4>
                            <p>Découvrez comment les données deviennent réelles - Module 3</p>
                        </div>

                        <div class="legend-item green" onclick="navigateTo('manage.php')">
                            <div class="legend-icon">📡</div>
                            <h4>Routeur Wi-Fi</h4>
                            <p>Gérez les connexions et les ressources - Page de Gestion</p>
                        </div>

                        <div class="legend-item purple" onclick="navigateTo('index.php')">
                            <div class="legend-icon">📱</div>
                            <h4>Tablette</h4>
                            <p>Outil mobile d'apprentissage - Retour au Dashboard</p>
                        </div>

                        <div class="legend-item" onclick="showProfessorInfo()">
                            <div class="legend-icon">👨‍🏫</div>
                            <h4>Professeur</h4>
                            <p>Guide pédagogique - Cliquez pour ses explications</p>
                        </div>

                        <div class="legend-item orange" onclick="showStudentInfo()">
                            <div class="legend-icon">👩‍🎓</div>
                            <h4>Élève</h4>
                            <p>Apprenant engagé - Cliquez pour voir ses questions</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Navigation -->
                <div class="quick-links">
                    <h3>🔗 Navigation Rapide</h3>
                    <div class="button-group">
                        <a href="index.php" class="btn-link primary">
                            <i class="fas fa-chart-line"></i> Dashboard Principal
                        </a>
                        <a href="module-detail.php?id=1" class="btn-link secondary">
                            <i class="fas fa-book"></i> Module 1 : Définition
                        </a>
                        <a href="module-detail.php?id=2" class="btn-link primary">
                            <i class="fas fa-microchip"></i> Module 2 : Composition
                        </a>
                        <a href="manage.php" class="btn-link success">
                            <i class="fas fa-cog"></i> Gestion Modules
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals pour les infos Professeur/Élève -->
    <div class="modal fade" id="professorModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: 3px solid var(--primary-blue);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-purple)); color: white; border: none;">
                    <h5 class="modal-title">👨‍🏫 Le Professeur</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 style="color: var(--primary-blue); font-weight: 700;">Dr. Kamga</h6>
                    <p><strong>Rôle :</strong> Directeur Pédagogique</p>
                    <p><strong>Message :</strong></p>
                    <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--primary-blue);">
                        <p style="margin: 0;">
                            "Bienvenue à tous ! En tant que guide pédagogique, je vais vous montrer comment fonctionnent les outils numériques. Chaque élément de cette salle représente une partie importante de notre monde numérique. N'hésitez pas à explorer et à poser des questions !"
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: 3px solid var(--accent-orange);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--accent-orange), var(--accent-gold)); color: white; border: none;">
                    <h5 class="modal-title">👩‍🎓 L'Élève</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 style="color: var(--accent-orange); font-weight: 700;">Marie Tagne</h6>
                    <p><strong>Rôle :</strong> Apprenante Engagée</p>
                    <p><strong>Message :</strong></p>
                    <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--accent-orange);">
                        <p style="margin: 0;">
                            "J'ai tellement de questions ! Comment l'ordinateur traite l'information ? Comment le routeur Wi-Fi nous connecte tous ? J'adore découvrir comment la technologie fonctionne. Avec le Professeur, on va explorer tout ça ensemble !"
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function navigateTo(url) {
            window.location.href = url;
        }

        function showProfessorInfo() {
            const modal = new bootstrap.Modal(document.getElementById('professorModal'));
            modal.show();
        }

        function showStudentInfo() {
            const modal = new bootstrap.Modal(document.getElementById('studentModal'));
            modal.show();
        }

        // Animation au chargement
        document.addEventListener('DOMContentLoaded', () => {
            const zones = document.querySelectorAll('.interactive-zone');
            zones.forEach((zone, index) => {
                zone.style.animation = `slideUp 0.6s ease-out ${0.1 * index}s both`;
            });
        });

        // Feedback au clic
        document.querySelectorAll('.interactive-zone').forEach(zone => {
            zone.addEventListener('click', function() {
                this.style.filter = 'brightness(0.9)';
                setTimeout(() => {
                    this.style.filter = 'brightness(1)';
                }, 200);
            });
        });

        // Hover effects
        document.querySelectorAll('.legend-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>
