<?php
$title = "Editar Planta";
$action = APP_URL . "/plantas/update/{$planta['id']}";
$button = "Actualizar Planta";

$inputs = [
    ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'value' => $planta['nombre']],
    ['label' => 'Tipo de Ciclo', 'name' => 'tipo_ciclo', 'type' => 'select', 'options' => [
        ['value' => 'corto', 'label' => 'Corto'],
        ['value' => 'largo', 'label' => 'Largo']
    ], 'value' => $planta['tipo_ciclo']]
];

ob_start();
?>

<!-- Aquí NO SE INCLUYE messages.php -->
<!-- porque ya está incluido dentro de layouts/main.php -->

<h1 class="text-2xl font-bold text-blue-900 mb-6"><?= $title ?></h1>

<form action="<?= $action ?>" method="POST" class="bg-white shadow rounded p-6 space-y-4">

    <?php foreach ($inputs as $input): ?>
        <div>
            <label class="block text-gray-700 mb-1"><?= $input['label'] ?></label>

            <?php if ($input['type'] === 'select'): ?>

                <select name="<?= $input['name'] ?>" class="w-full border rounded p-2">
                    <?php foreach ($input['options'] as $op): ?>
                        <option value="<?= $op['value'] ?>"
                            <?= ($input['value'] == $op['value']) ? 'selected' : '' ?>>
                            <?= $op['label'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            <?php else: ?>

                <input 
                    type="<?= $input['type'] ?>" 
                    name="<?= $input['name'] ?>" 
                    value="<?= htmlspecialchars($input['value']) ?>" 
                    required 
                    class="w-full border rounded p-2">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800"><?= $button ?></button>

</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
