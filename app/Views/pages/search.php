
<!DOCTYPE html>
<html>
<head>
    <title>Search - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>Search News</h2>

    <form action="<?= base_url('search') ?>" method="get">
        <input type="text" name="q"
               placeholder="Search for news..."
               required>

        <button type="submit">SEARCH</button>
    </form>

    <h3>Popular Topics</h3>

    <ul>
        <li><a href="<?= base_url('rm') ?>">ChatGPT</a></li>
        <li><a href="<?= base_url('post') ?>">Technology</a></li>
        <li><a href="<?= base_url('post') ?>">iPhone</a></li>
        <li><a href="<?= base_url('post') ?>">Artificial Intelligence</a></li>
        <li><a href="<?= base_url('post') ?>">Cybersecurity</a></li>
    </ul>

    <hr>

    <a href="<?= base_url('/') ?>">Back to Home</a>

</body>
</html>
