<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
      body {
        background: #D3D3D3;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .blog-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        margin: 50px auto;
        max-width: 1000px;
        overflow: hidden;
      }
      .blog-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 40px;
        text-align: center;
      }
      .blog-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
      }
      .blog-content {
        padding: 40px;
      }
      .comment-card {
        background: #f8f9fa;
        border-left: 4px solid #667eea;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 8px;
        transition: transform 0.2s;
      }
      .comment-card:hover {
        transform: translateX(5px);
      }
      .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
      }
      .comment-author {
        font-weight: 600;
        color: #667eea;
      }
      .comment-date {
        font-size: 0.85rem;
        color: #6c757d;
      }
      .comment-text {
        color: #333;
        line-height: 1.6;
      }
      .admin-badge {
        background: #667eea;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-left: 10px;
      }
      .btn-custom {
        background: blue;
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: transform 0.2s;
      }
      .btn-custom:hover {
        background: grey;
        color: white;
      }
      .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
      }
      .admin-actions {
        display: flex;
        gap: 10px;
      }
      #adminSection {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
      }
    </style>
  </head>
  <body>
    <!-- Admin Section -->
    <div id="adminSection">
      <?php if (isAdmin()): ?>
        <span class="admin-badge">Admin Mode</span>
        <button class="btn btn-sm btn-danger" id="logoutButton">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      <?php else: ?>
        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#loginModal">
            <i class="bi bi-lock"></i> Admin Login
        </button>
      <?php endif; ?>
    </div>
    <!-- Admin Section -->

    <!-- Start Blog Container -->
    <div class="blog-container">
      <div class="blog-header">
        <h1><i class="bi bi-journal-richtext"></i> My Blog</h1>
        <p class="lead">Share your thoughts and join the conversation</p>
      </div>

      <div class="blog-content">
        <article class="mb-5">
          <h2 class="mb-3">Welcome to My Blog!</h2>
          <p class="lead">This is a space where ideas come to life and discussions flourish.</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
          <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
        </article>

        <hr class="my-5">

        <section id="commentsSection">
          <h3 class="mb-4"><i class="bi bi-chat-dots"></i> Comments (<span id="commentCount">0</span>)</h3>
            
          <div id="commentsList"></div>

          <div class="card mt-4">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Leave a Comment</h5>
            </div>
            <div class="card-body">
              <form id="commentForm">
                <div class="mb-3">
                  <label for="name" class="form-label">Name *</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email *</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                  <label for="comment" class="form-label">Comment *</label>
                  <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-custom">
                  <i class="bi bi-send"></i> Post Comment
                </button>
              </form>
            </div>
          </div>
        </section>
      </div>
    </div>
    <!-- End Blog Container -->

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Admin Login</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form id="loginForm">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="alert alert-info mt-3 mb-0">
                <small><strong>Default:</strong> admin / admin123</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Login Modal -->

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Comment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form id="editForm">
              <input type="hidden" id="editCommentId">
              <div class="mb-3">
                <label for="editComment" class="form-label">Comment</label>
                <textarea class="form-control" id="editComment" rows="4" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Save Changes</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      
    <script>
      $(document).ready(function() {
        let isAdmin = <?php echo isAdmin() ? 'true' : 'false'; ?>;
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));

        // Load comments on page load
        loadComments();

        // jQuery: Handle comment form submission
        $('#commentForm').on('submit', function(e) {
          e.preventDefault();
            
          const formData = {
            action: 'add_comment',
            name: $('#name').val(),
            email: $('#email').val(),
            comment: $('#comment').val()
          };

          $.ajax({
            url: 'api.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                showAlert('success', response.message);
                $('#commentForm')[0].reset();
                loadComments();
              } else {
                showAlert('danger', response.message);
              }
            },
            error: function() {
              showAlert('danger', 'An error occurred. Please try again.');
            }
          });
        });

        // jQuery: Handle login form submission
        $('#loginForm').on('submit', function(e) {
          e.preventDefault();
            
          const formData = {
            action: 'login',
            username: $('#username').val(),
            password: $('#password').val()
          };

          $.ajax({
            url: 'api.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                showAlert('success', response.message);
                loginModal.hide();
                $('#loginForm')[0].reset();
                setTimeout(() => location.reload(), 1000);
              } else {
                showAlert('danger', response.message);
              }
            },
            error: function() {
              showAlert('danger', 'Login failed. Please try again.');
            }
          });
        });

        // jQuery: Handle logout
        $('#logoutButton').on('click', function() {
          $.ajax({
            url: 'api.php',
            type: 'POST',
            data: { action: 'logout' },
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                showAlert('success', response.message);
                setTimeout(() => location.reload(), 1000);
              }
            }
          });
        });

        // jQuery: Handle edit form submission
        $('#editForm').on('submit', function(e) {
          e.preventDefault();
          
          const formData = {
            action: 'update_comment',
            id: $('#editCommentId').val(),
            comment: $('#editComment').val()
          };

          $.ajax({
            url: 'api.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                showAlert('success', response.message);
                editModal.hide();
                loadComments();
              } else {
                showAlert('danger', response.message);
              }
            },
            error: function() {
              showAlert('danger', 'Update failed. Please try again.');
            }
          });
        });

        // jQuery: Load comments function
        function loadComments() {
          $.ajax({
            url: 'api.php',
            type: 'GET',
            data: { action: 'get_comments' },
            dataType: 'json',
            success: function(response) {
              console.log('Load comments response:', response);
              if (response.success) {
                isAdmin = response.is_admin;
                renderComments(response.comments);
              }
            },
            error: function() {
              showAlert('danger', 'Failed to load comments.');
            }
          });
        }

        // jQuery: Render comments
        function renderComments(comments) {
          const $commentsList = $('#commentsList');
          $commentsList.empty();
          
          console.log('Rendering comments:', comments);
                
          $('#commentCount').text(comments.length);

          if (comments.length === 0) {
            $commentsList.html('<p class="text-muted">No comments yet. Be the first to comment!</p>');
            return;
          }

          // jQuery: Iterate and create comment cards
          $.each(comments, function(index, comment) {
            // Debug: log each comment
            console.log('Processing comment #' + index, comment);
            
            // Validate comment object
            if (!comment || !comment.id) {
                console.error('Invalid comment object:', comment);
                return true; // continue to next iteration
            }

            const date = new Date(comment.created_at);
            const formattedDate = date.toLocaleDateString('en-US', {
              year: 'numeric',
              month: 'short',
              day: 'numeric',
              hour: '2-digit',
              minute: '2-digit'
            });

            const $card = $('<div>', { class: 'comment-card' });
            
            const $header = $('<div>', { class: 'comment-header' });
            const $authorInfo = $('<div>');
            const authorName = $('<span>', {
              class: 'comment-author',
              text: comment.username || 'Anonymous'
            });
            $authorInfo.append(authorName);
              
            const $dateSpan = $('<span>', {
              class: 'comment-date',
              text: formattedDate
            });

            $header.append($authorInfo).append($dateSpan);

            const $text = $('<div>', {
              class: 'comment-text',
              id: 'comment-text-' + comment.id
            }).text(comment.comments || 'No comment text');

            $card.append($header).append($text);

            // Add admin actions if user is admin
            if (isAdmin) {
              const $actions = $('<div>', { class: 'admin-actions mt-2' });
              
              const $editBtn = $('<button>', {
                class: 'btn btn-sm btn-warning',
                html: '<i class="bi bi-pencil"></i> Edit',
                click: function() {
                  $('#editCommentId').val(comment.id);
                  $('#editComment').val(comment.comments || '');
                  editModal.show();
                }
              });

              const $deleteBtn = $('<button>', {
                class: 'btn btn-sm btn-danger',
                html: '<i class="bi bi-trash"></i> Delete',
                click: function() {
                  if (confirm('Are you sure you want to delete this comment?')) {
                    deleteComment(comment.id);
                  }
                }
              });

              $actions.append($editBtn).append($deleteBtn);
              $card.append($actions);
            }

            $commentsList.append($card);
          });

          // jQuery: Fade in animation
          $('.comment-card').hide().fadeIn(600);
        }

        // jQuery: Delete comment function
        function deleteComment(id) {
          $.ajax({
            url: 'api.php',
            type: 'POST',
            data: {
                action: 'delete_comment',
                id: id
            },
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                showAlert('success', response.message);
                // jQuery: Fade out and remove
                $('#comment-text-' + id).closest('.comment-card').fadeOut(400, function() {
                    loadComments();
                });
              } else {
                showAlert('danger', response.message);
              }
            },
            error: function() {
              showAlert('danger', 'Delete failed. Please try again.');
            }
          });
        }

        // jQuery: Show alert function
        function showAlert(type, message) {
          const $alert = $('<div>', {
            class: `alert alert-${type} alert-dismissible fade show`,
            role: 'alert',
            html: `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`
          });

          $('.blog-content').prepend($alert);

          // jQuery: Auto-dismiss after 5 seconds
          setTimeout(function() {
            $alert.fadeOut(400, function() {
                $(this).remove();
            });
          }, 5000);
        }

        // Utility function to escape HTML
        function escapeHtml(text) {
          if (!text) return '';
          text = String(text);
          const map = {
              '&': '&amp;',
              '<': '&lt;',
              '>': '&gt;',
              '"': '&quot;',
              "'": '&#039;'
          };
          return text.replace(/[&<>"']/g, m => map[m]);
        }
      });
    </script>
  </body>
</html>