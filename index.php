<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hospital Regional de Ica</title>
  <link rel="icon" href="logo.ico" type="image/x-icon" />
  <style>
    :root {
      --amarillo: #ffeb3b;
    }

    * {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      overflow-x: hidden;
    }

    body {
      background: url("fondo.jpg") no-repeat center center fixed;
      background-size: cover;
      color: white;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 30, 100, 0.6);
      z-index: 0;
    }

    header, main, footer {
      position: relative;
      z-index: 1;
    }

    header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      background: rgba(0, 0, 0, 0.6);
    }

    .titulo-logo {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .titulo-logo img {
      height: 55px;
      width: auto;
    }

    header h1 {
      margin: 0;
      font-weight: 800;
      font-size: clamp(22px, 2.2vw + 12px, 42px);
      letter-spacing: 0.5px;
    }

    header p {
      margin: 0;
      font-size: 14px;
      opacity: 0.9;
    }

    #hora {
      font-size: clamp(28px, 4vw, 48px);
      font-weight: 900;
      color: var(--amarillo);
      text-shadow: 0 0 8px rgba(255, 255, 0, 0.85);
      margin-top: 6px;
      white-space: nowrap;
    }

    main {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      min-height: 75vh;
    }

    .contenedor {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      width: 100%;
      max-width: 1200px;
      animation: fadeIn 1.2s ease-in-out;
      padding-bottom: 80px;
    }

    .tarjeta {
      background: linear-gradient(145deg, rgba(0, 0, 0, 0.85), rgba(20, 0, 50, 0.8));
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
      text-align: center;
      transition: transform 0.4s ease, box-shadow 0.4s ease, border 0.4s ease;
      border: 2px solid transparent;
      animation: slideUp 1s ease forwards;
      opacity: 0;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .tarjeta:nth-child(1) { animation-delay: .2s; }
    .tarjeta:nth-child(2) { animation-delay: .4s; }
    .tarjeta:nth-child(3) { animation-delay: .6s; }
    .tarjeta:nth-child(4) { animation-delay: .8s; }
    .tarjeta:nth-child(5) { animation-delay: 1s; }
    .tarjeta:nth-child(6) { animation-delay: 1.2s; }

    .tarjeta:hover,
    .tarjeta.activa {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 0 30px rgba(255, 255, 0, 0.7);
      border: 2px solid var(--amarillo);
    }

    .icono {
      font-size: 38px;
      margin-bottom: 8px;
      color: var(--amarillo);
      text-shadow: 0 0 10px rgba(255, 255, 0, 0.8);
    }

    .tarjeta h3 {
      margin: 0 0 10px 0;
      font-size: 20px;
      color: var(--amarillo);
    }

    .medico {
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
      padding-bottom: 6px;
      margin-bottom: 6px;
      text-align: left;
      font-size: 14px;
      line-height: 1.3;
    }

    .nombre {
      margin: 0 0 4px 0;
      font-weight: 600;
    }

    .horario {
      font-size: 11px;
      opacity: 0.7;
      display: block;
      margin-top: 0;
      font-style: italic;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { transform: translateY(50px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(0, 0, 0, 0.85);
      padding: 12px 0;
      overflow: hidden;
      z-index: 10;
    }

    .marquee {
      position: relative;
      width: 100%;
      overflow: hidden;
    }

    .marquee__track {
      display: inline-block;
      white-space: nowrap;
      animation: scroll 60s linear infinite;
      font-size: 18px;
      font-weight: bold;
      color: var(--amarillo);
      padding-left: 100%;
    }

    @keyframes scroll {
      from { transform: translateX(0); }
      to { transform: translateX(-100%); }
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
      }
      .titulo-logo {
        flex-direction: column;
      }
      #hora {
        margin-top: 10px;
        font-size: 36px;
      }
      .tarjeta {
        text-align: center;
      }
      .medico {
        text-align: center;
        border-bottom: none;
        margin-bottom: 12px;
      }
    }

    @media (max-width: 480px) {
      header h1 { font-size: 20px; }
      header p { font-size: 12px; }
      .tarjeta h3 { font-size: 18px; }
      .medico { font-size: 13px; }
      .marquee__track { font-size: 16px; }
    }

    @media (max-width: 350px) {
      .tarjeta { padding: 15px; }
      .tarjeta h3 { font-size: 16px; }
      .medico { font-size: 12px; }
    }
  </style>
</head>
<body>

  <header>
    <div class="titulo-logo">
      <img src="logo.png" alt="Logo Hospital" />
      <div class="titulo">
        <h1>HOSPITAL REGIONAL DE ICA</h1>
        <p>Tu Salud es Nuestra Prioridad</p>
      </div>
    </div>
    <div id="hora"></div>
  </header>

  <main>
    <div class="contenedor">

      <div class="tarjeta">
        <div class="icono">⚕️</div>
        <h3>Tópico de Medicina</h3>
        <div class="medico">
          <p class="nombre">Dr. Juan Alberto Pérez</p>
          <p class="horario">08:00 AM - 10:00 AM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dr. Carlos Enrique Medina</p>
          <p class="horario">10:00 AM - 12:00 PM</p>
        </div>
      </div>

      <div class="tarjeta">
        <div class="icono">🩺</div>
        <h3>Tópico de Cirugía</h3>
        <div class="medico">
          <p class="nombre">Dra. María Teresa López</p>
          <p class="horario">09:00 AM - 11:00 AM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dr. Fernando Andrés Ruiz</p>
          <p class="horario">11:00 AM - 01:00 PM</p>
        </div>
      </div>

      <div class="tarjeta">
        <div class="icono">👩‍⚕️</div>
        <h3>Tópico de Ginecología</h3>
        <div class="medico">
          <p class="nombre">Dr. Luis Alberto García</p>
          <p class="horario">01:00 PM - 02:00 PM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dra. Carmen Patricia Ruiz</p>
          <p class="horario">02:00 PM - 05:00 PM</p>
        </div>
      </div>

      <div class="tarjeta">
        <div class="icono">🧒</div>
        <h3>Tópico de Pediatría</h3>
        <div class="medico">
          <p class="nombre">Dra. Sofía Elena Torres</p>
          <p class="horario">07:00 AM - 09:00 AM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dr. Miguel Ángel Soto</p>
          <p class="horario">09:00 AM - 11:00 AM</p>
        </div>
      </div>

      <div class="tarjeta">
        <div class="icono">🦴</div>
        <h3>Tópico de Traumatología</h3>
        <div class="medico">
          <p class="nombre">Dr. Ricardo Alejandro Mendoza</p>
          <p class="horario">02:00 PM - 04:00 PM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dr. Jorge Alberto Peña</p>
          <p class="horario">04:00 PM - 06:00 PM</p>
        </div>
      </div>

      <div class="tarjeta">
        <div class="icono">🚑</div>
        <h3>Tópico de Emergencias</h3>
        <div class="medico">
          <p class="nombre">Dra. Ana Gabriela Castillo</p>
          <p class="horario">08:00 PM - 10:00 PM</p>
        </div>
        <div class="medico">
          <p class="nombre">Dr. Pedro Luis Ramos</p>
          <p class="horario">10:00 PM - 12:00 AM</p>
        </div>
      </div>

    </div>
  </main>

  <footer>
    <div class="marquee" aria-label="Noticias y avisos del hospital">
      <div class="marquee__track" role="marquee">
        ⚠️ Uso de mascarilla obligatorio en áreas críticas del hospital. │
        🕒 Atención de emergencia las 24 horas. │
        ❤️ Su salud es nuestra prioridad. │
        📌 Vacunación disponible en Tópico de Ginecología de lunes a viernes. │
        ☎ Central telefónica: (056) 123456 │
        ⚠️ Uso de mascarilla obligatorio en áreas críticas del hospital. │
        🕒 Atención de emergencia las 24 horas. │
        ❤️ Su salud es nuestra prioridad. │
        📌 Vacunación disponible en Tópico de Ginecología de lunes a viernes. │
        ☎ Central telefónica: (056) 123456
      </div>
    </div>
  </footer>

  <script>
    function actualizarHora() {
      const ahora = new Date();
      const opciones = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
      document.getElementById("hora").textContent = ahora.toLocaleTimeString("es-PE", opciones);
    }

    actualizarHora();
    setInterval(actualizarHora, 1000);

    const tarjetas = document.querySelectorAll(".tarjeta");
    let indice = 0;
    function resaltarTarjeta() {
      tarjetas.forEach(t => t.classList.remove("activa"));
      tarjetas[indice].classList.add("activa");
      indice = (indice + 1) % tarjetas.length;
    }
    resaltarTarjeta();
    setInterval(resaltarTarjeta, 10000);
  </script>

</body>
</html>
