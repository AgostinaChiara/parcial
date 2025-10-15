<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bd_productos");
if ($conn->connect_error) {
  die("error de conexion: " . $conn->connect_error);
}

$username = "";
if (isset($_COOKIE['ultimo_usuario'])) {
  $username = $_COOKIE['ultimo_usuario'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  if (!empty($user) && !empty($pass)) {
    $sql = "SELECT id, username, password FROM usuarios WHERE username=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
      $fila = $resultado->fetch_assoc();
      $_SESSION['usuario_id'] = $fila['id'];

      setcookie("ultimo_usuario", $user, time() + (7 * 24 * 60 * 60));

      header("Location: productos.php");
      exit();
    } else {
      $error = "usuario o contraseña incorrectos";
    }
  } else {
    $error = "complete todos los campos";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>48843 Chiara Agostina - login.php</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <h2>Inicio de Sesion</h2>
  <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

  <form method="post" action="">
    <label>Usuario</label>
    <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>

    <label>Contraseña</label>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Ingresar">
  </form>
</body>

</html>