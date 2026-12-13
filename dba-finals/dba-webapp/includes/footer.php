<?php
$log = $GLOBALS['_sql_log'] ?? [];
?>
    <?php if ($log && empty($hideSql)): ?>
    <details class="sql-panel" <?= !empty($showSqlOpen) ? 'open' : '' ?>>
        <summary>Show SQL (<?= count($log) ?> statement<?= count($log) === 1 ? '' : 's' ?>)</summary>
        <?php foreach ($log as $i => $entry): ?>
            <div class="sql-block">
                <div class="sql-label">Query <?= $i + 1 ?> — <span class="sql-why"><?= h($entry['why'] ?? 'Runs this statement.') ?></span></div>
                <pre><?= h($entry['sql']) ?></pre>
                <?php if (!empty($entry['params'])): ?>
                    <div class="sql-params">Params: <?= h(json_encode(array_values($entry['params']), JSON_UNESCAPED_UNICODE)) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </details>
    <?php endif; ?>
</main></div>
<footer><b>OverCooked</b><div style="margin:8px 0">Relational Database for Buffet Reservation and Sales Analysis</div>
<button class="btn s" onclick="var d=document.documentElement;d.dataset.theme=getComputedStyle(d).colorScheme==='dark'?'light':'dark';try{localStorage.theme=d.dataset.theme}catch(e){}">Toggle theme</button>
<small>Database Administration · Encio · Esmael · Fallorina · Fedelis · Umbao · © 2026</small></footer>
</body>
</html>
