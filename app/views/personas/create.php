<?php
$title = "Crear Persona";
$action = APP_URL . "/personas/store";
$button = "Crear Persona";
$inputs = [
    ['label'=>'Nombre','name'=>'nombre','type'=>'text']
];

ob_start();
?>

<?php require __DIR__ . '/../components/messages.php'; ?>

<h1 class="text-2xl font-bold text-blue-900 mb-6"><?= $title ?></h1>

<form action="<?= $action ?>" method="POST" class="bg-white shadow rounded p-6 space-y-4">

    <?php foreach($inputs as $input): ?>
        <div>
            <label class="block text-gray-700 mb-1"><?= $input['label'] ?></label>

            <input 
                type="<?= $input['type'] ?>" 
                name="<?= $input['name'] ?>" 
                value="<?= htmlspecialchars($input['value'] ?? '') ?>" 
                required 
                class="w-full border rounded p-2">
        </div>
    <?php endforeach; ?>

    <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800"><?= $button ?></button>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
