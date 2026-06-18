<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Simple</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    
</head>
<body>
    <form action="generar_qr.php" method="post">
        <label for="texto">Ingrese texto:</label>
        <input type="text" id="texto" name="texto" required>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>