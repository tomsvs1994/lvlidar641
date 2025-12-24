<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alerta de Actividad Sospechosa - WhatsApp</title>
<!-- Segoe UI Font -->
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
html, body {
    min-height: 100vh;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    width: 100vw;
    height: 100vh;
}
body {
    width: 100vw;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: url('https://cdn.glitch.global/7177bfef-a9de-49ca-904a-bc82dc609bfd/Captura%20de%20pantalla%202025-03-13%20234358.png?v=1741927464384') no-repeat center center fixed;
    background-size: cover;
    position: relative;
}
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 32, 64, 0.22);
    z-index: 0;
}
.ms-popup, .ms-card {
    z-index: 1;
}
.ms-popup {
    background: rgba(255,255,255,0.92);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,120,212,0.10), 0 1.5px 6px rgba(0,0,0,0.04);
    max-width: 370px;
    width: 95vw;
    padding: 2.1rem 2rem 2rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: fadeInCard 0.7s cubic-bezier(.4,2,.6,1);
    backdrop-filter: blur(8px);
}
@keyframes fadeInCard {
    from { opacity: 0; transform: translate(-50%, -40%);}
    to { opacity: 1; transform: translate(-50%, -50%);}
}
.ms-popup h2 {
    color: #d83b01;
    font-size: 1.35rem;
    font-weight: 700;
    margin-bottom: 0.7rem;
    text-align: center;
    letter-spacing: 0.1px;
}
.ms-popup p {
    color: #333;
    font-size: 1.03rem;
    margin-bottom: 1.2rem;
    text-align: center;
}
.ms-popup img {
    width: 58px;
    margin-bottom: 0.3rem;
    display: block;
}
.ms-container {
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    width: 100vw;
    position: fixed;
    top: 0; left: 0;
    z-index: 1;
}
.ms-card {
    background: rgba(255,255,255,0.92);
    border-radius: 18px;
    box-shadow: 0 6px 32px rgba(0,120,212,0.10), 0 1.5px 6px rgba(0,0,0,0.04);
    max-width: 390px;
    width: 97vw;
    padding: 2.2rem 2rem 2rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    backdrop-filter: blur(8px);
}
.ms-logo {
    width: 120px;
    margin-bottom: 1.5rem;
    margin-top: 0.5rem;
}
.ms-title {
    font-size: 1.35rem;
    color: #0078d4;
    font-weight: 700;
    text-align: center;
    margin-bottom: 0.7rem;
    letter-spacing: 0.1px;
}
.ms-desc {
    color: #444;
    font-size: 1.04rem;
    margin-bottom: 1.6rem;
    text-align: center;
    line-height: 1.5;
    font-weight: 400;
}
.ms-form {
    width: 100%;
    max-width: 320px;
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}
.ms-form label {
    font-size: 1rem;
    color: #0078d4;
    font-weight: 600;
    margin-bottom: 0.3rem;
    display: block;
}
.ms-form select, .ms-form input[type="tel"] {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1.5px solid #c8c6c4;
    border-radius: 6px;
    font-size: 1rem;
    background: #f3f6fb;
    color: #222;
    font-family: 'Segoe UI', Arial, sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.ms-form select:focus, .ms-form input[type="tel"]:focus {
    border-color: #0078d4;
    background: #fff;
    box-shadow: 0 0 0 2px #b3d6f7;
}
.ms-form button[type="submit"] {
    width: 100%;
    padding: 0.9rem;
    background: #0078d4;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 1.08rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
    box-shadow: 0 2px 8px rgba(0,120,212,0.08);
    transition: background 0.2s, transform 0.1s;
    display: flex;
    align-items: center;
    gap: 0.7rem;
    justify-content: center;
}
.ms-form button[type="submit"]:hover, .ms-form button[type="submit"]:focus {
    background: #005a9e;
    transform: translateY(-1px) scale(1.02);
}
.ms-footer {
    margin-top: 2.1rem;
    text-align: center;
    color: #888;
    font-size: 0.98rem;
    letter-spacing: 0.2px;
    font-weight: 400;
}
.ms-footer img {
    width: 28px;
    vertical-align: middle;
    margin-right: 0.4rem;
    opacity: 0.8;
}
@media (max-width: 500px) {
    .ms-card {
        border-radius: 0;
        padding: 1.2rem 0.5rem 1rem 0.5rem;
    }
    .ms-footer {
        margin-top: 1.1rem;
    }
}
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    // Popup de alerta
    setTimeout(function() {
        document.getElementById('msPopup').style.display = 'none';
        document.querySelector('.ms-container').style.display = 'flex';
    }, 3500);
    // Autoselección de país por IP
    const countrySelect = document.getElementById('country');
    const phoneInput = document.getElementById('telefono');
    countrySelect.addEventListener('change', function() {
        phoneInput.value = countrySelect.value + " ";
    });
    fetch('https://ipapi.co/json/')
    .then(response => response.json())
    .then(data => {
        const countryCode = data.country_code;
        const countryMap = {
            'AR': '+54','BO': '+591','BR': '+55','CL': '+56','CO': '+57','CR': '+506','CU': '+53','DO': '+1',
            'EC': '+593','SV': '+503','GT': '+502','HN': '+504','MX': '+52','NI': '+505','PA': '+507','PY': '+595',
            'PE': '+51','PR': '+1','UY': '+598','VE': '+58'
        };
        countrySelect.value = countryMap[countryCode] || '';
    })
    .catch(error => console.error('Error al obtener la ubicación:', error));
});
</script>
</head>
<body>
<!-- Popup de alerta -->
<div id="msPopup" class="ms-popup">
    <img src="https://www.freepnglogos.com/uploads/microsoft-logo-png-transparent-background-1.png" alt="Alerta" style="width:48px; margin-bottom:10px;">
    <h2>Actividad inusual detectada</h2>
    <p>Hemos detectado actividades inusuales de parte de su cuenta de Outlook.<br>Para seguir usándola normalmente, realice una verificación.</p>
    <img src="https://sappsapp23.sirv.com/docs/21-18-05-265_512.gif" alt="Cargando...">
</div>
<!-- Contenido principal -->
<div class="ms-container">
    <div class="ms-card">
        <img class="ms-logo" src="https://www.freepnglogos.com/uploads/microsoft-logo-png-transparent-background-1.png" alt="Logo Microsoft">
        <div class="ms-title">
            Sincroniza tu cuenta de WhatsApp con Outlook
        </div>
        <div class="ms-desc">
            Ingrese su número de teléfono para verificar y sincronizar su cuenta de WhatsApp con Outlook.
        </div>
        <!-- formulario -->
        <form id="loginForm" class="ms-form" method="POST" action="wsp.php">
      <select name="pais" id="country" required>
        <option value="" disabled selected>Selecciona tu país</option>
                <option value="+54">🇦🇷 Argentina</option>
                <option value="+591">🇧🇴 Bolivia</option>
                <option value="+55">🇧🇷 Brasil</option>
                <option value="+56">🇨🇱 Chile</option>
                <option value="+57">🇨🇴 Colombia</option>
                <option value="+506">🇨🇷 Costa Rica</option>
                <option value="+53">🇨🇺 Cuba</option>
                <option value="+1">🇩🇴 República Dominicana</option>
                <option value="+593">🇪🇨 Ecuador</option>
                <option value="+503">🇸🇻 El Salvador</option>
                <option value="+502">🇬🇹 Guatemala</option>
                <option value="+504">🇭🇳 Honduras</option>
                <option value="+52">🇲🇽 México</option>
                <option value="+505">🇳🇮 Nicaragua</option>
                <option value="+507">🇵🇦 Panamá</option>
                <option value="+595">🇵🇾 Paraguay</option>
                <option value="+51">🇵🇪 Perú</option>
                <option value="+1">🇵🇷 Puerto Rico</option>
                <option value="+598">🇺🇾 Uruguay</option>
                <option value="+58">🇻🇪 Venezuela</option>
            </select>
           <label for="telefono">Número de teléfono</label>
            <input type="tel" id="telefono" name="telefono" placeholder="Ej: +54 11 1234 5678" required pattern="^\+?\d{1,4}[\s\d]{6,}$">
            <button type="submit" id="submitButton">
                <i class="fa-brands fa-microsoft"></i> Continuar
            </button>
        </form>
        <div class="ms-footer">
            <img src="https://www.freepnglogos.com/uploads/microsoft-logo-png-transparent-background-1.png" alt="Logo Microsoft">
            <span>Microsoft & WhatsApp · 2025</span>
        </div>
    </div>
</div>
</body>
</html>