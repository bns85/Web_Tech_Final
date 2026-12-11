
<?php
/** @var array $posts */
?>
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Posts</title>
</head>

<body>

<table width="100%">
    <tr>
        <td><h1>TECHNEWS</h1></td>
        <td><a href="<?= base_url('subscribe') ?>"><button>SUBSCRIBE</button></a></td>
        <td><a href="<?= base_url('login') ?>"><button>LOGIN</button></a></td>
        <td><button>eBooks</button></td>
        <td><a href="<?= base_url('search') ?>"><button>SEARCH</button></a></td>
    </tr>

    <tr>
        <td colspan="5">
            <hr>
            <b>SCI-TECH / SCIENCE / TECHNOLOGY / HEALTH / GADGETS</b>
            <hr>
        </td>
    </tr>
</table>

<h2>POSTS</h2>

<b>Filter:</b>
<select>
    <option>All</option>
    <option>Science</option>
    <option>Technology</option>
    <option>Health</option>
    <option>Gadgets</option>
</select>

<a href="<?= base_url('add') ?>"><button>+ ADD</button></a>

<br><br>

<table border="1" width="100%">

    <tr>
        <th>Sl No</th>
        <th>Title</th>
        <th>Actions</th>
    </tr>

    <?php
    $i = 1;

    foreach ($posts as $post) {
    ?>

    <tr>
        <td><?= $i++ ?></td>

        <td><?= esc($post['title']) ?></td>

        <td>
            <a href="<?= base_url('edit/' . $post['id']) ?>">
                <button type="button">EDIT</button>
            </a>

            <form action="<?= base_url('post/delete/' . $post['id']) ?>"
                  method="post"
                  style="display:inline;">

                <button type="submit">DELETE</button>

            </form>
        </td>
    </tr>

    <?php
    }
    ?>

    <?php if (empty($posts)) { ?>
    <tr>
        <td colspan="3">No posts available.</td>
    </tr>
    <?php } ?>

</table>

<br><br>

<hr>

<table width="100%">
    <tr>
        <td><a href="<?= base_url('/') ?>">HOME</a></td>
        <td><a href="#">NOTIFICATION</a></td>
        <td><a href="<?= base_url('post') ?>">POST</a></td>
        <td>
            <a href="<?= base_url('search') ?>">
                <b>EXPLORE</b>
            </a>
        </td>
        <td><a href="<?= base_url('profile') ?>">PROFILE</a></td>
    </tr>
</table>

</body>
</html>