<?php
$title = "Editar Cultivo";
$action = APP_URL . "/cultivos/update/{$cultivo['id']}";
$button = "Actualizar Cultivo";

$inputs = [
    [
        'label' => 'Parcela',
        'name' => 'id_parcela',
        'type' => 'select',
        'options' => array_map(fn($p) => ['value' => $p['id'], 'label' => $p['nombre']], $parcelas),
        'value' => $cultivo['id_parcela']
    ],
    [
        'label' => 'Planta',
        'name' => 'id_planta',
        'type' => 'select',
        'options' => array_map(fn($pl) => ['value' => $pl['id'], 'label' => $pl['nombre']], $plantas),
        'value' => $cultivo['id_planta']
    ],
    [
        'label' => 'Fecha de Siembra',
        'name' => 'fecha_siembra',
        'type' => 'date',
        'value' => $cultivo['fecha_siembra']
    ]
];

ob_start();
?>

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

    <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">
        <?= $button ?>
    </button>

</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
