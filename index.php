
html<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Landing Page</title>
<style>
  *{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
  body{background:#eef2f7;text-align:center;}

  /* MENU 5 BOTONES */
  .menu{background:#12365d;padding:25px;}
  .menu h1{color:white;margin-bottom:20px;}
  .botones{display:flex;justify-content:center;gap:15px;flex-wrap:wrap;}
  .botones button{background:white;color:#12365d;border:none;padding:14px 30px;border-radius:30px;font-size:16px;font-weight:bold;cursor:pointer;}
  .botones button:hover{background:#ffc107;}

  /* CONTENIDO LANDING */
  .hero{padding:80px 20px;}
  .hero h2{color:#12365d;font-size:40px;margin-bottom:20px;}
  .hero p{color:#555;font-size:18px;margin-bottom:30px;}
  .hero img{width:80%;max-width:800px;border-radius:20px;}
</style>
</head>
<body>

<div class="menu">
  <h1>MI PÁGINA WEB</h1>
  <div class="botones">
    <button onclick="alert('Inicio')">Inicio</button>
    <button onclick="alert('Nosotros')">Nosotros</button>
    <button onclick="alert('Formulario')">Formulario</button>
    <button onclick="alert('Perfil')">Perfil</button>
    <button onclick="alert('Contactos')">Contactos</button>
    <button onclick="alert('Contactos')">Contactos</button>
<button onclick="alert('Yurica Saturno')">Yurica Saturno</button>
</div>
  </div>
</div>

<div class="hero">
  <h2>¡Bienvenidos a nuestra Landing Page!</h2>
  <p>Esta es nuestra página grupal. Elige una opción del menú de arriba.</p>
  <img src="https://picsum.photos/1200/500" alt="Fondo">
</div>

</body>
</html>