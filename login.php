<?php
session_start();
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.6.5/minified.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title mb-4">Login</h3>
            <form id="loginForm" novalidate>
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input id="username" name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="register.php">Register</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;

  if (!username || !password) {
    Swal.fire({icon:'warning', title: 'Empty fields', text: 'Both fields are required.'});
    return;
  }

  try {
    const form = new FormData();
    form.append('action', 'login');
    form.append('username', username);
    form.append('password', password);

    const res = await fetch('api.php', { method: 'POST', body: form });
    const json = await res.json();
    if (json.success) {
      Swal.fire({icon:'success', title:'Logged in', timer:1000, showConfirmButton:false}).then(() => {
        window.location.href = 'index.php';
      });
    } else {
      Swal.fire({icon:'error', title:'Error', text: json.message || 'Login failed.'});
    }
  } catch (err) {
    Swal.fire({icon:'error', title:'Network error', text: err.message});
  }
});
</script>
</body>
</html>
