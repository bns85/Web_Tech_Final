
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>My Profile</h2>

    <h3>User Information</h3>

    <p>
        <strong>Name:</strong>
        <?= esc($user['name']) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= esc($user['emailid']) ?>
    </p>

    <p>
        <strong>Username:</strong>
        <?= esc($user['username']) ?>
    </p>

    <h3>My Interests</h3>

    <?php if (!empty($user['interests'])): ?>

        <ul>
            <?php foreach ($user['interests'] as $interest): ?>
                <li><?= esc($interest) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php else: ?>

        <p>No interests selected.</p>

    <?php endif; ?>

    <hr>

    <a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
