<?php
$title = "Editar Parcela";
$action = APP_URL . "/parcelas/update/{$parcela['id']}";
$button = "Actualizar Parcela";

$inputs = [
    ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'value' => $parcela['nombre']],
    [
        'label' => 'Huerta',
        'name' => 'id_huerta',
        'type' => 'select',
        'options' => array_map(fn($h) => ['value' => $h['id'], 'label' => $h['nombre']], $huertas),
        'value' => $parcela['id_huerta']
    ]
];

ob_start();
?>

<div class="max-w-3xl mx-auto mt-10">

    <h1 class="text-4xl font-extrabold text-gray-800 mb-6">✏️ Editar Parcela</h1>

    <?php require __DIR__ . '/../components/messages.php'; ?>

    <form action="<?= $action ?>" method="POST"
        class="bg-white shadow-xl rounded-3xl p-8 space-y-6 border border-gray-100">

        <?php foreach ($inputs as $input): ?>
            <div>
                <label class="block text-gray-700 font-semibold mb-2"><?= $input['label'] ?></label>

                <?php if ($input['type'] === 'select'): ?>

                    <select name="<?= $input['name'] ?>"
                        class="w-full border border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">

                        <?php foreach ($input['options'] as $op): ?>
                            <option value="<?= $op['value'] ?>"
                                <?= $input['value'] == $op['value'] ? 'selected' : '' ?>>
                                <?= $op['label'] ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                <?php else: ?>
                    <input type="<?= $input['type'] ?>" name="<?= $input['name'] ?>"
                        value="<?= htmlspecialchars($input['value']) ?>"
                        required
                        class="w-full border border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <button class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-lg hover:bg-green-700 transition">
            <?= $button ?>
        </button>

    </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
