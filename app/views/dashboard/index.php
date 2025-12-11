<?php ob_start(); ?>
<?php require_once __DIR__ . '/../../components/messages.php'; ?>

<h1 class="text-3xl font-bold text-blue-900 mb-8">Dashboard</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-gray-500">Huertas</h2>
        <p class="text-3xl font-bold"><?= count($huertas) ?></p>
    </div>

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-gray-500">Parcelas</h2>
        <p class="text-3xl font-bold"><?= count($parcelas) ?></p>
    </div>

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-gray-500">Plantas</h2>
        <p class="text-3xl font-bold"><?= count($plantas) ?></p>
    </div>

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-gray-500">Personas</h2>
        <p class="text-3xl font-bold"><?= count($personas) ?></p>
    </div>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
