<?php
include('db_connect.php'); 
session_start();

if(isset($_POST['login'])){
    $u = $conn->real_escape_string($_POST['u']); 
    $p = $conn->real_escape_string($_POST['p']);
    $res = $conn->query("SELECT * FROM login WHERE account='$u' AND password='$p'");
    
    if($res->num_rows > 0){ 
        $_SESSION['user'] = $u; 
        header("Location: index.php"); 
    } else { 
        $err = "Invalid Username or Password!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Green Life Clinic</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Cinematic Login Page Specific Styles */
        body.login-body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('background.jpg'); /* Replace with a high-res medical/nature image */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 350px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            animation: fadeIn 1.2s ease-out;
        }

        .login-card h2 { color: #fff; margin-bottom: 30px; font-weight: 300; letter-spacing: 2px; }

        .login-card input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            outline: none;
        }

        .login-card input::placeholder { color: rgba(255, 255, 255, 0.7); }

        .login-card button {
            width: 100%;
            background: #28a745;
            padding: 12px;
            border-radius: 10px;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-card button:hover { background: #218838; transform: translateY(-2px); }

        .error-msg { color: #ff6b6b; font-size: 0.9em; margin-bottom: 15px; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="login-body">
    <div class="login-card">
       <img src="logo.png" alt="Logo" 
     style="position: fixed; top: 10px; left: 10px; 
            height: 50px; width: 50px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #ccc; /* Optional: adds a border around the circle */
            z-index: 1000;">
 <h2>GREEN LIFE</h2>
        
        <?php if(isset($err)) echo "<p class='error-msg'>$err</p>"; ?>

        <form method="POST">
            <input type="text" name="u" placeholder="Username" required>
            <input type="password" name="p" placeholder="Password" required>
            <button type="submit" name="login">Access System</button>
        </form>
    </div>
</body>
</html>
