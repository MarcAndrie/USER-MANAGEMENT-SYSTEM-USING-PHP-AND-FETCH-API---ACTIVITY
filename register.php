<?php
// register.php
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
  <title>Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.6.5/minified.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title mb-4">Register</h3>
            <form id="registerForm" novalidate>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Username</label>
                  <input id="username" name="username" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">First name</label>
                  <input id="firstname" name="firstname" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Last name</label>
                  <input id="lastname" name="lastname" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3 form-check align-self-end">
                  <input id="is_admin" name="is_admin" type="checkbox" class="form-check-input">
                  <label for="is_admin" class="form-check-label">Is Admin</label>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Password</label>
                  <input id="password" name="password" type="password" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Confirm password</label>
                  <input id="confirm_password" name="confirm_password" type="password" class="form-control" required>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-success">Register</button>
                <a href="login.php">Back to login</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<script>
const usernameEl = document.getElementById('username');

usernameEl.addEventListener('blur', async () => {
  const username = usernameEl.value.trim();
  if (!username) return;
  // check availability
  try {
    const res = await fetch(`api.php?action=check_username&username=${encodeURIComponent(username)}`);
    const json = await res.json();
    if (json.success && json.exists) {
      Swal.fire({icon:'warning', title:'Username taken', text:'Please choose another username.'});
    }
  } catch (err) {
    // ignore network errors here
    console.error(err);
  }
});

document.getElementById('registerForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const username = document.getElementById('username').value.trim();
  const firstname = document.getElementById('firstname').value.trim();
  const lastname = document.getElementById('lastname').value.trim();
  const is_admin = document.getElementById('is_admin').checked ? '1' : '0';
  const password = document.getElementById('password').value;
  const confirm = document.getElementById('confirm_password').value;

  if (!username || !firstname || !lastname || !password || !confirm) {
    Swal.fire({icon:'warning', title:'Empty fields', text:'All fields are required.'});
    return;
  }
  if (password.length < 8) {
    Swal.fire({icon:'warning', title:'Weak password', text:'Password must be at least 8 characters.'});
    return;
  }
  if (password !== confirm) {
    Swal.fire({icon:'warning', title:'Mismatch', text:'Password and confirm password do not match.'});
    return;
  }

  try {
    const form = new FormData();
    form.append('action', 'register');
    form.append('username', username);
    form.append('firstname', firstname);
    form.append('lastname', lastname);
    form.append('is_admin', is_admin);
    form.append('password', password);
    form.append('confirm_password', confirm);

    const res = await fetch('api.php', { method: 'POST', body: form });
    const json = await res.json();
    if (json.success) {
      Swal.fire({icon:'success', title:'Registered', text: json.message}).then(() => {
        window.location.href = 'login.php';
      });
    } else {
      Swal.fire({icon:'error', title:'Error', text: json.message || 'Registration failed.'});
    }
  } catch (err) {
    Swal.fire({icon:'error', title:'Network error', text: err.message});
  }
});
</script>
</body>
</html>