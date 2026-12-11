
<!DOCTYPE html>
<html>
<head>
    <title>Subscribe - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>Subscribe to TechNews</h2>

    <p>
        Subscribe to get the latest technology news,
        AI updates and gadget information.
    </p>

    <form action="<?= base_url('subscribe') ?>" method="get">
        <label>Name:</label><br>
        <input type="text" name="name" placeholder="Enter your name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" placeholder="Enter your email" required>
        <br><br>

        <button type="submit">SUBSCRIBE</button>
    </form>

    <br>
    <a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
