<?php
// archived.php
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

$sql = "SELECT * FROM notes WHERE user_id = '{$_SESSION['user_id']}' AND is_archived = 1 ORDER BY created_at DESC";
$result = $conn->query($sql);

if (isset($_GET['archive_id'])) {
    $archive_id = $_GET['archive_id'];
    $conn->query("UPDATE notes SET is_archived = NOT is_archived WHERE id = '$archive_id'");
    header("Location: archived.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM notes WHERE id = '$delete_id'");
    header("Location: archived.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Notes - NoteIt!</title>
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
                <li><a href="archive.php">Archives</a></li>
            </ul>

            <div class="user-info">
                <h3>Hello Welcome</h3>
                <p><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
        </div>

        <div class="content">
            <h2>Archived Notes</h2>
            <div class="notes-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="note-card" id="note<?= $row['id'] ?>">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                        <div class="note-footer">
                            <span class="date"><?= htmlspecialchars($row['created_at']) ?></span>
                        </div>
                        <div class="note-actions">
                            <a href="archived.php?archive_id=<?= $row['id'] ?>">
                                <button class="<?= $row['is_archived'] ? 'archived' : '' ?>">Unarchive</button>
                            </a>
                            <a href="archived.php?delete_id=<?= $row['id'] ?>">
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