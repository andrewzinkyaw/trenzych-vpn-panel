<?php
require '../config.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Arial;
    margin:40px;
}
.card{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    max-width:700px;
    margin:auto;
}
a{
    color:#00e676;
    text-decoration:none;
}
.btn{
    display:inline-block;
    margin:10px 10px 0 0;
    padding:10px 15px;
    background:#00e676;
    color:#000;
    border-radius:8px;
}
</style>
</head>
<body>

<div class="card">
    <h1>🎉 TRENZYCH VPN Admin</h1>

    <p>Welcome, <b><?php echo $_SESSION['admin']; ?></b></p>

    <hr>

    <a class="btn" href="#">➕ Add Server</a>
    <a class="btn" href="#">🔑 Add Key</a>
    <a class="btn" href="../logout.php">🚪 Logout</a>

</div>

</body>
</html>
