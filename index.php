<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "game_store");
if (!$conn) {
    die("Database connection failed");
}

/* ---------- DELETE ---------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM games WHERE id=$id");
    header("Location: index.php");
}

/* ---------- ADD ---------- */
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    $year = $_POST['year'];

    mysqli_query($conn,
        "INSERT INTO games (title, genre, price, release_year)
         VALUES ('$title','$genre','$price','$year')"
    );
}

/* ---------- UPDATE ---------- */
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    $year = $_POST['year'];

    mysqli_query($conn,
        "UPDATE games SET
         title='$title',
         genre='$genre',
         price='$price',
         release_year='$year'
         WHERE id=$id"
    );
}

/* ---------- EDIT DATA ---------- */
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM games WHERE id=$id")
    );
}

/* ---------- READ ---------- */
$result = mysqli_query($conn, "SELECT * FROM games");
?>

<!DOCTYPE html>
<html>
<head>
    <title>One File CRUD</title>
</head>
<body>

<h2><?= $editData ? "Edit Game" : "Add Game" ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

    Title:
    <input type="text" name="title"
           value="<?= $editData['title'] ?? '' ?>" required><br><br>

    Genre:
    <input type="text" name="genre"
           value="<?= $editData['genre'] ?? '' ?>"><br><br>

    Price:
    <input type="number" step="0.01" name="price"
           value="<?= $editData['price'] ?? '' ?>"><br><br>

    Year:
    <input type="number" name="year"
           value="<?= $editData['release_year'] ?? '' ?>"><br><br>

    <?php if ($editData) { ?>
        <input type="submit" name="update" value="Update Game">
        <a href="index.php">Cancel</a>
    <?php } else { ?>
        <input type="submit" name="add" value="Add Game">
    <?php } ?>
</form>

<hr>

<h2>Game List</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Genre</th>
    <th>Price</th>
    <th>Year</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['genre'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['release_year'] ?></td>
    <td>
        <a href="?edit=<?= $row['id'] ?>">Edit</a> |
        <a href="?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete this game?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
