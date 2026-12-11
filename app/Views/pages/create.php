
<!DOCTYPE html>
<html>
<head>
    <title>Create Account - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Create New Account</h2>

<form method="post" action="<?= base_url('register') ?>">

<table>

<tr>
    <td>Full Name</td>
    <td><input type="text" name="name" required></td>
</tr>

<tr>
    <td>Username</td>
    <td><input type="text" name="username" required></td>
</tr>

<tr>
    <td>Email</td>
    <td><input type="email" name="emailid" required></td>
</tr>

<tr>
    <td>Password</td>
    <td><input type="password" name="password" required></td>
</tr>

<tr>
    <td>My Interests</td>
    <td>
        <input type="checkbox" name="interests[]" value="Science"> Science<br>
        <input type="checkbox" name="interests[]" value="Technology"> Technology<br>
        <input type="checkbox" name="interests[]" value="Artificial Intelligence"> Artificial Intelligence<br>
        <input type="checkbox" name="interests[]" value="Gadgets"> Gadgets<br>
        <input type="checkbox" name="interests[]" value="Health"> Health<br>
    </td>
</tr>

<tr>
    <td></td>
    <td><button type="submit">Create Account</button></td>
</tr>

<tr>
    <td></td>
    <td><a href="<?= base_url('login') ?>">Already have an account?</a></td>
</tr>

</table>

</form>

<br>

<a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
