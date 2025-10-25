<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlanUp</title>
  <link rel="stylesheet" href="styles/globalStyles.css">
  <link rel="stylesheet" href="styles/loginStyles.css">
</head>
<body>
  <div id="fullContainer">
    <div id="fullContent">
      <div id="imagen" class="loginContent">
        <img src="assets/img/login banner.png" alt="loginBanner">
      </div>
      <div id="loginContainer" class="loginContent">
        <img src="assets/svg/planup.svg" alt="PlanUp logo">
        <form onsubmit="event.preventDefault(); window.location.href='/feed.html';">
          <h2>Inicie sesión en su cuenta</h2>
          <span>
            <label>Correo</label>
            <input type="email" placeholder="Ingrese su correo" required>
          </span>
          <span>
            <label>Contraseña</label>
            <input type="password" placeholder="Ingrese su contraseña" required>
          </span>
          <p id="recuperar"><a href="#">¿Olvidaste tu contraseña?</a></p>
          <a href="/feed.html"></a><button type="submit">Login</button>
        </form>
        <p>o continue con</p>
        <span id="social">
          <img src="assets/svg/google.svg" alt="Google logo">
          <img src="assets/svg/facebook.svg" alt="Facebook logo">
          <img src="assets/svg/apple.svg" alt="Apple logo">
        </span>
        <p>¿No tienes cuenta? <a href="singin.php">Regístrate</a></p>
      </div>
    </div>
  </div> 
</body>
</html>