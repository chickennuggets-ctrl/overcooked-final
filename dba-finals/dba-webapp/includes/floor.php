<?php
// Table map. Needs $tableMode ('pick' or 'view'), $freeIds, and $picked when picking.
$all = q('SELECT table_id, table_number, capacity FROM dining_table ORDER BY capacity, table_number', [], 'List every table for the floor map.')->fetchAll();
?>
<div class="floor">
<?php foreach ($all as $t): $free = in_array($t['table_id'], $freeIds); ?>
    <label class="seat <?= $free ? 'free' : 'taken' ?>">
        <?php if ($tableMode === 'pick'): ?>
        <input type="radio" name="table_id" value="<?= (int) $t['table_id'] ?>" required <?= $free ? '' : 'disabled' ?> <?= $free && $picked === (int) $t['table_id'] ? 'checked' : '' ?>>
        <?php endif; ?>
        <strong><?= h($t['table_number']) ?></strong>
        <small><?= (int) $t['capacity'] ?> seats, <?= $free ? 'free' : 'unavailable' ?></small>
    </label>
<?php endforeach; ?>
</div>
