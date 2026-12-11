```html
<!DOCTYPE html>
<html>
<head>
    <title>Add Post - TechNews</title>
</head>
<body>

<h1>TECHNEWS</h1>
<h2>Add New Post</h2>

<form action="<?= base_url('post/save') ?>" method="post">

    Title:
    <input type="text" name="title" required>
    <br><br>

    Content:
    <textarea name="content" required></textarea>
    <br><br>

    <button type="submit">SUBMIT</button>

</form>

<br>
<a href="<?= base_url('post') ?>">Back to Posts</a>
<br>
<a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
```