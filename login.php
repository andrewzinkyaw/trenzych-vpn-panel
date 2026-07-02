<?php
require 'config.php';

if (isLoggedIn()) {
    header("Location: admin/");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["admin"] = $user["username"];

        header("Location: admin/");
        exit;

    } else {

        $error = "Invalid Username or Password";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TRENZYCH VPN - Admin Login</title>

<style>

body{
background:#0f172a;
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.box{

width:350px;
background:#1e293b;
padding:30px;
border-radius:15px;
box-shadow:0 0 20px rgba(0,0,0,.4);

}

h2{

color:#00e676;
text-align:center;

}

input{

width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:8px;
background:#334155;
color:white;
box-sizing:border-box;

}

button{

width:100%;
padding:12px;
background:#00e676;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;

}

.error{

color:red;
text-align:center;
margin-bottom:10px;

}

</style>

</head>

<body>

<div class="box">

<h2>TRENZYCH VPN</h2>

<?php
if($error){
echo "<div class='error'>$error</div>";
}
?>

<form method="post">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit">

Login

</button>

</form>

</div>

</body>
</html>
