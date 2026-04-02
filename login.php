<?php
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($password == "fican"){
        $_SESSION['login'] = true;
        $_SESSION['email'] = $email;
        header("Location: tiket.php");
        exit;
    } else {
        $error = "Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 300px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
}
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
}
button {
    width: 100%;
    padding: 10px;
    background: #6a82fb;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
.error {
    color: red;
    text-align: center;
}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Masukkan Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>

</div>
</body>
</html>