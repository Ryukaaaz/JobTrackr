<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>My Profile</h2>
<pre id="user"></pre>
<!-- <p id = 'user'></p>
<p id = 'email'></p> -->
<button onclick="logout()">Logout</button>

<script>
async function loadProfile() {
    const token = localStorage.getItem('token');

    if (!token) {
        window.location.href = '/';
        return;
    }

    const response = await fetch('/api/user', {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    });

    if (response.status === 401) {
        localStorage.removeItem('token');
        window.location.href = '/';
        return;
    }

    const data = await response.json();
    document.getElementById('user').innerText = JSON.stringify(data, null, 2);
    // document.getElementById('user').innerText = "Name: " + data.name;
    // document.getElementById('email').innerText = "Email: " + data.email;

}

async function logout() {
    const token = localStorage.getItem('token');

    await fetch('/api/logout', {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    });

    localStorage.removeItem('token');
    window.location.href = '/';
}

loadProfile();
</script>

</body>
</html>
