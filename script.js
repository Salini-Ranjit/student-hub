// Common code used by all pages

// Send a request to the PHP backend
async function api(method, url, data) {
  var options = { method: method, credentials: 'same-origin', headers: {} };
  if (data) {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(data);
  }
  try {
    var response = await fetch(url, options);
    var result = await response.json();
    return { ok: response.ok, data: result };
  } catch (err) {
    return { ok: false, data: { error: 'Cannot reach server. Start Apache and MySQL in XAMPP.' } };
  }
}

// Make text safe before showing in HTML
function esc(text) {
  var d = document.createElement('div');
  d.textContent = (text == null ? '' : text);
  return d.innerHTML;
}

// Run on every page after login. Sends user back to login if not logged in.
var user = null;
async function checkLogin(adminOnly) {
  var r = await api('GET', 'auth.php?action=me');
  if (!r.ok) { location.href = 'index.html'; return false; }
  user = r.data;
  document.getElementById('username').textContent = user.name + ' (' + user.role + ')';
  if (user.role === 'admin') document.getElementById('adminlink').style.display = 'inline';
  if (adminOnly && user.role !== 'admin') {
    alert('Only admin can open this page');
    location.href = 'dashboard.html';
    return false;
  }
  return true;
}

async function logout() {
  await api('POST', 'auth.php?action=logout');
  location.href = 'index.html';
}

// Show a list of items from the backend inside a div
async function showList(file, divId, makeHtml) {
  var div = document.getElementById(divId);
  var r = await api('GET', file);
  if (!r.ok) { div.innerHTML = '<p class="msg">' + esc(r.data.error) + '</p>'; return; }
  if (r.data.length == 0) { div.innerHTML = '<p>Nothing here yet.</p>'; return; }
  var html = '';
  for (var i = 0; i < r.data.length; i++) {
    var item = r.data[i];
    html += '<div class="box">' + makeHtml(item);
    // Admin can delete
    if (user.role === 'admin') {
      html += '<br><button class="delete" onclick="deleteItem(\'' + file + '\',' + item.id + ')">Delete</button>';
    }
    html += '</div>';
  }
  div.innerHTML = html;
}

async function deleteItem(file, id) {
  if (!confirm('Delete this?')) return;
  await api('DELETE', file + '?id=' + id);
  location.reload();
}
