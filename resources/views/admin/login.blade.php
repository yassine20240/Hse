<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ================= ROOT ================= */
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

    --btn-primary: var(--primary);
    --btn-primary-hover: var(--primary-dark);
}

/* ================= RESET ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", system-ui, sans-serif;
}

/* ================= BODY ================= */
body {
    background: var(--background-light);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ================= LOGIN WRAPPER ================= */
.login-wrapper {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

/* ================= LOGO ================= */
.logo {
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 700;
    color: var(--primary);
}

/* ================= CARD ================= */
.login-card {
    background: var(--background);
    /* border-radius: 10px; */
    padding: 35px 30px;
    box-shadow: 0 10px 25px var(--shadow);
}

/* ================= TITLES ================= */
.login-card h2 {
    text-align: center;
    color: var(--text-dark);
    margin-bottom: 5px;
}

.login-card p {
    text-align: center;
    color: var(--text-light);
    font-size: 14px;
    margin-bottom: 25px;
}

/* ================= FORM ================= */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
    color: var(--text);
}

.form-group input {
    width: 100%;
    height: 44px;
    padding: 0 12px;
    /* border-radius: 6px; */
    border: 1px solid var(--border);
    font-size: 14px;
}

.form-group input:focus {
    outline: none;
    border-color: var(--primary);
}

/* ================= REMEMBER ================= */
.remember {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: var(--text);
    margin-bottom: 20px;
}

/* ================= BUTTON ================= */
.login-btn {
    width: 100%;
    height: 44px;
    border: none;
    /* border-radius: 6px; */
    background: var(--btn-primary);
    color: var(--text-white);
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: var(--btn-primary-hover);
}

/* ================= FOOTER ================= */
.login-footer {
    text-align: center;
    margin-top: 18px;
    font-size: 14px;
}

.login-footer a {
    color: var(--primary);
    text-decoration: none;
}

.login-footer a:hover {
    text-decoration: underline;
}

/* ================= ERROR ================= */
.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 480px) {
    .login-card {
        padding: 25px 20px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">

    <div class="logo">
      Admin/Login
    </div>

    <div class="login-card">

        <h2>Login to Your Account</h2>
        <p>Enter your username & password to login</p>

        {{-- ERROR --}}
        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Entrez le nom d’utilisateur" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Entrez le mot de passe" required>
            </div>

        

            <button class="login-btn" type="submit">
                Login
            </button>
        </form>

       

    </div>
</div>

</body>
</html>
