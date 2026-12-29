
<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('resident');

$u = current_user();
$id = (int)$u['user_id'];

// Available points
$q = $pdo->prepare('SELECT total_points FROM users WHERE user_id=?');
$q->execute([$id]);
$points = (int)$q->fetchColumn();

// Total collection requests
$q = $pdo->prepare('SELECT COUNT(*) FROM collection_requests WHERE user_id=?');
$q->execute([$id]);
$collections = (int)$q->fetchColumn();

// Total recycling requests
$q = $pdo->prepare('SELECT COUNT(*) FROM recycling_requests WHERE user_id=?');
$q->execute([$id]);
$recycles = (int)$q->fetchColumn();

// Recent collection requests
$q = $pdo->prepare("
    SELECT request_id, waste_type, address,
           preferred_date, status, created_at
    FROM collection_requests
    WHERE user_id = ?
    ORDER BY request_id DESC
    LIMIT 5
");
$q->execute([$id]);
$collectionRows = $q->fetchAll(PDO::FETCH_ASSOC);

// Recent recycling requests
$q = $pdo->prepare("
    SELECT r.recycle_id, c.category_name,
           r.quantity, r.verified_weight,
           r.status, r.created_at
    FROM recycling_requests r
    LEFT JOIN categories c ON c.category_id = r.category_id
    WHERE r.user_id = ?
    ORDER BY r.recycle_id DESC
    LIMIT 5
");
$q->execute([$id]);
$recyclingRows = $q->fetchAll(PDO::FETCH_ASSOC);

// Recent waste reports
$q = $pdo->prepare("
    SELECT report_id, title, location, status, created_at
    FROM waste_reports
    WHERE user_id = ?
    ORDER BY report_id DESC
    LIMIT 5
");
$q->execute([$id]);
$reportRows = $q->fetchAll(PDO::FETCH_ASSOC);

layout_start('Resident dashboard');
?>

<div class="grid">
    <div class="card">
        <span class="muted">Available points</span>
        <div class="stat"><?= $points ?></div>
    </div>

    <div class="card">
        <span class="muted">Collection requests</span>
        <div class="stat"><?= $collections ?></div>
    </div>

    <div class="card">
        <span class="muted">Recycling requests</span>
        <div class="stat"><?= $recycles ?></div>
    </div>
</div>

<div class="actions">
    <a class="btn" href="collection.php">Request collection</a>
    <a class="btn" href="recycling.php">Submit recycling</a>
    <a class="btn secondary" href="report.php">Report waste problem</a>
    <a class="btn secondary" href="rewards.php">Browse rewards</a>
    <a class="btn secondary" href="history.php">Points history</a>
</div>

<div class="panel">
    <h2>My Recent Activity</h2>

    <h3>Collection Requests</h3>

    <?php if ($collectionRows): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Waste Type</th>
                        <th>Address</th>
                        <th>Preferred Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($collectionRows as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['request_id'] ?></td>
                            <td><?= e($row['waste_type']) ?></td>
                            <td><?= e($row['address']) ?></td>
                            <td><?= e($row['preferred_date']) ?></td>
                            <td><?= e(ucwords(str_replace('_', ' ', $row['status']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">No collection requests yet.</p>
    <?php endif; ?>

    <h3>Recycling Requests</h3>

    <?php if ($recyclingRows): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Category</th>
                        <th>Estimated Weight</th>
                        <th>Verified Weight</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recyclingRows as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['recycle_id'] ?></td>
                            <td><?= e($row['category_name'] ?? 'N/A') ?></td>
                            <td><?= e($row['quantity']) ?> kg</td>
                            <td>
                                <?= $row['verified_weight'] !== null
                                    ? e($row['verified_weight']).' kg'
                                    : 'Not verified' ?>
                            </td>
                            <td><?= e(ucwords($row['status'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">No recycling requests yet.</p>
    <?php endif; ?>

    <h3>Waste Problem Reports</h3>

    <?php if ($reportRows): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Issue</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reportRows as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['report_id'] ?></td>
                            <td><?= e($row['title']) ?></td>
                            <td><?= e($row['location']) ?></td>
                            <td><?= e(ucwords(str_replace('_', ' ', $row['status']))) ?></td>
                            <td><?= e($row['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">No waste reports yet.</p>
    <?php endif; ?>

</div>

<?php layout_end(); ?>
