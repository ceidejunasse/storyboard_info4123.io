# 🎬 Dashboard - Les Outils Numériques
## Animation Pédagogique Interactive

Un système complet de gestion de projet d'animation pédagogique en **PHP, Bootstrap 5 et MySQL** avec une salle multimédia interactive.

---

## 📋 Structure du Projet

```
projet/
├── config/
│   └── db.php                 # Configuration de la base de données
├── index.php                  # Dashboard principal (statistiques & modules)
├── module-detail.php          # Détails d'un module spécifique
├── salle-multimedia.php       # Salle multimédia interactive (Professeur & Élève)
├── api.php                    # API pour les opérations CRUD
├── database.sql               # Script de création de la base de données
└── README.md                  # Ce fichier
```

---

## 🚀 Installation & Configuration

### 1️⃣ Créer la Base de Données

```bash
mysql -u root -p < database.sql
```

Ou importer directement via phpMyAdmin :
- Créer une base `animation_project`
- Importer le fichier `database.sql`

### 2️⃣ Configurer les Paramètres de Connexion

Éditer `config/db.php` :

```php
define('DB_HOST', 'localhost');      // Serveur MySQL
define('DB_USER', 'root');           // Utilisateur MySQL
define('DB_PASS', '');               // Mot de passe (vide par défaut)
define('DB_NAME', 'animation_project');
```

### 3️⃣ Déployer les Fichiers

Placer tous les fichiers dans le répertoire web (htdocs pour XAMPP) :

```
C:\xampp\htdocs\animation-project\
```

### 4️⃣ Accéder à l'Application

```
http://localhost/animation-project/
```

---

## 📊 Fonctionnalités Principales

### 🎯 Dashboard Principal (index.php)

**Affiche :**
- 📈 Statistiques en temps réel
  - Nombre de modules, animations, scènes
  - Nombre de contributeurs
  - Progression globale du projet
  
- 📋 Liste complète des modules avec :
  - Titre et description
  - Durée en minutes
  - Statut (Brouillon, En Cours, Complété)
  - Nombre d'animations et scènes
  
- 👥 Équipe du projet
  - Noms et rôles
  - Codes couleur personnalisés

**Interactions :**
- Cartes animées au survol
- Progression des barres dynamiques
- Navigation vers les détails des modules

---

### 📖 Détail des Modules (module-detail.php)

**Affiche :**
- Titre et description du module
- Statut du module
- Métadonnées (animations, scènes, durée totale)
- Liste de toutes les animations
- Pour chaque animation :
  - Titre et durée
  - Toutes les scènes associées
  - Détails de chaque scène (visuel, animation, dialogue)
  - Statut de chaque scène

**Interactions :**
- Cliquer sur une scène pour voir ses détails
- Navigation par fil d'ariane
- Animations fluides et responsives

---

### 🎬 Salle Multimédia Interactive (salle-multimedia.php)

**Personnages Animés :**

#### 👨‍🏫 Professeur
- Animation de la tête (hochement)
- Animation du bras (geste de salutation)
- Bulle de dialogue en bleu
- Costume professionnel (costume bleu, cravate rouge)

#### 👩‍🎓 Élève
- Animation de la tête (inclinaison)
- Animation des bras (levés)
- Bulle de dialogue en jaune
- Uniforme scolaire (corsage rouge, jupe bleue)

#### 🎛️ Éléments de la Salle
- **Ordinateur 💻** : "Le cerveau de la salle"
- **Projecteur 📽️** : "Affiche le contenu"
- **Tablette 📱** : "Outils d'apprentissage"
- **Routeur Wi-Fi 📡** : "Connecte tout le monde"
- **Enceinte 🔊** : "Pour écouter l'audio"
- **Caméra 📹** : "Enregistre les leçons"

**Interactions :**
- Cliquer sur les éléments pour déclencher des dialogues
- Boutons d'interaction (définition, hardware/software, périphériques, sécurité)
- Dialogues dynamiques et contextuels
- Animations fluides avec CSS3

---

### 🔌 API REST (api.php)

#### Endpoints Disponibles

**Modules :**
```bash
GET  api.php?action=get_modules        # Lister tous les modules
GET  api.php?action=get_module&id=1    # Détails d'un module
POST api.php?action=create_module      # Créer un module
POST api.php?action=update_module      # Mettre à jour
GET  api.php?action=delete_module&id=1 # Supprimer
```

**Animations :**
```bash
POST api.php?action=create_animation   # Créer une animation
```

**Scènes :**
```bash
POST api.php?action=create_scene       # Créer une scène
```

**Statistiques :**
```bash
GET  api.php?action=get_stats          # Récupérer les stats
POST api.php?action=update_status      # Changer le statut
```

**Format JSON :**
```json
{
  "status": "success",
  "message": "Description",
  "data": { ... }
}
```

---

## 🎨 Design & Esthétique

### Couleurs (Thème Principal)
```css
--primary: #3366ff       /* Bleu principal */
--secondary: #667eea     /* Violet secondaire */
--success: #10b981       /* Vert */
--warning: #f59e0b       /* Orange */
--danger: #ef4444        /* Rouge */
--info: #06b6d4          /* Cyan */
```

### Polices
- **Display :** Poppins (700) - Titres
- **Body :** Poppins (400) - Texte principal
- **Codes :** Sora (600) - Éléments spéciaux

### Animations CSS
- **fadeInUp** : Apparition du bas
- **slideDown** : Glissement du haut
- **slideInLeft/Right** : Entrée latérale
- **headNod** : Hochement de tête
- **armWave** : Agitation du bras
- **pulse** : Pulsation lumineuse

---

## 📱 Responsive Design

L'application s'adapte automatiquement à tous les appareils :

| Écran | Adaptation |
|-------|-----------|
| Desktop (1200px+) | Layout normal, tous les détails visibles |
| Tablet (768-992px) | Grille adaptée, éléments empilés |
| Mobile (< 768px) | Vue mobile, éléments en colonne |

---

## 🗄️ Structure de la Base de Données

### Tables principales

#### `modules`
- `id` : Clé primaire
- `title` : Titre du module
- `description` : Description
- `duration_seconds` : Durée totale
- `status` : draft, in_progress, completed, published
- `order_seq` : Ordre d'affichage

#### `animations`
- `id` : Clé primaire
- `module_id` : Référence au module
- `title` : Titre de l'animation
- `description` : Description
- `duration_seconds` : Durée
- `status` : Statut
- `order_seq` : Ordre

#### `scenes`
- `id` : Clé primaire
- `animation_id` : Référence à l'animation
- `title` : Titre de la scène
- `visual_description` : Description du visuel
- `animation_action` : Actions d'animation
- `dialogue` : Texte du dialogue
- `duration_seconds` : Durée
- `status` : Statut
- `order_seq` : Ordre

#### `resources`
- `id` : Clé primaire
- `scene_id` : Référence à la scène
- `type` : image, video, audio, document
- `title` : Titre du fichier
- `file_path` : Chemin du fichier
- `status` : uploaded, processing, ready, error

#### `contributors`
- `id` : Clé primaire
- `name` : Nom du contributeur
- `email` : Email
- `role` : Rôle (Animatrice, Développeur, Designer, etc.)
- `color_code` : Couleur d'identification

---

## 🎯 Données de Démonstration

La base de données est pré-remplie avec :

**4 Modules :**
1. Module 1 : Qu'est-ce qu'un outil numérique ?
2. Module 2 : Composition d'un Ordinateur
3. Module 3 : Périphériques et Autres Outils
4. Module 4 : Règles d'Utilisation et Protection

**9 Animations** distribuées dans les modules

**5+ Scènes** avec dialogues complets

**4 Contributeurs :**
- Dr. Kamga (Directeur Pédagogique)
- Marie Tagne (Animatrice)
- Jean Nkomo (Développeur)
- Sophie Dibié (Designer)

---

## 🔧 Utilisation Avancée

### Ajouter un Module via API

```javascript
fetch('api.php?action=create_module', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        title: 'Nouveau Module',
        description: 'Description du module',
        duration_seconds: 300,
        status: 'draft'
    })
})
.then(r => r.json())
.then(data => console.log(data));
```

### Modifier le Statut

```javascript
fetch('api.php?action=update_status', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        id: 1,
        type: 'module',
        status: 'in_progress'
    })
});
```

---

## 🐛 Dépannage

### Erreur de connexion à la base de données
- Vérifier les identifiants MySQL dans `config/db.php`
- S'assurer que MySQL est lancé
- Vérifier que la base `animation_project` existe

### Pages blanches
- Vérifier les erreurs PHP : `php -l fichier.php`
- Activer l'affichage des erreurs en début de script
- Vérifier les permissions des fichiers

### Animations ne fonctionnent pas
- Mettre à jour Bootstrap : `npm update bootstrap`
- Vérifier que le CSS est bien chargé
- Utiliser un navigateur moderne (Chrome, Firefox, Safari)

---

## 📚 Technologies Utilisées

- **Backend** : PHP 7.4+
- **Frontend** : HTML5, CSS3, JavaScript
- **Framework UI** : Bootstrap 5.3.0
- **Icônes** : Font Awesome 6.4.0
- **Database** : MySQL 5.7+
- **Polices** : Google Fonts (Poppins, Sora)

---

## 🎓 Module Multimédia - Guide Pédagogique

La salle multimédia est un outil pédagogique interactif où :

1. **Le Professeur** (gauche) explique les concepts
2. **L'Élève** (droite) pose des questions et interagit
3. **Les Éléments** de la salle illustrent les outils numériques
4. **Les Boutons** de dialogue permettent d'explorer les thèmes

### Utilisation en Classe

- Projecter la salle multimédia sur l'écran
- Cliquer sur les éléments pour lancer des explications
- Utiliser les boutons de dialogue pour des sujets spécifiques
- Adapter le contenu selon le niveau des élèves

---

## 📞 Support & Contact

Pour toute question ou amélioration :
- Vérifier la documentation
- Consulter les logs d'erreur
- Tester avec les données de démonstration

---

## 📄 Licence

Projet éducatif - Libre d'utilisation à des fins pédagogiques

---

**Dernière mise à jour :** 2024
**Version :** 1.0.0
**Auteur :** Studio d'Animation Pédagogique
