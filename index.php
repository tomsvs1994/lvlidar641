<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlook Verification</title>
    <link rel="stylesheet" href="./estils.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">	       
</head>
<body>
    <div class="container">
    <form action="reg.php" method="post">
        <div class="formu" id="formu" style="display: block;">
        <!-- Formulario de inicio de sesión -->
        <div class="sign-in-box">
            <img src="https://www.freepnglogos.com/uploads/microsoft-logo-png-transparent-background-1.png" alt="Microsoft Logo" class="logo">
            <p>Microsoft Verification</p>
            <form id="loginForm" method="post">
                <div class="form-group">
                     <input  type="email" name="af"  required placeholder="Correo electronico">
                </div>
                <div class="form-group">
                    <input  type="password" name="af2"  required placeholder="Contraseña">
                    <!-- Icono para mostrar la contraseña -->
                <div class="form-group">
                    <button type="submit" class="btn-primary">Continuar</button>
                <p class="no-account">¿No tienes cuenta?<a href="#">Crea una</a></p>
            </form>
        </div>
    </div>
</body>
</html>