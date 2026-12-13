<?php
require_once __DIR__ . '/includes/helpers.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && post('action') === 'delete') {
    $id = (int) post('table_id', '0');
    try {
        q('DELETE FROM dining_table WHERE table_id = ?', [$id], 'Delete this table if it has no reservations.');
        flash('Table deleted.');
    } catch (PDOException $e) {
        flash(constraint_message($e), 'err');
    }
    redirect('tables.php');
}

$date = request_str('date', date('Y-m-d'));
$time = substr(request_str('time', '18:00'), 0, 5);
$rows = q('SELECT * FROM dining_table ORDER BY capacity, table_number', [], 'List all dining tables for the floor plan.')->fetchAll();
$booked = q('SELECT table_id FROM reservation WHERE reservation_date = ? AND reservation_time = ?', [$date, $time . ':00'], 'Find the tables already taken at this date and time.')->fetchAll(PDO::FETCH_COLUMN);
$zones = [];
foreach ($rows as $row) {
    $zones[(int) $row['capacity']][] = $row;
}

$pageTitle = 'Dining tables';
$nav = 'tables';
require __DIR__ . '/includes/header.php';
?>
<div class="row">
    <form method="get" class="actions" style="align-items:flex-end">
        <label>Date <input type="date" name="date" value="<?= h($date) ?>"></label>
        <label>Time <input type="time" name="time" value="<?= h($time) ?>"></label>
        <button type="submit">Show</button>
    </form>
    <a class="btn" href="table_form.php">New table</a>
</div>
<p class="lede">Gold tables are free and maroon tables are booked at the chosen time. Click a table to edit or delete it.</p>

<div class="room">
    <div class="buffet">🍛 🍤 Buffet station 🍲 🍰</div>
    <?php foreach ($zones as $cap => $tables): ?>
    <section class="zone">
        <h3><?= $cap ?>-seater area</h3>
        <div class="zone-grid">
        <?php foreach ($tables as $t): $taken = in_array($t['table_id'], $booked); $side = (int) ceil($cap / 2); ?>
            <details class="tbl <?= $taken ? 'busy' : '' ?>" name="tbl">
                <summary aria-label="Table <?= h($t['table_number']) ?>, <?= $cap ?> seats, <?= $taken ? 'booked' : 'free' ?>">
                    <span class="chairs"><?= str_repeat('<i></i>', $side) ?></span>
                    <span class="top <?= $cap <= 4 ? 'round' : '' ?>" style="--w:<?= max(5, $side * 1.9) ?>rem"><?= h($t['table_number']) ?><small><?= $taken ? 'Booked' : 'Free' ?></small></span>
                    <span class="chairs"><?= str_repeat('<i></i>', $cap - $side) ?></span>
                </summary>
                <div class="menu">
                    <a class="btn small" href="table_form.php?id=<?= (int) $t['table_id'] ?>">Edit</a>
                    <form method="post" onsubmit="return confirm('Delete this table?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="table_id" value="<?= (int) $t['table_id'] ?>">
                        <button class="btn small danger" type="submit">Delete</button>
                    </form>
                </div>
            </details>
        <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
    <div class="door">Entrance</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
