<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de contacto</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      display: flex;
      justify-content: center;
      padding: 40px 16px;
    }
    .form-box {
      background: #fff;
      padding: 24px;
      border-radius: 8px;
      width: 100%;
      max-width: 460px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }
    .campo {
      margin-bottom: 14px;
    }
    label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 11px;
      border: none;
      border-radius: 6px;
      background: #0f52ba;
      color: #fff;
      font-size: 15px;
      cursor: pointer;
    }
    button:hover {
      background: #0b3d8c;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h1>Contacto</h1>

    
    <form action="/enviar" method="post">
    <div class="campo">
        <label for="nombre">DNI</label>
        <input type="text" id="nombre" name="nombre" required placeholder="Ej. Ana Pérez">
      </div>

      <div class="campo">
        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" required placeholder="Ej. Ana Pérez">
      </div>

      <div class="campo">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" required placeholder="correo@ejemplo.com">
      </div>

      <div class="campo">
        <label for="motivo">Motivo</label>
        <select id="motivo" name="motivo">
          <option value="consulta">Consulta general</option>
          <option value="soporte">Soporte técnico</option>
          <option value="cotizacion">Cotización</option>
        </select>
      </div>

      <div class="campo">
        <label for="mensaje">Mensaje</label>
        <textarea id="mensaje" name="mensaje" rows="4" required></textarea>
      </div>

      <div class="campo">
        <label>
          <input type="checkbox" name="acepta" required>
          Acepto el tratamiento de mis datos
        </label>
      </div>

      <button type="submit">Enviar</button>
    </form>
  </div>
</body>
</html>

