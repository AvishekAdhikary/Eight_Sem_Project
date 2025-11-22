<?php
session_start();
include('../includes/db.php');

if (isset($_POST['login'])) {
    $uname = $_POST['username'];
    $password = $_POST['password'];

    // Update SQL query to use 'admins' table
    $sql = "SELECT admin_id, username, password FROM admins WHERE username=:uname";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uname', $uname, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);

    if ($result && password_verify($password, $result['password'])) {
        $_SESSION['alogin'] = $result['admin_id'];
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">

<head>
    <title>TravelEase | Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: url('data:image/jpeg;base64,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') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 90%;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #333;
            font-weight: 700;
            font-size: 32px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group i {
            position: absolute;
            top: 15px;
            left: 15px;
            color: #2193b0;
        }

        .form-control {
            padding-left: 45px;
            border: none;
            border-bottom: 2px solid #2193b0;
            border-radius: 0;
            background-color: transparent;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #6dd5ed;
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #2193b0, #6dd5ed);
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1c7430, #28a745);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .back {
            margin-top: 20px;
            text-align: center;
        }

        .back a {
            color: darkgreen;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back a:hover {
            color: #6dd5ed;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .login-container::before {
            content: '✈️';
            font-size: 50px;
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            animation: float 3s ease-in-out infinite;
        }

        .back {
            position: absolute;
            top: 20px;
            left: 20px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form method="post">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" class="form-control" placeholder="Enter username"
                    required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter password"
                    required>
            </div>
            <button type="submit" name="login" class="btn btn-primary">Login</button>
        </form>
        <!-- <div class="back">
            <a href="../index.php">Back to Home</a>
        </div> -->
    </div>
    <div class="back">
        <a href="../index.php">Back to Home</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>

</html>