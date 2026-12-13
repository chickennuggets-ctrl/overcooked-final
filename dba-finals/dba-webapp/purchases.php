<?php
require_once __DIR__ . '/includes/helpers.php';
$rows = q("SELECT p.reservation_id, c.name AS customer, bp.package_name AS package, p.quantity AS pax, p.total_amount AS total FROM purchase p JOIN reservation r USING (reservation_id) JOIN customer c USING (customer_id) JOIN buffet_package bp USING (package_id) ORDER BY p.purchase_id DESC", [], 'List purchases with the customer.')->fetchAll();
$pageTitle = 'Purchases';
$nav = 'purchases';
require __DIR__ . '/includes/header.php';
?>
<p class="lede">Open a reservation to add or remove purchases.</p>
<div class="table-wrap"><table>
<?php if (!$rows): ?><tr><td class="empty">No purchases yet.</td></tr><?php else: ?>
<tr><?php foreach (array_keys($rows[0]) as $k): ?><th><?= h(str_replace('_', ' ', $k)) ?></th><?php endforeach; ?></tr>
<?php foreach ($rows as $r): ?><tr><?php foreach ($r as $k => $v): ?>
    <td><?php if ($k === 'reservation_id'): ?><a href="reservation_view.php?id=<?= (int) $v ?>">#<?= (int) $v ?></a><?php else: ?><?= $k === 'total' ? money($v) : h((string) $v) ?><?php endif; ?></td>
<?php endforeach; ?></tr><?php endforeach; ?>
<?php endif; ?>
</table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
