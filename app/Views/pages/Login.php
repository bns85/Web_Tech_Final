
<html>
<head>
    <title>Login - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Login</h2>

<form name="login" method="post" action="<?= base_url('login/authenticate') ?>">

<table>

<tr>
    <td><label for="emailid">Email id</label></td>
    <td><input type="email" id="emailid" name="emailid" required></td>
</tr>

<tr>
    <td><label for="password">Password</label></td>
    <td><input type="password" id="password" name="password" required></td>
</tr>

<tr>
    <td><label for="login_btn">Login</label></td>
    <td><input type="submit" id="login_btn" value="Login"></td>
</tr>

<tr>
    <td></td>
    <td><a href="<?= base_url('forgot') ?>">Forgotten password?</a></td>
</tr>

<tr>
    <td></td>
    <td><a href="<?= base_url('create') ?>">Create new account</a></td>
</tr>

</table>

</form>

<br>

<a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
