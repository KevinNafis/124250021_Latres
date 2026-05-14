<?php
session_start();
include "koneksi.php";

/* proses login */
if (isset($_POST['mlogin'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    /* validasi kosong */
    if ($username == "" || $password == "") {

        $error = "Username dan password tidak boleh kosong!";
    } else {

        /* cek user */
        $cek = mysqli_query(
            $conn,
            "SELECT * FROM tusers 
         WHERE username='$username' 
         AND password='$password'"
        );

        /* hitung data */
        $hitung = mysqli_num_rows($cek);

        if ($hitung > 0) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $username;

            echo "
            <script>
                alert('Login berhasil');
                window.location='koleksibuku.php';
            </script>
            ";
        } else {

            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pustaka Digital</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #5564c9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-login {
            width: 400px;
            background: #dfe3f2;
            border-radius: 10px;
            padding: 35px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 0;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            margin-bottom: 25px;
            color: #555;
        }

        .btn-login {
            background-color: #4964f0;
            color: white;
            width: 100%;
        }

        .btn-login:hover {
            background-color: #3d56d6;
            color: white;
        }
    </style>

</head>

<body>

    <div class="card-login">

        <h2 class="title">Pustaka Digital</h2>
        <p class="subtitle">Sistem Perpustakaan Nasional</p>

        <!-- error handling -->
        <?php if (isset($error)) : ?>

            <div class="alert alert-danger text-center p-2">
                <?= $error ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    class="form-control"
                    name="username">
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    class="form-control"
                    name="password">
            </div>

            <button
                type="submit"
                class="btn btn-login"
                name="mlogin">

                Masuk

            </button>

        </form>

    </div>

</body>

</html>