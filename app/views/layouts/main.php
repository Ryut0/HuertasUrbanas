<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? "Huertas Urbanas" ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- SIDEBAR (expandible) -->
    <?php include __DIR__ . "/../components/sidebar.php"; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="main-content"
          class="transition-all duration-300 ml-64 p-6">

        <?php include __DIR__ . '/../components/messages.php'; ?>

        <?= $content ?>

    </main>

</body>
</html>
