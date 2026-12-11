
<?php
/** @var array $post */
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Edit Post</h2>

<form action="<?= base_url('post/update/' . $post['id']) ?>" method="post">

    <label>Title:</label>
    <input type="text" name="title"
           value="<?= esc($post['title']) ?>" required>

    <br><br>

    <label>Content:</label>
    <textarea name="content" required><?= esc($post['content']) ?></textarea>

    <br><br>

    <input type="submit" value="UPDATE">

</form>

<br>

<a href="<?= base_url('post') ?>">Back to Posts</a>

<br><br>

<a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
