<?php if (!empty($errors)): ?>

    <?php foreach ($errors as $error): ?>

        <p style="color:red;">
            <?= esc($error) ?>
        </p>

    <?php endforeach; ?>

<?php endif; ?>