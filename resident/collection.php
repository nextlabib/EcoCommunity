
<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('resident');

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $address = post_string('address');
    $type = post_string('waste_type');
    $amount = post_string('approx_amount');
    $date = post_string('preferred_date');

    // Allowed waste types
    $allowedTypes = [
        'General waste',
        'Household waste',
        'Organic waste',
        'Mixed recyclable waste'
    ];

    // Validate date format
    $validDate = DateTime::createFromFormat('!Y-m-d', $date);
    $dateValid = $validDate && $validDate->format('Y-m-d') === $date;

    // Server-side validation
    if (
        !$address ||
        !$type ||
        !$date ||
        strlen($address) > 255 ||
        strlen($amount) > 30 ||
        !in_array($type, $allowedTypes, true) ||
        !$dateValid ||
        $date < date('Y-m-d')
    ) {
        $err = 'Please enter valid details and choose today or a future date.';
    } else {
        $q = $pdo->prepare(
            'INSERT INTO collection_requests
            (user_id, address, waste_type, approx_amount, preferred_date)
            VALUES (?, ?, ?, ?, ?)'
        );

        $q->execute([
            current_user()['user_id'],
            $address,
            $type,
            $amount ?: null,
            $date
        ]);

        flash('Collection request submitted.');
        header('Location: dashboard.php');
        exit;
    }
}

layout_start('Request waste collection');

if ($err) {
    echo '<div class="alert error">' . e($err) . '</div>';
}
?>

<form class="panel form" method="post">

    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="field">
        <label>Pickup address</label>
        <textarea name="address" maxlength="255" required></textarea>
    </div>

    <div class="field">
        <label>Waste type</label>
        <select name="waste_type" required>
            <option value="">Choose</option>
            <option>General waste</option>
            <option>Household waste</option>
            <option>Organic waste</option>
            <option>Mixed recyclable waste</option>
        </select>
    </div>

    <div class="field">
        <label>Approximate amount</label>
        <input
            name="approx_amount"
            maxlength="30"
            placeholder="e.g. 2 bags"
        >
    </div>

    <div class="field">
        <label>Preferred date</label>
        <input
            type="date"
            name="preferred_date"
            min="<?= date('Y-m-d') ?>"
            required
        >
    </div>

    <button type="submit">Submit request</button>

</form>

<?php layout_end(); ?>
