<?php
// public/users.php - User management (Super Admin only)
require_once __DIR__ . '/../src/auth.php';
requirePermission('manage_users');

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    require_once __DIR__ . '/../src/pagination.php';
    $q = $_GET['q'] ?? '';
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblusers WHERE username LIKE :q OR full_name LIKE :q OR email LIKE :q");
    $countStmt->execute([':q' => '%' . $q . '%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt = $pdo->prepare("SELECT * FROM tblusers WHERE username LIKE :q OR full_name LIKE :q OR email LIKE :q ORDER BY user_id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-users"></i> Users</h2></div>';
    echo '<div class="action-group">';
    echo '<a class="btn primary" href="users.php?action=add"><i class="fas fa-plus"></i> Add User</a>';
    echo '<form class="inline" method="get" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input class="search-input" name="q" value="' . h($q) . '" placeholder="Search users..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead><tbody>';
    foreach ($rows as $r) {
        $roleClass = $r['role'] === 'super_admin' ? 'danger' : ($r['role'] === 'faculty' ? 'secondary' : 'ghost');
        $statusBadge = $r['is_active'] ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>';
        echo '<tr>';
        echo '<td>' . h($r['user_id']) . '</td>';
        echo '<td>' . h($r['username']) . '</td>';
        echo '<td>' . h($r['full_name']) . '</td>';
        echo '<td>' . h($r['email']) . '</td>';
        echo '<td><span class="badge ' . $roleClass . '">' . h(ucfirst(str_replace('_', ' ', $r['role']))) . '</span></td>';
        echo '<td>' . $statusBadge . '</td>';
        echo '<td>' . ($r['last_login'] ? h($r['last_login']) : 'Never') . '</td>';
        echo '<td class="actions">';
        echo '<a class="btn ghost" href="users.php?action=edit&id=' . h($r['user_id']) . '">Edit</a> ';
        if ($r['user_id'] != $_SESSION['user_id']) {
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'users.php?action=delete&id=' . h($r['user_id']) . '&csrf_token=' . h(generateCSRFToken()) . '\')">Delete</a>';
        }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' users</div>';
    include __DIR__ . '/../src/footer.php';
    exit;
}

if ($action === 'add' || $action === 'edit') {
    $errors = [];
    $id = $_GET['id'] ?? null;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireCSRF();
        $username = trim($_POST['username'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
        $role = $_POST['role'] ?? 'student';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $password = $_POST['password'] ?? '';
        
        if (!$username) $errors[] = 'Username required';
        if (!$full_name) $errors[] = 'Full name required';
        if ($action === 'add' && !$password) $errors[] = 'Password required';
        if ($password && strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
        
        // Check unique username
        if ($username) {
            $check = $pdo->prepare('SELECT user_id FROM tblusers WHERE username = :u AND user_id != :id');
            $check->execute([':u' => $username, ':id' => $id ?? 0]);
            if ($check->fetch()) $errors[] = 'Username already exists';
        }
        
        if (empty($errors)) {
            if ($action === 'add') {
                $stmt = $pdo->prepare('INSERT INTO tblusers (username, password_hash, full_name, email, role, is_active) VALUES (:u, :p, :fn, :e, :r, :a)');
                $stmt->execute([':u' => $username, ':p' => hashPassword($password), ':fn' => $full_name, ':e' => $email, ':r' => $role, ':a' => $is_active]);
                logAudit($_SESSION['user_id'], 'create', 'tblusers', $pdo->lastInsertId(), "Created user: $username");
            } else {
                if ($password) {
                    $stmt = $pdo->prepare('UPDATE tblusers SET username=:u, password_hash=:p, full_name=:fn, email=:e, role=:r, is_active=:a WHERE user_id=:id');
                    $stmt->execute([':u' => $username, ':p' => hashPassword($password), ':fn' => $full_name, ':e' => $email, ':r' => $role, ':a' => $is_active, ':id' => $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE tblusers SET username=:u, full_name=:fn, email=:e, role=:r, is_active=:a WHERE user_id=:id');
                    $stmt->execute([':u' => $username, ':fn' => $full_name, ':e' => $email, ':r' => $role, ':a' => $is_active, ':id' => $id]);
                }
                logAudit($_SESSION['user_id'], 'update', 'tblusers', $id, "Updated user: $username");
            }
            header('Location: users.php');
            exit;
        }
    } else {
        if ($action === 'edit') {
            $stmt = $pdo->prepare('SELECT * FROM tblusers WHERE user_id = :id');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            $username = $row['username'];
            $full_name = $row['full_name'];
            $email = $row['email'];
            $role = $row['role'];
            $is_active = $row['is_active'];
        } else {
            $username = '';
            $full_name = '';
            $email = '';
            $role = 'student';
            $is_active = 1;
        }
    }
    
    include __DIR__ . '/../src/header.php';
    echo '<h2>' . ($action === 'add' ? '<i class="fas fa-plus"></i> Add New' : '<i class="fas fa-edit"></i> Edit') . ' User</h2>';
    if ($errors) echo '<div class="error-box">' . implode('<br>', array_map('h', $errors)) . '</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-lock"></i> Account Credentials</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Username</label>
                    <input name="username" value="<?= h($username) ?>" placeholder="Enter username" required>
                </div>
                <div class="form-row <?= $action === 'add' ? 'required' : '' ?>">
                    <label>Password<?= $action === 'edit' ? ' (leave blank to keep current)' : '' ?></label>
                    <input type="password" name="password" placeholder="<?= $action === 'edit' ? '••••••••' : 'Min 6 characters' ?>">
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-user"></i> User Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Full Name</label>
                    <input name="full_name" value="<?= h($full_name) ?>" placeholder="Juan Dela Cruz" required>
                </div>
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= h($email) ?>" placeholder="user@email.com">
                </div>
                <div class="form-row">
                    <label>Role</label>
                    <select name="role">
                        <option value="student" <?= $role === 'student' ? 'selected' : '' ?>><i class="fas fa-graduation-cap"></i> Student</option>
                        <option value="faculty" <?= $role === 'faculty' ? 'selected' : '' ?>><i class="fas fa-chalkboard-user"></i> Faculty</option>
                        <option value="super_admin" <?= $role === 'super_admin' ? 'selected' : '' ?>><i class="fas fa-crown"></i> Super Admin</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Status</label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" <?= $is_active ? 'checked' : '' ?>>
                        Account is Active
                    </label>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save User</button>
            <a class="btn secondary" href="users.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if ($action === 'delete') {
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) {
        die('Invalid CSRF token');
    }
    $id = $_GET['id'];
    if ($id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare('SELECT username FROM tblusers WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        $pdo->prepare('DELETE FROM tblusers WHERE user_id = :id')->execute([':id' => $id]);
        logAudit($_SESSION['user_id'], 'delete', 'tblusers', $id, "Deleted user: " . ($user['username'] ?? 'unknown'));
    }
    header('Location: users.php');
    exit;
}
