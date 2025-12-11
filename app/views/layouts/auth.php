<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso | Huertas Urbanas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Añade esto para mejorar la apariencia -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            width: 100%;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- ELIMINA el contenedor que limita el ancho -->
    <?php require __DIR__ . '/../components/messages.php'; ?>
    <?= $content ?>

</body>
</html>