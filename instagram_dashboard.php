<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) && !isset($_GET['login'])) {
    header("Location: signin.php");
    exit();
}

// Handle Google login simulation
if (isset($_GET['login']) && $_GET['login'] === 'google') {
    $_SESSION['user_id'] = 'google_' . uniqid();
    $_SESSION['username'] = $_GET['username'] ?? 'google_user';
    $_SESSION['fullname'] = 'Google User';
    $_SESSION['login_type'] = 'google';
}

// Database configuration
$host = 'localhost';
$dbname = 'instagram_clone';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$success = '';
$errors = [];

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $caption = trim($_POST['caption']);
                $image_url = trim($_POST['image_url']);
                
                if (empty($caption)) {
                    $errors[] = "Caption is required";
                } else {
                    $stmt = $conn->prepare("INSERT INTO posts (user_id, caption, image_url, created_at) VALUES (?, ?, ?, NOW())");
                    if ($stmt->execute([$_SESSION['user_id'], $caption, $image_url])) {
                        $success = "Post created successfully!";
                    }
                }
                break;
                
            case 'update':
                $post_id = $_POST['post_id'];
                $caption = trim($_POST['caption']);
                $image_url = trim($_POST['image_url']);
                
                $stmt = $conn->prepare("UPDATE posts SET caption = ?, image_url = ? WHERE id = ? AND user_id = ?");
                if ($stmt->execute([$caption, $image_url, $post_id, $_SESSION['user_id']])) {
                    $success = "Post updated successfully!";
                }
                break;
                
            case 'delete':
                $post_id = $_POST['post_id'];
                $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
                if ($stmt->execute([$post_id, $_SESSION['user_id']])) {
                    $success = "Post deleted successfully!";
                }
                break;
        }
    }
}

// Fetch all posts
$stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram • Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #000;
            color: #fff;
        }

        .header {
            background-color: #000;
            border-bottom: 1px solid #262626;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 975px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Brush Script MT', cursive;
            font-size: 32px;
            font-weight: 400;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .username {
            font-weight: 600;
            font-size: 14px;
        }

        .logout-btn {
            background-color: transparent;
            border: 1px solid #262626;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .logout-btn:hover {
            background-color: #262626;
        }

        .container {
            max-width: 975px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome-box {
            background-color: #121212;
            border: 1px solid #262626;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }

        .welcome-box h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome-box p {
            color: #a8a8a8;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            background-color: #4267B2;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }

        .crud-section {
            background-color: #121212;
            border: 1px solid #262626;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #262626;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #f0f0f0;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            background-color: #000;
            border: 1px solid #262626;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus,
        textarea:focus {
            border-color: #555;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: #4267B2;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #365899;
        }

        .btn-danger {
            background-color: #ed4956;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c92d3a;
        }

        .btn-edit {
            background-color: #0095f6;
            color: #fff;
            margin-right: 8px;
        }

        .btn-edit:hover {
            background-color: #0081d9;
        }

        .success-message {
            background-color: #1a3a1a;
            border: 1px solid #00c853;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 20px;
            color: #00c853;
            font-size: 14px;
        }

        .error-message {
            background-color: #3a1a1a;
            border: 1px solid #ed4956;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 20px;
            color: #ed4956;
            font-size: 14px;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .post-card {
            background-color: #000;
            border: 1px solid #262626;
            border-radius: 8px;
            overflow: hidden;
        }

        .post-image {
            width: 100%;
            height: 300px;
            background-color: #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-size: 14px;
        }

        .post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-content {
            padding: 15px;
        }

        .post-caption {
            color: #f0f0f0;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .post-date {
            color: #a8a8a8;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .post-actions {
            display: flex;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #a8a8a8;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
        }

        .modal-content {
            background-color: #121212;
            border: 1px solid #262626;
            margin: 5% auto;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            border-radius: 12px;
            position: relative;
        }

        .close {
            color: #a8a8a8;
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">Instagram</div>
            <div class="user-info">
                <span class="username">
                    <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                    <?php if ($_SESSION['login_type'] === 'google'): ?>
                        <span class="badge">GOOGLE</span>
                    <?php endif; ?>
                </span>
                <form action="logout.php" method="POST" style="display: inline;">
                    <button type="submit" class="logout-btn">Log out</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="welcome-box">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>! 👋</h1>
            <p>Manage your Instagram posts from your dashboard</p>
        </div>

        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <div>• <?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="crud-section">
            <h2 class="section-title">Create New Post</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="create">
                
                <div class="form-group">
                    <label>Caption</label>
                    <textarea name="caption" placeholder="Write a caption..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Image URL (optional)</label>
                    <input type="text" name="image_url" placeholder="https://example.com/image.jpg">
                </div>
                
                <button type="submit" class="btn btn-primary">Create Post</button>
            </form>
        </div>

        <div class="crud-section">
            <h2 class="section-title">My Posts (<?php echo count($posts); ?>)</h2>
            
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <h3>No posts yet</h3>
                    <p>Create your first post to get started!</p>
                </div>
            <?php else: ?>
                <div class="posts-grid">
                    <?php foreach ($posts as $post): ?>
                        <div class="post-card">
                            <div class="post-image">
                                <?php if (!empty($post['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="Post image">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </div>
                            <div class="post-content">
                                <div class="post-caption"><?php echo nl2br(htmlspecialchars($post['caption'])); ?></div>
                                <div class="post-date"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></div>
                                <div class="post-actions">
                                    <button class="btn btn-edit" onclick="editPost(<?php echo $post['id']; ?>, '<?php echo addslashes($post['caption']); ?>', '<?php echo addslashes($post['image_url']); ?>')">Edit</button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 class="section-title">Edit Post</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="post_id" id="edit_post_id">
                
                <div class="form-group">
                    <label>Caption</label>
                    <textarea name="caption" id="edit_caption" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="text" name="image_url" id="edit_image_url">
                </div>
                
                <button type="submit" class="btn btn-primary">Update Post</button>
            </form>
        </div>
    </div>

    <script>
        function editPost(id, caption, imageUrl) {
            document.getElementById('edit_post_id').value = id;
            document.getElementById('edit_caption').value = caption;
            document.getElementById('edit_image_url').value = imageUrl;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>