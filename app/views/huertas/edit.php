<?php
$title = "Editar Huerta";

$huerta = $huerta ?? null;

if (!$huerta) {
    ob_start();
    echo '<div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 mb-4">No se encontró la huerta.</div>';
    $messages = ob_get_clean();

    ob_start();
    echo "<p>Error cargando la huerta.</p>";
    $content = ob_get_clean();

    require __DIR__ . '/../layouts/main.php';
    return;
}

$action = APP_URL . "/huertas/update/" . $huerta['id'];
$button = "Actualizar Huerta";

// ---- MENSAJES ----
ob_start();
require __DIR__ . '/../components/messages.php';
$messages = ob_get_clean();

// ---- FORMULARIO ----
ob_start();
?>

<h1 class="text-2xl font-bold text-blue-900 mb-6"><?= $title ?></h1>

<?= $messages ?>

<form action="<?= $action ?>" method="POST" class="bg-white shadow rounded p-6 space-y-4">

    <div>
        <label class="block text-gray-700 mb-1">Nombre</label>
        <input 
            type="text" 
            name="nombre" 
            value="<?= htmlspecialchars($huerta['nombre']) ?>" 
            required 
            class="w-full border rounded p-2">
    </div>

    <div>
        <label class="block text-gray-700 mb-1">Ubicación</label>
        <input 
            type="text" 
            name="ubicacion" 
            value="<?= htmlspecialchars($huerta['ubicacion']) ?>" 
            class="w-full border rounded p-2">
    </div>

    <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">
        <?= $button ?>
    </button>

</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
