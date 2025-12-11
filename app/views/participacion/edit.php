<?php
$title = "Editar Participación";
$action = APP_URL . "/participacion/update/{$p['id']}";
$button = "Actualizar";

$inputs = [
    [
        'label' => 'Huerta',
        'name' => 'id_huerta',
        'type' => 'select',
        'options' => array_map(fn($h) => [
            'value' => $h['id'],
            'label' => $h['nombre']
        ], $huertas),
        'value' => $p['id_huerta']
    ],
    [
        'label' => 'Persona',
        'name' => 'id_persona',
        'type' => 'select',
        'options' => array_map(fn($pe) => [
            'value' => $pe['id'],
            'label' => $pe['nombre']
        ], $personas),
        'value' => $p['id_persona']
    ]
];

ob_start();
?>

<?php require __DIR__ . '/../components/messages.php'; ?>

<h1 class="text-2xl font-bold text-blue-900 mb-6"><?= $title ?></h1>

<form action="<?= $action ?>" method="POST" class="bg-white shadow rounded p-6 space-y-4">

    <?php foreach($inputs as $input): ?>
        <div>
            <label class="block text-gray-700 mb-1"><?= $input['label'] ?></label>

            <?php if($input['type'] === 'select'): ?>
                <select name="<?= $input['name'] ?>" class="w-full border rounded p-2">

                    <?php foreach($input['options'] as $op): ?>
                        <option value="<?= $op['value'] ?>"
                            <?= ($input['value'] ?? '') == $op['value'] ? 'selected' : '' ?>>
                            <?= $op['label'] ?>
                        </option>
                    <?php endforeach; ?>

                </select>

            <?php else: ?>
                <input 
                    type="<?= $input['type'] ?>" 
                    name="<?= $input['name'] ?>" 
                    value="<?= htmlspecialchars($input['value'] ?? '') ?>" 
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
