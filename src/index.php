<?php
$conn = new mysqli("db", "testuser", "test123", "testdb");
if ($conn->connect_error) {
    die("Database connection failed");
}

$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');

    if ($name && $email && $mobile) {
        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, mobile) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $email, $mobile);
        $stmt->execute();
        $stmt->close();
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Krushna Jagdale | AI Form</title>

<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

/* ===== AI ANIMATED BACKGROUND ===== */
body {
    min-height: 100vh;
    background: radial-gradient(circle at 20% 20%, #1e3c72, transparent 50%),
                radial-gradient(circle at 80% 80%, #00f2fe, transparent 50%),
                #050b18;
    animation: bgMove 12s ease-in-out infinite alternate;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

@keyframes bgMove {
    0%   { background-position: 0% 0%, 100% 100%; }
    100% { background-position: 100% 0%, 0% 100%; }
}

/* ===== FLOATING AI PARTICLES ===== */
body::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle, rgba(0,255,255,0.25) 1px, transparent 1px);
    background-size: 60px 60px;
    animation: particles 20s linear infinite;
    opacity: 0.15;
    pointer-events: none;
}

@keyframes particles {
    from { background-position: 0 0; }
    to   { background-position: 1000px 1000px; }
}

/* ===== AI CARD ===== */
.card {
    position: relative;
    width: 100%;
    max-width: 420px;
    padding: 36px;
    border-radius: 22px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    box-shadow: 0 30px 70px rgba(0,0,0,0.55);
    animation: floatCard 6s ease-in-out infinite;
    overflow: hidden;
}

@keyframes floatCard {
    0%,100% { transform: translateY(0); }
    50%     { transform: translateY(-10px); }
}

/* ===== AI SCANNING BORDER ===== */
.card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 22px;
    padding: 2px;
    background: linear-gradient(
        120deg,
        transparent,
        #00f2fe,
        transparent
    );
    animation: scan 3s linear infinite;
    mask: linear-gradient(#000 0 0) content-box,
          linear-gradient(#000 0 0);
    mask-composite: exclude;
}

@keyframes scan {
    from { transform: translateX(-100%); }
    to   { transform: translateX(100%); }
}

/* ===== TEXT ===== */
.card h2 {
    color: #ffffff;
    text-align: center;
    font-size: 22px;
    margin-bottom: 8px;
}

.card p {
    text-align: center;
    color: rgba(255,255,255,0.65);
    font-size: 14px;
    margin-bottom: 26px;
}

/* ===== INPUTS ===== */
.field {
    margin-bottom: 18px;
}

.field input {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.18);
    color: #fff;
    font-size: 15px;
    transition: box-shadow 0.3s ease;
}

.field input:focus {
    box-shadow: 0 0 0 2px rgba(0,242,254,0.6);
}

/* ===== BUTTON ===== */
button {
    width: 100%;
    padding: 14px;
    border-radius: 14px;
    border: none;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: #001e2d;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 35px rgba(0,0,0,0.5);
}

/* ===== SUCCESS ===== */
.success {
    margin-top: 22px;
    padding: 12px;
    border-radius: 14px;
    background: rgba(0,255,200,0.18);
    color: #00ffcc;
    text-align: center;
    animation: successPulse 1.5s ease infinite alternate;
}

@keyframes successPulse {
    from { box-shadow: 0 0 10px rgba(0,255,200,0.3); }
    to   { box-shadow: 0 0 22px rgba(0,255,200,0.8); }
}
</style>
</head>

<body>

<div class="card">
    <h2>Welcome to Krushna Jagdale Page</h2>
    <p>AI-powered user registration</p>

    <form method="POST">
        <div class="field">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>
        <div class="field">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>
        <div class="field">
            <input type="tel" name="mobile" placeholder="Mobile Number" required>
        </div>
        <button type="submit">Submit</button>
    </form>

    <?php if ($success): ?>
        <div class="success">✔ Data saved successfully</div>
    <?php endif; ?>
</div>

</body>
</html>
