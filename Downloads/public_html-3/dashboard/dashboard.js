// ================================
// Configuration et Variables
// ================================
const CONFIG = {
    animationDuration: 300,
    toastDuration: 3000,
    chartColors: {
        primary: '#00e5ff',
        secondary: '#7b2ff7',
        accent: '#ff006e',
        success: '#10b981',
        warning: '#f59e0b',
        danger: '#ef4444'
    }
};

// État global
const state = {
    currentPage: 'overview',
    selectedMessages: new Set(),
    messages: []
};

// ================================
// Initialisation
// ================================
document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    initializeNavigation();
    initializeMessages();
    initializeCharts();
    initializeSearch();
    initializeModal();
    initializeNotifications();
});

// ================================
// Sidebar
// ================================
function initializeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileToggle = document.getElementById('mobileToggle');

    // Toggle sidebar sur desktop
    sidebarToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });

    // Toggle sidebar sur mobile
    mobileToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('mobile-open');
    });

    // Fermer sidebar sur mobile lors du clic extérieur
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });

    // Restaurer l'état du sidebar
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
}

// ================================
// Navigation
// ================================
function initializeNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    const pages = document.querySelectorAll('.page');
    const pageTitle = document.getElementById('pageTitle');

    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            
            const pageName = item.dataset.page;
            
            // Mise à jour de la navigation active
            navItems.forEach(nav => nav.classList.remove('active'));
            item.classList.add('active');
            
            // Changement de page avec animation
            pages.forEach(page => {
                page.classList.remove('active');
                page.style.opacity = '0';
            });
            
            setTimeout(() => {
                const targetPage = document.getElementById(pageName === 'messages' ? 'messagesPage' : pageName === 'analytics' ? 'analyticsPage' : pageName === 'settings' ? 'settingsPage' : 'overview');
                
                if (targetPage) {
                    targetPage.classList.add('active');
                    setTimeout(() => {
                        targetPage.style.opacity = '1';
                    }, 10);
                }
                
                // Mise à jour du titre
                const titles = {
                    'overview': 'Vue d\'ensemble',
                    'messages': 'Messages',
                    'analytics': 'Analytiques',
                    'settings': 'Paramètres'
                };
                pageTitle.textContent = titles[pageName] || 'Dashboard';
                
                state.currentPage = pageName;
            }, CONFIG.animationDuration);
            
            // Fermer sidebar sur mobile
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('mobile-open');
            }
        });
    });
}

// ================================
// Messages
// ================================
function initializeMessages() {
    // Filtres
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterMessages(btn.dataset.filter);
        });
    });

    // Sélection de messages
    const selectAllCheckbox = document.querySelector('.select-all-checkbox');
    const messageCheckboxes = document.querySelectorAll('.message-select');
    
    messageCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const messageId = e.target.value;
            if (e.target.checked) {
                state.selectedMessages.add(messageId);
            } else {
                state.selectedMessages.delete(messageId);
            }
            updateSelectedCount();
        });
    });

    // Actions sur les messages
    document.querySelectorAll('.view-message').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const messageId = e.currentTarget.dataset.id;
            viewMessage(messageId);
        });
    });

    document.querySelectorAll('.toggle-read').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const messageId = e.currentTarget.dataset.id;
            toggleReadStatus(messageId);
        });
    });

    document.querySelectorAll('.delete-message').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const messageId = e.currentTarget.dataset.id;
            deleteMessage(messageId);
        });
    });

    // Actions groupées
    document.getElementById('markAllReadBtn')?.addEventListener('click', markAllAsRead);
    document.getElementById('deleteSelectedBtn')?.addEventListener('click', deleteSelected);
}

function filterMessages(filter) {
    const messages = document.querySelectorAll('.message-item');
    
    messages.forEach(message => {
        const status = message.dataset.status;
        
        if (filter === 'all') {
            message.style.display = 'flex';
        } else if (filter === 'unread' && status === 'unread') {
            message.style.display = 'flex';
        } else if (filter === 'read' && status === 'read') {
            message.style.display = 'flex';
        } else {
            message.style.display = 'none';
        }
    });
}

async function viewMessage(messageId) {
    try {
        const response = await fetch(`assets/message.php?id=${messageId}`);
        const data = await response.json();
        
        if (data.success) {
            const modal = document.getElementById('messageModal');
            const modalBody = document.getElementById('modalBody');
            const modalTitle = document.getElementById('modalTitle');
            
            modalTitle.textContent = `Message de ${data.message.name}`;
            modalBody.innerHTML = `
                <div class="message-details">
                    <p><strong>De :</strong> ${data.message.name}</p>
                    <p><strong>Email :</strong> ${data.message.email}</p>
                    <p><strong>Date :</strong> ${formatDate(data.message.created_at)}</p>
                    <hr>
                    <p><strong>Message :</strong></p>
                    <p>${data.message.message}</p>
                </div>
            `;
            
            modal.classList.add('active');
            
            // Marquer comme lu
            if (!data.message.is_read) {
                await toggleReadStatus(messageId);
            }
        }
    } catch (error) {
        showToast('Erreur lors du chargement du message', 'error');
    }
}

async function toggleReadStatus(messageId) {
    try {
        const response = await fetch('assets/message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'toggle_read', id: messageId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            const messageItem = document.querySelector(`[data-id="${messageId}"]`);
            const isRead = data.is_read;
            
            if (messageItem) {
                messageItem.classList.toggle('read', isRead);
                messageItem.classList.toggle('unread', !isRead);
                messageItem.dataset.status = isRead ? 'read' : 'unread';
                
                const icon = messageItem.querySelector('.toggle-read i');
                icon.className = isRead ? 'fas fa-envelope-open' : 'fas fa-envelope';
            }
            
            updateStats();
            showToast(isRead ? 'Message marqué comme lu' : 'Message marqué comme non lu', 'success');
        }
    } catch (error) {
        showToast('Erreur lors de la mise à jour', 'error');
    }
}

async function deleteMessage(messageId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce message ?')) {
        return;
    }
    
    try {
        const response = await fetch('assets/message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id: messageId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            const messageItem = document.querySelector(`[data-id="${messageId}"]`);
            messageItem.style.animation = 'slideOut 0.3s ease-out';
            
            setTimeout(() => {
                messageItem.remove();
                updateStats();
                showToast('Message supprimé', 'success');
            }, 300);
        }
    } catch (error) {
        showToast('Erreur lors de la suppression', 'error');
    }
}

async function markAllAsRead() {
    try {
        const response = await fetch('assets/message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'mark_all_read' })
        });
        
        const data = await response.json();
        
        if (data.success) {
            document.querySelectorAll('.message-item').forEach(item => {
                item.classList.add('read');
                item.classList.remove('unread');
                item.dataset.status = 'read';
                
                const icon = item.querySelector('.toggle-read i');
                icon.className = 'fas fa-envelope-open';
            });
            
            updateStats();
            showToast('Tous les messages ont été marqués comme lus', 'success');
        }
    } catch (error) {
        showToast('Erreur lors de la mise à jour', 'error');
    }
}

async function deleteSelected() {
    if (state.selectedMessages.size === 0) {
        showToast('Aucun message sélectionné', 'warning');
        return;
    }
    
    if (!confirm(`Êtes-vous sûr de vouloir supprimer ${state.selectedMessages.size} message(s) ?`)) {
        return;
    }
    
    try {
        const response = await fetch('assets/message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                action: 'delete_multiple', 
                ids: Array.from(state.selectedMessages) 
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            state.selectedMessages.forEach(id => {
                const messageItem = document.querySelector(`[data-id="${id}"]`);
                messageItem?.remove();
            });
            
            state.selectedMessages.clear();
            updateStats();
            showToast('Messages supprimés', 'success');
        }
    } catch (error) {
        showToast('Erreur lors de la suppression', 'error');
    }
}

function updateSelectedCount() {
    const count = state.selectedMessages.size;
    // Mettre à jour l'UI si nécessaire
}

async function updateStats() {
    try {
        const response = await fetch('assets/message.php?action=stats');
        const stats = await response.json();
        
        // Mettre à jour les statistiques dans l'UI
        document.querySelectorAll('.stat-number').forEach((el, index) => {
            const values = [
                stats.total_messages,
                stats.messages_lus,
                stats.messages_non_lus,
                stats.aujourd_hui
            ];
            if (values[index] !== undefined) {
                animateNumber(el, values[index]);
            }
        });
        
        // Mettre à jour les badges
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            badge.textContent = stats.messages_non_lus;
            badge.style.display = stats.messages_non_lus > 0 ? 'flex' : 'none';
        }
    } catch (error) {
        console.error('Erreur lors de la mise à jour des stats:', error);
    }
}

// ================================
// Charts
// ================================
function initializeCharts() {
    // Chart des messages (overview)
    const messagesChartCtx = document.getElementById('messagesChart');
    if (messagesChartCtx) {
        new Chart(messagesChartCtx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Messages',
                    data: [12, 19, 15, 25, 22, 18, 20],
                    borderColor: CONFIG.chartColors.primary,
                    backgroundColor: CONFIG.chartColors.primary + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a1a1aa'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#a1a1aa'
                        }
                    }
                }
            }
        });
    }

    // Line Chart (analytics)
    const lineChartCtx = document.getElementById('lineChart');
    if (lineChartCtx) {
        new Chart(lineChartCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Messages',
                    data: [65, 78, 90, 81, 96, 105],
                    borderColor: CONFIG.chartColors.primary,
                    backgroundColor: CONFIG.chartColors.primary + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e4e4e7'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a1a1aa'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#a1a1aa'
                        }
                    }
                }
            }
        });
    }

    // Pie Chart (analytics)
    const pieChartCtx = document.getElementById('pieChart');
    if (pieChartCtx) {
        new Chart(pieChartCtx, {
            type: 'doughnut',
            data: {
                labels: ['Lus', 'Non lus', 'Archivés'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: [
                        CONFIG.chartColors.success,
                        CONFIG.chartColors.warning,
                        CONFIG.chartColors.secondary
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#e4e4e7',
                            padding: 15
                        }
                    }
                }
            }
        });
    }
}

// ================================
// Recherche
// ================================
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    
    searchInput?.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        
        if (state.currentPage === 'messages') {
            const messages = document.querySelectorAll('.message-item');
            
            messages.forEach(message => {
                const name = message.querySelector('h4').textContent.toLowerCase();
                const email = message.querySelector('.message-email').textContent.toLowerCase();
                const text = message.querySelector('.message-text').textContent.toLowerCase();
                
                const matches = name.includes(query) || email.includes(query) || text.includes(query);
                message.style.display = matches ? 'flex' : 'none';
            });
        }
    });
}

// ================================
// Modal
// ================================
function initializeModal() {
    const modal = document.getElementById('messageModal');
    const modalClose = document.getElementById('modalClose');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    
    const closeModal = () => {
        modal.classList.remove('active');
    };
    
    modalClose?.addEventListener('click', closeModal);
    modalCloseBtn?.addEventListener('click', closeModal);
    
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
}

// ================================
// Notifications / Toasts
// ================================
function initializeNotifications() {
    const notificationBtn = document.getElementById('notificationBtn');
    
    notificationBtn?.addEventListener('click', () => {
        showToast('Aucune nouvelle notification', 'info');
    });
}

function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer');
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    toast.innerHTML = `
        <i class="fas ${icons[type]}"></i>
        <span>${message}</span>
        <button class="toast-close"><i class="fas fa-times"></i></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Animation d'entrée
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Fermeture manuelle
    toast.querySelector('.toast-close').addEventListener('click', () => {
        removeToast(toast);
    });
    
    // Auto-suppression
    setTimeout(() => {
        removeToast(toast);
    }, CONFIG.toastDuration);
}

function removeToast(toast) {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 300);
}

// ================================
// Utilitaires
// ================================
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function animateNumber(element, targetValue) {
    const currentValue = parseInt(element.textContent) || 0;
    const duration = 1000;
    const steps = 60;
    const stepValue = (targetValue - currentValue) / steps;
    const stepDuration = duration / steps;
    
    let currentStep = 0;
    
    const timer = setInterval(() => {
        currentStep++;
        const newValue = Math.round(currentValue + (stepValue * currentStep));
        element.textContent = newValue;
        
        if (currentStep >= steps) {
            element.textContent = targetValue;
            clearInterval(timer);
        }
    }, stepDuration);
}

// ================================
// Gestion des erreurs globales
// ================================
window.addEventListener('error', (e) => {
    console.error('Erreur:', e.error);
});

window.addEventListener('unhandledrejection', (e) => {
    console.error('Promise rejetée:', e.reason);
});
