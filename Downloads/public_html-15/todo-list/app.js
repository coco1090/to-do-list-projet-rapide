// ===== TO-DO LIST APP =====
// Application de gestion de tâches avec localStorage
// Niveau B1 : HTML, CSS, JavaScript vanilla

// ===== VARIABLES GLOBALES =====
let todos = [];
let currentFilter = 'all';

// ===== ÉLÉMENTS DOM =====
const todoForm = document.getElementById('add-todo-form');
const todoInput = document.getElementById('todo-input');
const todoList = document.getElementById('todo-list');
const emptyState = document.getElementById('empty-state');
const filterButtons = document.querySelectorAll('.filter-btn');
const themeToggle = document.getElementById('theme-toggle');
const clearCompletedBtn = document.getElementById('clear-completed');

// Compteurs
const countAll = document.getElementById('count-all');
const countActive = document.getElementById('count-active');
const countCompleted = document.getElementById('count-completed');
const totalTasks = document.getElementById('total-tasks');

// ===== INITIALISATION =====
document.addEventListener('DOMContentLoaded', () => {
  loadTodosFromStorage();
  loadThemeFromStorage();
  createParticles();
  renderTodos();
  updateCounts();
});

// ===== PARTICULES DE FOND =====
function createParticles() {
  const particlesContainer = document.getElementById('particles');
  const particleCount = 20;

  for (let i = 0; i < particleCount; i++) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    particle.style.left = Math.random() * 100 + '%';
    particle.style.top = Math.random() * 100 + '%';
    particle.style.animationDelay = Math.random() * 20 + 's';
    particle.style.animationDuration = (15 + Math.random() * 10) + 's';
    particlesContainer.appendChild(particle);
  }
}

// ===== GESTION DU THÈME =====
themeToggle.addEventListener('click', () => {
  document.body.classList.toggle('light-theme');
  const isLight = document.body.classList.contains('light-theme');
  localStorage.setItem('theme', isLight ? 'light' : 'dark');
});

function loadThemeFromStorage() {
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'light') {
    document.body.classList.add('light-theme');
  }
}

// ===== GESTION DES TÂCHES =====

// Ajouter une tâche
todoForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const text = todoInput.value.trim();
  if (text === '') return;

  const newTodo = {
    id: Date.now(),
    text: text,
    completed: false,
    createdAt: new Date().toISOString()
  };

  todos.unshift(newTodo); // Ajouter au début de la liste
  saveTodosToStorage();
  renderTodos();
  updateCounts();

  // Reset input avec animation
  todoInput.value = '';
  todoInput.focus();

  // Animation de feedback
  todoInput.style.transform = 'scale(1.05)';
  setTimeout(() => {
    todoInput.style.transform = 'scale(1)';
  }, 200);
});

// Basculer l'état complété d'une tâche
function toggleTodo(id) {
  const todo = todos.find(t => t.id === id);
  if (todo) {
    todo.completed = !todo.completed;
    saveTodosToStorage();
    renderTodos();
    updateCounts();
  }
}

// Supprimer une tâche
function deleteTodo(id) {
  // Animation avant suppression
  const todoItem = document.querySelector(`[data-id="${id}"]`);
  if (todoItem) {
    todoItem.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => {
      todos = todos.filter(t => t.id !== id);
      saveTodosToStorage();
      renderTodos();
      updateCounts();
    }, 300);
  }
}

// Animation de sortie
const styleSheet = document.createElement('style');
styleSheet.textContent = `
  @keyframes slideOut {
    to {
      opacity: 0;
      transform: translateX(100px);
    }
  }
`;
document.head.appendChild(styleSheet);

// Supprimer toutes les tâches complétées
clearCompletedBtn.addEventListener('click', () => {
  const completedCount = todos.filter(t => t.completed).length;
  if (completedCount === 0) return;

  if (confirm(`Supprimer ${completedCount} tâche(s) terminée(s) ?`)) {
    todos = todos.filter(t => !t.completed);
    saveTodosToStorage();
    renderTodos();
    updateCounts();
  }
});

// ===== FILTRES =====
filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    // Retirer active de tous les boutons
    filterButtons.forEach(b => b.classList.remove('active'));
    // Ajouter active au bouton cliqué
    btn.classList.add('active');

    currentFilter = btn.dataset.filter;
    renderTodos();
  });
});

// Obtenir les tâches filtrées
function getFilteredTodos() {
  switch (currentFilter) {
    case 'active':
      return todos.filter(t => !t.completed);
    case 'completed':
      return todos.filter(t => t.completed);
    default:
      return todos;
  }
}

// ===== RENDU DE L'INTERFACE =====
function renderTodos() {
  const filteredTodos = getFilteredTodos();

  // Afficher empty state si aucune tâche
  if (filteredTodos.length === 0) {
    todoList.innerHTML = '';
    emptyState.classList.add('show');
    return;
  }

  emptyState.classList.remove('show');

  // Générer le HTML des tâches
  todoList.innerHTML = filteredTodos.map(todo => `
    <li class="todo-item ${todo.completed ? 'completed' : ''}" data-id="${todo.id}">
      <div class="todo-checkbox ${todo.completed ? 'checked' : ''}" onclick="toggleTodo(${todo.id})"></div>
      <span class="todo-text">${escapeHtml(todo.text)}</span>
      <span class="todo-time">${formatDate(todo.createdAt)}</span>
      <button class="btn-delete" onclick="deleteTodo(${todo.id})" aria-label="Supprimer">
        <svg fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
      </button>
    </li>
  `).join('');
}

// Mettre à jour les compteurs
function updateCounts() {
  const allCount = todos.length;
  const activeCount = todos.filter(t => !t.completed).length;
  const completedCount = todos.filter(t => t.completed).length;

  countAll.textContent = allCount;
  countActive.textContent = activeCount;
  countCompleted.textContent = completedCount;
  totalTasks.textContent = allCount;

  // Désactiver le bouton de suppression si aucune tâche complétée
  clearCompletedBtn.disabled = completedCount === 0;
  clearCompletedBtn.style.opacity = completedCount === 0 ? '0.5' : '1';
  clearCompletedBtn.style.cursor = completedCount === 0 ? 'not-allowed' : 'pointer';
}

// ===== PERSISTANCE LOCALSTORAGE =====
function saveTodosToStorage() {
  localStorage.setItem('todos', JSON.stringify(todos));
}

function loadTodosFromStorage() {
  const stored = localStorage.getItem('todos');
  if (stored) {
    try {
      todos = JSON.parse(stored);
    } catch (e) {
      console.error('Erreur de chargement des tâches:', e);
      todos = [];
    }
  }
}

// ===== UTILITAIRES =====

// Échapper le HTML pour éviter XSS
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Formater la date
function formatDate(isoString) {
  const date = new Date(isoString);
  const now = new Date();
  const diffMs = now - date;
  const diffMins = Math.floor(diffMs / 60000);
  const diffHours = Math.floor(diffMs / 3600000);
  const diffDays = Math.floor(diffMs / 86400000);

  if (diffMins < 1) return "À l'instant";
  if (diffMins < 60) return `Il y a ${diffMins}min`;
  if (diffHours < 24) return `Il y a ${diffHours}h`;
  if (diffDays < 7) return `Il y a ${diffDays}j`;

  // Format date complète
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
}

// ===== RACCOURCIS CLAVIER =====
document.addEventListener('keydown', (e) => {
  // Ctrl/Cmd + K : Focus sur l'input
  if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
    e.preventDefault();
    todoInput.focus();
  }

  // Escape : Vider l'input
  if (e.key === 'Escape' && document.activeElement === todoInput) {
    todoInput.value = '';
    todoInput.blur();
  }
});

// ===== MESSAGES DE BIENVENUE =====
// Ajouter des tâches d'exemple si c'est la première visite
if (todos.length === 0 && !localStorage.getItem('todos')) {
  todos = [
    {
      id: Date.now(),
      text: '🎉 Bienvenue sur votre To-Do List !',
      completed: false,
      createdAt: new Date().toISOString()
    },
    {
      id: Date.now() + 1,
      text: '📝 Cliquez sur la checkbox pour marquer une tâche comme terminée',
      completed: false,
      createdAt: new Date().toISOString()
    },
    {
      id: Date.now() + 2,
      text: '🗑️ Utilisez le bouton rouge pour supprimer une tâche',
      completed: false,
      createdAt: new Date().toISOString()
    },
    {
      id: Date.now() + 3,
      text: '🌓 Changez de thème avec le bouton en haut à droite',
      completed: false,
      createdAt: new Date().toISOString()
    },
    {
      id: Date.now() + 4,
      text: '💾 Vos tâches sont sauvegardées automatiquement !',
      completed: true,
      createdAt: new Date().toISOString()
    }
  ];
  saveTodosToStorage();
  renderTodos();
  updateCounts();
}

console.log('✅ To-Do List chargée avec succès !');
console.log('💡 Astuce : Utilisez Ctrl+K (ou Cmd+K) pour ajouter rapidement une tâche');
