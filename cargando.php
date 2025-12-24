<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cargando - WhatsApp </title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --wa-green: #25d366;
      --wa-dark: #075e54;
      --wa-bg: #f0f4f9;
      --wa-white: #fff;
      --wa-shadow: 0 8px 32px rgba(37,211,102,0.10), 0 1.5px 3px rgba(0,0,0,0.04);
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
    /* Fondo animado con burbujas */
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
    .loading-container {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--wa-title);
      min-height: 100vh;
      z-index: 2;
      position: relative;
    }
    .loading-box {
      background: var(--wa-white);
      border-radius: 18px;
      padding: 48px 36px 36px 36px;
      box-shadow: var(--wa-shadow);
      display: flex;
      flex-direction: column;
      align-items: center;
      min-width: 320px;
      max-width: 90vw;
      margin-top: 40px;
      animation: fadeInUp 1.1s;
      position: relative;
      overflow: hidden;
    }
    .loading-box img {
      width: 80px;
      margin-bottom: 20px;
      user-select: none;
      filter: drop-shadow(0 0 16px #25d36655);
      animation: popIn 1.2s cubic-bezier(.68,-0.55,.27,1.55);
    }
    .loading-text {
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: var(--wa-title);
      font-weight: 700;
      text-shadow: 0 2px 8px #25d36611;
      animation: fadeIn 1.4s;
    }
    .progress-bar {
      width: 80%;
      max-width: 400px;
      height: 20px;
      background-color: #e8f5e9;
      border-radius: 10px;
      overflow: hidden;
      position: relative;
      margin-bottom: 10px;
      box-shadow: 0 2px 8px #25d36611;
    }
    .progress-bar-inner {
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, #25d366 60%, #128c7e 100%);
      border-radius: 10px;
      animation: loading 25s ease-in-out forwards;
    }
    .loading-detail {
      font-size: 1rem;
      margin-top: 20px;
      color: var(--wa-subtitle);
      font-weight: 400;
      animation: fadeIn 1.6s;
    }
    @keyframes loading {
      0% { width: 0; }
      100% { width: 100%; }
    }
    .spinner {
      margin-top: 30px;
      width: 40px;
      height: 40px;
      border: 4px solid #e8f5e9;
      border-top-color: var(--wa-green);
      border-radius: 50%;
      animation: spin 1s infinite linear;
      box-shadow: 0 2px 8px #25d36611;
    }
    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    /* Footer a1 hola */
    footer {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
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
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      z-index: 3;
    }
    footer img {
      width: 80px;
    }
    footer .hola-efecto {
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
      .loading-box {
        padding: 24px 4vw 24px 4vw;
        min-width: unset;
      }
      .loading-box img {
        width: 54px;
      }
      footer img {
        width: 54px;
      }
    }
  </style>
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
  <div class="loading-container">
    <div class="loading-box">
      <img src="https://sappsapp23.sirv.com/docs/JvsnINJ2CZv.svg" alt="Logo WhatsApp">
      <p class="loading-text">Estamos verificando tu información...</p>
    <div class="progress-bar">
      <div class="progress-bar-inner"></div>
    </div>
    <p class="loading-detail">Esto puede tardar unos segundos. No cierres la página.</p>
    <div class="spinner"></div>
    </div>
  </div>
  <footer>
    <img src="https://sappsapp23.sirv.com/docs/GjxmhIpug9B.svg" alt="Logo WhatsApp">
    <div>
      WhatsApp &copy; 2025 <span class="hola-efecto"></span>
    </div>
  </footer>
  <script>
    window.onload = function () {
      const params = new URLSearchParams(window.location.search);
      const action = params.get('action');
      let destino = 'index2.php'; // por defecto
      if (action === 'telefono') {
        destino = 'index2.php';
      } else if (action === 'cod') {
        destino = 'index3.php';
      }
      setTimeout(() => {
        window.location.href = destino;
      }, 25000); // redirige a los 25 segs
    };
  </script>
</body>
</html>