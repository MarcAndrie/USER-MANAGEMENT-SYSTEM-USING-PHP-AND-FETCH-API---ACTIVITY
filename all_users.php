<?php
// all_users.php - admin only
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['is_admin'])) {
    header('Location: index.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Users</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.6.5/minified.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">User Management</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#" id="logoutBtn">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
      <div class="input-group w-50">
        <span class="input-group-text">Search</span>
        <input id="search" class="form-control" placeholder="Search username, firstname, lastname...">
      </div>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped" id="usersTable">
            <thead>
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>First name</th>
                <th>Last name</th>
                <th>Is Admin</th>
                <th>Date added</th>
              </tr>
            </thead>
            <tbody id="usersTbody">
              <!-- filled by JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <!-- Add User Modal -->
  <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="addUserForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Username</label>
            <input id="au_username" name="username" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">First name</label>
            <input id="au_firstname" name="firstname" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Last name</label>
            <input id="au_lastname" name="lastname" class="form-control" required>
          </div>
          <div class="mb-2 form-check">
            <input id="au_is_admin" name="is_admin" type="checkbox" class="form-check-input">
            <label class="form-check-label" for="au_is_admin">Is Admin</label>
          </div>
          <div class="mb-2">
            <label class="form-label">Password</label>
            <input id="au_password" name="password" type="password" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Confirm password</label>
            <input id="au_confirm_password" name="confirm_password" type="password" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </form>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function fetchUsers() {
  try {
    const res = await fetch('api.php?action=get_users');
    if (!res.ok) {
      const json = await res.json().catch(()=>({}));
      throw new Error(json.message || 'Failed to fetch users');
    }
    const json = await res.json();
    if (!json.success) throw new Error(json.message || 'Failed to fetch users');
    return json.users || [];
  } catch (err) {
    Swal.fire({icon:'error', title:'Error', text: err.message});
    return [];
  }
}

function renderUsers(users) {
  const tbody = document.getElementById('usersTbody');
  tbody.innerHTML = '';
  users.forEach(u => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${u.id}</td>
      <td>${escapeHtml(u.username)}</td>
      <td>${escapeHtml(u.firstname)}</td>
      <td>${escapeHtml(u.lastname)}</td>
      <td>${u.is_admin == 1 ? 'Yes' : 'No'}</td>
      <td>${escapeHtml(u.date_added)}</td>
    `;
    tbody.appendChild(tr);
  });
}

function escapeHtml(s) {
  return String(s || '').replace(/[&<>"']/g, function (m) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]);
  });
}

// search filter
document.getElementById('search').addEventListener('input', function () {
  const q = this.value.trim().toLowerCase();
  const rows = document.querySelectorAll('#usersTbody tr');
  rows.forEach(r => {
    r.style.display = q === '' ? '' : (r.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none');
  });
});

// initial load
let allUsers = [];
(async () => {
  allUsers = await fetchUsers();
  renderUsers(allUsers);
})();

// add user form
document.getElementById('addUserForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const username = document.getElementById('au_username').value.trim();
  const firstname = document.getElementById('au_firstname').value.trim();
  const lastname = document.getElementById('au_lastname').value.trim();
  const is_admin = document.getElementById('au_is_admin').checked ? '1' : '0';
  const password = document.getElementById('au_password').value;
  const confirm = document.getElementById('au_confirm_password').value;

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

  // check username availability
  try {
    const check = await fetch(`api.php?action=check_username&username=${encodeURIComponent(username)}`);
    const js = await check.json();
    if (js.success && js.exists) {
      Swal.fire({icon:'warning', title:'Username taken', text:'Please choose another username.'});
      return;
    }
  } catch (err) {
    console.error(err);
  }

  const form = new FormData();
  form.append('action', 'add_user');
  form.append('username', username);
  form.append('firstname', firstname);
  form.append('lastname', lastname);
  form.append('is_admin', is_admin);
  form.append('password', password);
  form.append('confirm_password', confirm);

  try {
    const res = await fetch('api.php', { method: 'POST', body: form });
    const json = await res.json();
    if (json.success) {
      Swal.fire({icon:'success', title:'Added', text: json.message || 'User added.'});
      // close modal
      const modalEl = document.getElementById('addUserModal');
      const modal = bootstrap.Modal.getInstance(modalEl);
      modal.hide();
      // refresh list
      allUsers = await fetchUsers();
      renderUsers(allUsers);
      // reset form
      document.getElementById('addUserForm').reset();
    } else {
      Swal.fire({icon:'error', title:'Error', text: json.message || 'Could not add user.'});
    }
  } catch (err) {
    Swal.fire({icon:'error', title:'Network error', text: err.message});
  }
});

// logout handler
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