<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navbar</title>
    <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<nav class="admin-navbar">
    <div class="nav-brand">
        <i class="fa-brands fa-black-tie"></i>
    </div>

    <!-- Menu button (mobile) -->
    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <ul class="nav-links" id="navLinks">
        <li><a href="{{ route('admin.orders.index') }}">Orders</a></li>
        <li><a href="{{ route('admin.dashboard') }}">Categories</a></li>
        <li><a href="{{ route('admin.subcategories') }}">Subcategories</a></li>
        <li><a href="{{ route('admin.product') }}">Products</a></li>
    </ul>
</nav>

<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>

</body>
</html>


<style>
:root {
    --primary: #1d4ed8;
    --primary-dark: #0a2a63;

    --secondary: #0f172a;
    --secondary-light: #1e293b;
    --secondary-dark: #0a0f1f;

    --text-dark: #0f172a;
    --text: #1e293b;
    --text-light: #64748b;
    --text-white: #ffffff;

    --background: #ffffff;
    --background-light: #f8fafc;

    --border: #e2e8f0;
    --shadow: rgba(0, 0, 0, 0.15);
}

/* RESET */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    width: 100%;
    overflow-x: hidden;
}

/* NAVBAR */
.admin-navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: var(--secondary);
    padding: 12px 16px;
    position: relative;
}

/* BRAND */
.nav-brand {
    color: var(--text-white);
    font-size: 20px;
    font-weight: bold;
}

/* MENU BUTTON */
.menu-toggle {
    display: none;
    font-size: 26px;
    color: var(--text-white);
    cursor: pointer;
}

/* LINKS */
.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

/* LINK STYLES */
.nav-links li a {
    color: var(--text-white);
    text-decoration: none;
    font-size: 16px;
    padding: 6px 10px;
    border-radius: 4px;
    transition: background 0.2s ease;
}

.nav-links li a:hover {
     color: var(--primary);
}

/* 📱 MOBILE VIEW */
@media (max-width: 768px) {

    .menu-toggle {
        display: block;
    }

    .nav-links {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background-color: var(--secondary);
        flex-direction: column;
        align-items: center;
        display: none;
    }

    .nav-links.active {
        display: flex;
    }

    .nav-links li {
        width: 100%;
        text-align: center;
        padding: 12px 0;
    }
}
</style>
