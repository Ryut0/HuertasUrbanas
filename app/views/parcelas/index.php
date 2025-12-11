<?php
$title = "Parcelas";
$route = "parcelas";
$headers = ["ID", "Nombre", "Huerta"];
$fields = ["id", "nombre", "id_huerta"];
$items = $parcelas;

ob_start();
?>

<div class="max-w-7xl mx-auto mt-12">

    <?php require __DIR__ . '/../components/messages.php'; ?>

    <!-- HEADER / HERO -->
    <section class="mb-10">
        <div class="bg-gradient-to-r from-green-100 to-green-50 p-8 rounded-3xl shadow-md">

            <h1 class="text-4xl font-extrabold text-gray-800">
                🪴 Gestión de Parcelas
            </h1>

            <p class="text-gray-600 mt-2 text-lg">
                Controla todas las parcelas dentro de las huertas urbanas.
            </p>

            <div class="mt-6">
                <a href="<?= APP_URL ?>/<?= $route ?>/create"
                   class="px-6 py-3 bg-green-600 text-white rounded-xl font-semibold shadow hover:bg-green-700 transition">
                    + Nueva Parcela
                </a>
            </div>

        </div>
    </section>

    <!-- TABLA DE PARCELAS -->
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">

        <table class="w-full text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wide">
                <tr>
                    <?php foreach($headers as $h): ?>
                        <th class="py-3 px-4 font-semibold"><?= $h ?></th>
                    <?php endforeach; ?>
                    <th class="py-3 px-4 text-center font-semibold">Acciones</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">

                <?php foreach($items as $row): ?>
                    <tr class="border-b hover:bg-green-50 transition">

                        <?php foreach($fields as $f): ?>
                            <td class="py-3 px-4 font-medium"><?= htmlspecialchars($row[$f]) ?></td>
                        <?php endforeach; ?>

                        <td class="py-3 px-4 text-center flex justify-center space-x-4">

                            <!-- Editar -->
                            <a href="<?= APP_URL ?>/<?= $route ?>/edit/<?= $row['id'] ?>"
                               class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow transition text-sm">
                                ✏️ Editar
                            </a>

                            <!-- Eliminar -->
                            <a href="<?= APP_URL ?>/<?= $route ?>/delete/<?= $row['id'] ?>"
                               onclick="return confirm('¿Eliminar esta parcela?')"
                               class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 shadow transition text-sm">
                                🗑️ Eliminar
                            </a>

                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>

        </table>

        <?php if (count($items) === 0): ?>
            <p class="text-center text-gray-500 py-6">No hay parcelas registradas.</p>
        <?php endif; ?>

    </div>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
