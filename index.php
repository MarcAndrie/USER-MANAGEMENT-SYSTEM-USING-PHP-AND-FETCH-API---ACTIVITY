<?php
// index.php - welcome page (requires login)
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE);
$firstname = htmlspecialchars($_SESSION['firstname'], ENT_QUOTES | ENT_SUBSTITUTE);
$lastname = htmlspecialchars($_SESSION['lastname'], ENT_QUOTES | ENT_SUBSTITUTE);
$is_admin = !empty($_SESSION['is_admin']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Welcome</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.6.5/minified.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="#">User Management</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <?php if ($is_admin): ?>
            <li class="nav-item"><a class="nav-link" href="all_users.php">All Users</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="#" id="logoutBtn">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="card-title">Hello there <?= $username ?></h1>
        <p class="card-text">Welcome back, <?= $firstname . ' ' . $lastname ?>.</p>
      </div>
    </div>
  </main>

<script>
document.getElementById('logoutBtn').addEventListener('click', async function (e) {
  e.preventDefault();
  try {
    const form = new FormData();
    form.append('action', 'logout');
    const res = await fetch('api.php', { method: 'POST', body: form });
    const json = await res.json();
    if (json.success) {
      location.href = 'login.php';
    } else {
      Swal.fire({icon:'error', title:'Error', text: json.message || 'Logout failed.'});
    }
  } catch (err) {
    Swal.fire({icon:'error', title:'Network error', text: err.message});
  }
});
</script>
</body>
</html>