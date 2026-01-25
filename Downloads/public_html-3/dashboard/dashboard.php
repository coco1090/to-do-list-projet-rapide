<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'includes/config.php';
require_once 'includes/auth.php';

// Récupération des messages
$stmt = $pdo->query('SELECT * FROM messages ORDER BY date_envoi DESC');
$messages = $stmt->fetchAll();

// Statistiques
$stats = [
'total_messages' => $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
'messages_lus' => $pdo->query('SELECT COUNT(*) FROM messages WHERE lu = 1')->fetchColumn(),
'messages_non_lus' => $pdo->query('SELECT COUNT(*) FROM messages WHERE lu = 0')->fetchColumn(),
'aujourd_hui' => $pdo->query(
'SELECT COUNT(*) FROM messages WHERE DATE(date_envoi) = CURDATE()'
)->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-chart-line"></i>
                <h2>Dashboard</h2>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active" data-page="overview">
                <i class="fas fa-home"></i>
                <span>Vue d'ensemble</span>
            </a>
            <a href="#" class="nav-item" data-page="messages">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
                <?php if ($stats['messages_non_lus'] > 0): ?>
                    <span class="badge"><?= $stats['messages_non_lus'] ?></span>
                <?php endif; ?>
            </a>
            <a href="#" class="nav-item" data-page="analytics">
                <i class="fas fa-chart-bar"></i>
                <span>Analytiques</span>
            </a>
            <a href="#" class="nav-item" data-page="settings">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="assets/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="mobile-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 id="pageTitle">Vue d'ensemble</h1>
            </div>
            
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Rechercher..." id="searchInput">
                </div>
                
                <button class="notification-btn" id="notificationBtn">
                    <i class="fas fa-bell"></i>
                    <?php if ($stats['messages_non_lus'] > 0): ?>
                        <span class="notification-badge"><?= $stats['messages_non_lus'] ?></span>
                    <?php endif; ?>
                </button>
                
                <div class="user-menu">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=00e5ff&color=fff" alt="Admin" class="user-avatar">
                    <span class="user-name">Admin</span>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content">
            <!-- Overview Page -->
            <section class="page active" id="overview">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Total Messages</h3>
                            <p class="stat-number"><?= $stats['total_messages'] ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Messages Lus</h3>
                            <p class="stat-number"><?= $stats['messages_lus'] ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Non Lus</h3>
                            <p class="stat-number"><?= $stats['messages_non_lus'] ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon accent">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Aujourd'hui</h3>
                            <p class="stat-number"><?= $stats['aujourd_hui'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="chart-section">
                    <div class="card">
                        <div class="card-header">
                            <h3>Messages récents</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="messagesChart"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Messages Page -->
            <section class="page" id="messagesPage">
                <div class="messages-header">
                    <div class="messages-filters">
                        <button class="filter-btn active" data-filter="all">
                            Tous <span class="count"><?= $stats['total_messages'] ?></span>
                        </button>
                        <button class="filter-btn" data-filter="unread">
                            Non lus <span class="count"><?= $stats['messages_non_lus'] ?></span>
                        </button>
                        <button class="filter-btn" data-filter="read">
                            Lus <span class="count"><?= $stats['messages_lus'] ?></span>
                        </button>
                    </div>
                    
                    <div class="messages-actions">
                        <button class="btn btn-secondary" id="markAllReadBtn">
                            <i class="fas fa-check-double"></i> Tout marquer comme lu
                        </button>
                        <button class="btn btn-danger" id="deleteSelectedBtn">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </div>
                </div>

                <div class="messages-list" id="messagesList">
                    <?php foreach ($messages as $message): ?>
                        <div class="message-item <?= $message['is_read'] ? 'read' : 'unread' ?>" 
                             data-id="<?= $message['id'] ?>" 
                             data-status="<?= $message['is_read'] ? 'read' : 'unread' ?>">
                            <div class="message-checkbox">
                                <input type="checkbox" class="message-select" value="<?= $message['id'] ?>">
                            </div>
                            
                            <div class="message-content">
                                <div class="message-header">
                                    <h4><?= htmlspecialchars($message['name']) ?></h4>
                                    <span class="message-email"><?= htmlspecialchars($message['email']) ?></span>
                                </div>
                                <p class="message-text"><?= htmlspecialchars(substr($message['message'], 0, 100)) ?>...</p>
                            </div>
                            
                            <div class="message-meta">
                                <span class="message-date"><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></span>
                                <div class="message-actions">
                                    <button class="btn-icon view-message" data-id="<?= $message['id'] ?>" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon toggle-read" data-id="<?= $message['id'] ?>" title="Marquer comme lu/non lu">
                                        <i class="fas <?= $message['is_read'] ? 'fa-envelope-open' : 'fa-envelope' ?>"></i>
                                    </button>
                                    <button class="btn-icon delete-message" data-id="<?= $message['id'] ?>" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Analytics Page -->
            <section class="page" id="analyticsPage">
                <div class="analytics-grid">
                    <div class="card">
                        <div class="card-header">
                            <h3>Évolution des messages</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="lineChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3>Répartition</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings Page -->
            <section class="page" id="settingsPage">
                <div class="settings-container">
                    <div class="card">
                        <div class="card-header">
                            <h3>Paramètres du compte</h3>
                        </div>
                        <div class="card-body">
                            <form id="settingsForm">
                                <div class="form-group">
                                    <label>Nom d'utilisateur</label>
                                    <input type="text" class="form-control" value="admin" disabled>
                                </div>
                                
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" value="admin@example.com">
                                </div>
                                
                                <div class="form-group">
                                    <label>Nouveau mot de passe</label>
                                    <input type="password" class="form-control" placeholder="Laisser vide pour ne pas modifier">
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Modal pour voir le message -->
    <div class="modal" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Message</h3>
                <button class="modal-close" id="modalClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Contenu du message -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="modalCloseBtn">Fermer</button>
                <button class="btn btn-danger" id="modalDeleteBtn">Supprimer</button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="dashboard.js"></script>
</body>
</html>
