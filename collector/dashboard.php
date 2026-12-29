
<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('collector');

$uid = (int) current_user()['user_id'];

$sql = "
    SELECT
        'collection' COLLATE utf8mb4_unicode_ci AS kind,
        request_id AS id,
        address COLLATE utf8mb4_unicode_ci AS detail,
        waste_type COLLATE utf8mb4_unicode_ci AS category,
        preferred_date AS due,
        status COLLATE utf8mb4_unicode_ci AS status
    FROM collection_requests
    WHERE collector_id = ?
      AND status = 'assigned'

    UNION ALL

    SELECT
        'recycling' COLLATE utf8mb4_unicode_ci AS kind,
        recycle_id AS id,
        CONCAT('Resident #', user_id) COLLATE utf8mb4_unicode_ci AS detail,
        CAST(category_id AS CHAR CHARACTER SET utf8mb4)
            COLLATE utf8mb4_unicode_ci AS category,
        DATE(created_at) AS due,
        status COLLATE utf8mb4_unicode_ci AS status
    FROM recycling_requests
    WHERE collector_id = ?
      AND status = 'pending'

    ORDER BY due
";

$q = $pdo->prepare($sql);
$q->execute([$uid, $uid]);

$tasks = $q->fetchAll();

layout_start('Collector dashboard');
?>

<div class="card">
    <span class="muted">Assigned open tasks</span>
    <div class="stat"><?=count($tasks)?></div>
</div>

<div class="panel table-wrap" style="margin-top:18px">
    <table>
        <tr>
            <th>Type</th>
            <th>Task</th>
            <th>Details</th>
            <th>Action</th>
        </tr>

        <?php foreach($tasks as $t): ?>
        <tr>
            <td><?=e($t['kind'])?></td>
            <td>#<?=$t['id']?></td>
            <td><?=e($t['detail'])?></td>
            <td>
                <a href="task.php?type=<?=e($t['kind'])?>&id=<?=$t['id']?>">
                    Open task
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if(!$tasks): ?>
        <p class="muted">No assigned tasks currently.</p>
    <?php endif; ?>
</div>

<?php layout_end(); ?>
