<?php
// admin.php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "noteit_db";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_note'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO notes (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Note added successfully');</script>";
    } else {
        echo "<script>alert('Error adding note: " . $conn->error . "');</script>";
    }
}

$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $conn->real_escape_string($_GET['search']);
}

$sql = "SELECT * FROM notes WHERE user_id = '{$_SESSION['user_id']}' AND title LIKE '%$search_query%' ORDER BY created_at DESC";
$result = $conn->query($sql);

if (isset($_GET['archive_id'])) {
    $archive_id = $_GET['archive_id'];
    $conn->query("UPDATE notes SET is_archived = NOT is_archived WHERE id = '$archive_id'");
    header("Location: admin.php");
    exit();
}

if (isset($_GET['favorite_id'])) {
    $favorite_id = $_GET['favorite_id'];
    $conn->query("UPDATE notes SET is_favorite = NOT is_favorite WHERE id = '$favorite_id'");
    header("Location: admin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM notes WHERE id = '$delete_id'");
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NoteIt!</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <div class="logo">Note<span>It!</span></div>
        <nav class="nav-links">
            <a href="home.php">HOME</a>
            <a href="signin.php">SIGN OUT</a>
        </nav>
    </header>

    <div class="content-container">
        <div class="sidebar">
            <h1><span>Note</span>It!</h1>
            <ul>
                <li><a href="admin.php">All Notes</a></li>
                <li><a href="favorite.php">Favorites</a></li>
                <li><a href="archived.php">Archives</a></li>
            </ul>

            <div class="user-info">
                <h3>Hello Welcome</h3>
                <p><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
        </div>

        <div class="content">
            <h2>Admin Dashboard</h2>

            <form action="admin.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search Notes" value="<?= htmlspecialchars($search_query) ?>" />
                <button type="submit">Search</button>
            </form>

            <h3>Add New Note</h3>
            <form action="admin.php" method="POST">
                <input type="text" name="title" placeholder="Title" required />
                <textarea name="content" placeholder="Note Content" required></textarea>
                <button type="submit" name="add_note">Add Note</button>
            </form>

            <h3>All Notes</h3>
            <div class="notes-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="note-card" id="note<?= $row['id'] ?>">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                        <div class="note-footer">
                            <span class="date"><?= htmlspecialchars($row['created_at']) ?></span>
                        </div>
                        <div class="note-actions">
                            <a href="admin.php?favorite_id=<?= $row['id'] ?>">
                                <button class="<?= $row['is_favorite'] ? 'favorite' : '' ?>">Favorite</button>
                            </a>
                            <a href="admin.php?archive_id=<?= $row['id'] ?>">
                                <button class="<?= $row['is_archived'] ? 'archived' : '' ?>">Archive</button>
                            </a>
                            <a href="admin.php?delete_id=<?= $row['id'] ?>">
                                <button>Delete</button>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>