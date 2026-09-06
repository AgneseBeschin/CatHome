<?php
/**
 * @var string $ariaLabel
 * @var string[] $columns
 * @var string[][] $rows ogni riga è un array di celle HTML già passate per htmlspecialchars
 * @var string $emptyMessage
 */
?>
<?php if (empty($rows)): ?>
    <p><?= htmlspecialchars($emptyMessage, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>

    <div class="admin-table-wrapper">
        <table class="admin-table" aria-label="<?= htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8') ?>">
            <thead>
                <tr>
                    <?php foreach ($columns as $column): ?>
                    <th scope="col"><?= htmlspecialchars($column, ENT_QUOTES, 'UTF-8') ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $cellHtml): ?>
                    <td><?= $cellHtml ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>
