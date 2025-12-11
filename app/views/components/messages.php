<?php if ($msg = Session::getFlash("success")): ?>
<div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
    <?= $msg ?>
</div>
<?php endif; ?>

<?php if ($msg = Session::getFlash("error")): ?>
<div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
    <?= $msg ?>
</div>
<?php endif; ?>

