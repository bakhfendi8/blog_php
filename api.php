<?php
  require_once 'config.php';

  header('Content-Type: application/json');

  $action = $_POST['action'] ?? $_GET['action'] ?? '';

  try {
    $conn = getDBConnection();
      
    switch($action) {
      case 'login':
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user['username'];
            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
        break;
            
      case 'logout':
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
        break;
            
      case 'check_auth':
        echo json_encode(['is_admin' => isAdmin()]);
        break;
            
      case 'get_comments':
        $stmt = $conn->query("SELECT * FROM comments ORDER BY created_at DESC");
        $comments = $stmt->fetchAll();
        echo json_encode([
            'success' => true, 
            'comments' => $comments,
            'is_admin' => isAdmin()
        ]);
        break;
            
      case 'add_comment':
        $username = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $comment = trim($_POST['comment'] ?? '');
        
        if (empty($username) || empty($email) || empty($comment)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            break;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            break;
        }
        
        $stmt = $conn->prepare("INSERT INTO comments (username, email, comments) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $comment]);
        
        echo json_encode(['success' => true, 'message' => 'Comment posted successfully']);
        break;
            
      case 'update_comment':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
          
        $id = $_POST['id'] ?? 0;
        $comment = trim($_POST['comment'] ?? '');
        
        if (empty($comment)) {
            echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
            break;
        }
          
        $stmt = $conn->prepare("UPDATE comments SET comments = ? WHERE id = ?");
        $stmt->execute([$comment, $id]);
        
        echo json_encode(['success' => true, 'message' => 'Comment updated successfully']);
        break;
            
      case 'delete_comment':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
          
        $id = $_POST['id'] ?? 0;
          
        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true, 'message' => 'Comment deleted successfully']);
        break;
            
      default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
  } catch(Exception $e) {
      echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
  }
?>