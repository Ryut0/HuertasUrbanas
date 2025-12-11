<?php
$title = "Huertas Urbanas";
$route = "huertas";
$headers = ["ID", "Nombre", "Ubicación"];
$fields = ["id", "nombre", "ubicacion"];
$items = $huertas;

ob_start();
?>

<?php require_once __DIR__ . '/../components/messages.php'; ?>

<!-- HEADER - ESTILO PANEL -->
<section class="mb-10">
    <div class="bg-gradient-to-r from-green-100 to-green-50 p-8 rounded-3xl shadow-md">
        <h1 class="text-4xl font-extrabold text-gray-800">
            🌱 Gestión de Huertas
        </h1>
        <p class="text-gray-600 mt-2 text-lg">
            Administra y visualiza todas las huertas registradas en el sistema.
        </p>

        <div class="mt-6">
            <a href="<?= APP_URL ?>/<?= $route ?>/create" 
               class="px-6 py-3 bg-green-600 text-white rounded-xl font-semibold shadow hover:bg-green-700 transition">
               + Nueva Huerta
            </a>
        </div>
    </div>
</section>

<!-- TABLA -->
<div class="bg-white rounded-3xl shadow-xl p-6">

    <table class="w-full">
        <thead>
            <tr class="bg-gray-100 text-gray-700 text-left text-sm uppercase tracking-wide">
                <?php foreach($headers as $h): ?>
                    <th class="py-3 px-3"><?= $h ?></th>
                <?php endforeach; ?>
                <th class="py-3 px-3 text-center">Acciones</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
            <?php foreach($items as $row): ?>
            <tr class="border-b hover:bg-gray-50 transition">
                
                <?php foreach($fields as $f): ?>
                    <td class="py-3 px-3 font-medium"><?= htmlspecialchars($row[$f]) ?></td>
                <?php endforeach; ?>

                <td class="py-3 px-3 text-center flex items-center justify-center space-x-4">

                    <!-- Editar -->
                    <a href="<?= APP_URL ?>/<?= $route ?>/edit/<?= $row['id'] ?>"
                       class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow transition text-sm">
                        ✏️ Editar
                    </a>

                    <!-- Eliminar -->
                    <a href="<?= APP_URL ?>/<?= $route ?>/delete/<?= $row['id'] ?>"
                       onclick="return confirm('¿Eliminar esta huerta?')"
                       class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 shadow transition text-sm">
                        🗑️ Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if(count($items) === 0): ?>
        <p class="text-center text-gray-500 py-6">No hay huertas registradas aún.</p>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
