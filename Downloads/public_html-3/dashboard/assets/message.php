<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

// Récupération de l'action
$action = $_GET['action'] ?? ($_POST['action'] ?? null);

try {
    switch ($action) {
        case 'get':
            // Récupérer un message spécifique
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ?');
                $stmt->execute([$id]);
                $message = $stmt->fetch();
                
                if ($message) {
                    echo json_encode([
                        'success' => true,
                        'message' => $message
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'error' => 'Message non trouvé'
                    ]);
                }
            }
            break;
            
        case 'toggle_read':
            // Basculer le statut lu/non lu
            $data = json_decode(file_get_contents('php://input'), true);
            $id = (int)$data['id'];
            
            // Récupérer le statut actuel
            $stmt = $pdo->prepare('SELECT is_read FROM messages WHERE id = ?');
            $stmt->execute([$id]);
            $current = $stmt->fetch();
            
            // Inverser le statut
            $newStatus = !$current['is_read'];
            $stmt = $pdo->prepare('UPDATE messages SET is_read = ? WHERE id = ?');
            $stmt->execute([$newStatus, $id]);
            
            echo json_encode([
                'success' => true,
                'is_read' => (bool)$newStatus
            ]);
            break;
            
        case 'delete':
            // Supprimer un message
            $data = json_decode(file_get_contents('php://input'), true);
            $id = (int)$data['id'];
            
            $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true
            ]);
            break;
            
        case 'delete_multiple':
            // Supprimer plusieurs messages
            $data = json_decode(file_get_contents('php://input'), true);
            $ids = array_map('intval', $data['ids']);
            
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM messages WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            
            echo json_encode([
                'success' => true
            ]);
            break;
            
        case 'mark_all_read':
            // Marquer tous les messages comme lus
            $stmt = $pdo->prepare('UPDATE messages SET is_read = 1');
            $stmt->execute();
            
            echo json_encode([
                'success' => true
            ]);
            break;
            
        case 'stats':
            // Récupérer les statistiques
            $stats = [
                'total_messages' => $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
                'messages_lus' => $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 1')->fetchColumn(),
                'messages_non_lus' => $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
                'aujourd_hui' => $pdo->query('SELECT COUNT(*) FROM messages WHERE DATE(created_at) = CURDATE()')->fetchColumn()
            ];
            
            echo json_encode($stats);
            break;
            
        default:
            // Si pas d'action mais un ID en GET, récupérer le message
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ?');
                $stmt->execute([$id]);
                $message = $stmt->fetch();
                
                if ($message) {
                    echo json_encode([
                        'success' => true,
                        'message' => $message
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'error' => 'Message non trouvé'
                    ]);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Action non reconnue'
                ]);
            }
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
