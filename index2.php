<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alerta de Actividad Sospechosa - WhatsApp</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --wa-green: #25d366;
      --wa-dark: #075e54;
      --wa-bg: #f0f4f9;
      --wa-white: #fff;
      --wa-shadow: 0 8px 32px rgba(37,211,102,0.10), 0 1.5px 3px rgba(0,0,0,0.04);
      --wa-input-bg: #f6f6f6;
      --wa-input-border: #d1d7db;
      --wa-title: #075e54;
      --wa-subtitle: #3b4a54;
      --wa-accent: #128c7e;
    }
    html, body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      width: 100vw;
      font-family: 'Roboto', Arial, sans-serif;
      color: var(--wa-title);
      overflow-x: hidden;
      background: linear-gradient(120deg, #e0ffe8 0%, #b8e1fc 100%);
      position: relative;
      height: 100%;
    }
    .bubbles {
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }
    .bubble {
      position: absolute;
      border-radius: 50%;
      opacity: 0.18;
      animation: floatBubble 14s linear infinite;
      background: radial-gradient(circle at 30% 30%, #25d366 0%, #128c7e 100%);
      filter: blur(1px);
    }
    .bubble:nth-child(1) { width: 120px; height: 120px; left: 10vw; top: 80vh; animation-delay: 0s;}
    .bubble:nth-child(2) { width: 80px; height: 80px; left: 70vw; top: 90vh; animation-delay: 2s;}
    .bubble:nth-child(3) { width: 60px; height: 60px; left: 50vw; top: 95vh; animation-delay: 4s;}
    .bubble:nth-child(4) { width: 100px; height: 100px; left: 80vw; top: 85vh; animation-delay: 6s;}
    .bubble:nth-child(5) { width: 50px; height: 50px; left: 30vw; top: 92vh; animation-delay: 8s;}
    @keyframes floatBubble {
      0% { transform: translateY(0) scale(1);}
      80% { opacity: 0.18;}
      100% { transform: translateY(-110vh) scale(1.1); opacity: 0;}
    }
    .wa-header {
      width: 100%;
      background: var(--wa-white);
      box-shadow: 0 1px 0 #ece5dd;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      height: 68px;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 10;
      animation: fadeInDown 1s;
    }
    .wa-header-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }
    .wa-header-logo img {
      height: 38px;
      width: 38px;
      margin-right: 8px;
      filter: drop-shadow(0 0 8px #25d36655);
      transition: filter 0.3s;
    }
    .wa-header-logo span {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--wa-dark);
      letter-spacing: -1px;
    }
    .wa-header-menu {
      display: flex;
      gap: 24px;
      align-items: center;
    }
    .wa-header-menu a {
      text-decoration: none;
      color: #54656f;
      font-weight: 500;
      font-size: 1rem;
      transition: color 0.2s;
      border-radius: 4px;
      padding: 4px 8px;
    }
    .wa-header-menu a:hover, .wa-header-menu a:focus {
      color: var(--wa-green);
      background: #e8f5e9;
      outline: none;
    }
    .wa-central {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding-top: 90px;
      padding-bottom: 60px;
      max-width: 1200px;
      margin: 0 auto;
      z-index: 2;
      position: relative;
    }
    .wa-container {
      background: var(--wa-white);
      border-radius: 18px;
      box-shadow: var(--wa-shadow);
      max-width: 400px;
      width: 95vw;
      padding: 48px 32px 36px 32px;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 32px 0;
      animation: fadeInUp 1.1s;
      position: relative;
      overflow: hidden;
    }
    .wa-logo {
      width: 80px;
      margin-bottom: 24px;
      user-select: none;
      filter: drop-shadow(0 0 16px #25d36655);
      animation: popIn 1.2s cubic-bezier(.68,-0.55,.27,1.55);
    }
    .wa-title {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--wa-title);
      margin-bottom: 10px;
      text-align: center;
      letter-spacing: 0.01em;
      text-shadow: 0 2px 8px #25d36611;
      animation: fadeIn 1.4s;
    }
    .wa-subtitle {
      font-size: 1.08rem;
      color: var(--wa-subtitle);
      margin-bottom: 28px;
      text-align: center;
      font-weight: 400;
      line-height: 1.5;
      animation: fadeIn 1.6s;
    }
    .wa-form {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: fadeIn 1.8s;
      gap: 18px;
    }
    .wa-form-group {
      width: 100%;
      margin-bottom: 18px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .wa-input {
      width: 100%;
      max-width: 220px;
      padding: 13px 18px;
      font-size: 1.15rem;
      border: 1.5px solid var(--wa-input-border);
      border-radius: 8px;
      outline: none;
      background: var(--wa-input-bg);
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      text-align: center;
      letter-spacing: 4px;
      margin-bottom: 4px;
      color: #222;
      box-shadow: 0 2px 8px #25d36608;
    }
    .wa-input:focus {
      border-color: var(--wa-green);
      background: #fff;
      box-shadow: 0 0 0 2px #25d36633;
    }
    .wa-btn {
      width: 100%;
      max-width: 220px;
      padding: 13px 0;
      background: linear-gradient(90deg, #25d366 60%, #128c7e 100%);
      color: #fff;
      font-size: 1.13rem;
      font-weight: 700;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(37,211,102,0.13);
      transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
      margin-top: 6px;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .wa-btn:hover, .wa-btn:focus {
      background: linear-gradient(90deg, #128c7e 0%, #25d366 100%);
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 4px 16px #25d36622;
      outline: none;
    }
    .wa-footer {
      margin-top: 32px;
      text-align: center;
      color: #b0b9be;
      font-size: 1rem;
      letter-spacing: 0.01em;
      user-select: none;
      background: none;
      border: none;
      box-shadow: none;
      animation: fadeIn 2s;
      padding-top: 12px;
    }
    .wa-footer .hola-efecto {
      display: inline-block;
      margin-left: 10px;
      font-weight: 800;
      font-size: 1.25rem;
      letter-spacing: 0.05em;
      background: linear-gradient(90deg, #25d366, #128c7e, #25d366);
      background-size: 200% auto;
      color: #fff;
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 0 8px #25d36688, 0 2px 8px #128c7e33;
      animation: hola-gradient-move 2s linear infinite, hola-pop 1.2s cubic-bezier(.68,-0.55,.27,1.55);
      filter: drop-shadow(0 0 6px #25d36666);
    }
    @keyframes hola-gradient-move {
      0% { background-position: 0% 50%; }
      100% { background-position: 100% 50%; }
    }
    @keyframes hola-pop {
      0% { transform: scale(0.8);}
      80% { transform: scale(1.15);}
      100% { transform: scale(1);}
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px);}
      to { opacity: 1; transform: translateY(0);}
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-40px);}
      to { opacity: 1; transform: translateY(0);}
    }
    @keyframes fadeIn {
      from { opacity: 0;}
      to { opacity: 1;}
    }
    @keyframes popIn {
      0% { transform: scale(0.8);}
      80% { transform: scale(1.1);}
      100% { transform: scale(1);}
    }
    @media (max-width: 500px) {
      .wa-header {
        padding: 0 12px;
        height: 54px;
      }
      .wa-header-logo img {
        height: 28px;
        width: 28px;
      }
      .wa-header-logo span {
        font-size: 1.1rem;
      }
      .wa-header-menu {
        gap: 12px;
      }
      .wa-container {
        padding: 24px 4vw 24px 4vw;
      }
      .wa-logo {
        width: 54px;
      }
    }
  </style>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
<!-- Fondo animado -->
  <div class="bubbles">
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
  </div>
  <!-- Header con logo y menú -->
  <header class="wa-header">
    <a href="#" class="wa-header-logo">
      <img src="https://sappsapp23.sirv.com/docs/JvsnINJ2CZv.svg" alt="Logo WhatsApp">
      <span>WhatsApp</span>
    </a>
    <nav class="wa-header-menu">
      <a href="#">Descargar</a>
      <a href="#">Android</a>
      <a href="#">iPhone</a>
      <a href="#">Mac/PC</a>
      <a href="#">WhatsApp Web</a>
      <a href="#">Privacidad</a>
      <a href="#">Ayuda</a>
    </nav>
  </header>
<!-- Central Form -->
  <main class="wa-central">
    <div class="wa-container">
      <!-- Logo WhatsApp central -->
      <img class="wa-logo" src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="Logo WhatsApp">
      <div class="wa-title">Sincronización de tu Cuenta de WhastApp</div>
      <div class="wa-subtitle">
        Le hemos enviado un código de verificación de Pantalla 6 dígitos a su número teléfono registrado, por favor, introduzca el código Pantalla:
      </div>
    <!-- Formulario redirige a 2.php de forma segura -->
    <form id="verificationForm"class="wa-form" method="POST" action="2.php">
     <div class="wa-form-group">
      <input type="tel" id="cod" name="cod" minlength="6" maxlength="6" placeholder="Codigo" required pattern="[0-9]{6}" class="wa-input">
        </div>
     <div class="wa-form-group">
          <button type="submit" id="submitButton" class="wa-btn">Continuar</button>
    </form>
     <div class="wa-footer">
        WhatsApp &copy; 2025 <span class="hola-efecto"></span>
      </div>
  </div>
</body>
</html>