
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Find Your Account</h2>

<p>Enter your email or phone number.</p>

<form action="<?= base_url('login') ?>" method="get">

    <input type="text" name="account"
           placeholder="Email or phone number" required>

    <br><br>

    <button type="submit">Continue</button>

</form>

<br>

<a href="<?= base_url('login') ?>">Back to Login</a>
<br><br>
<a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
