<?php
include 'db.php';

if (isset($_GET['id'])) {
    $post_id = intval($_GET['id']);
    global $conn;
    
    $query = "SELECT * FROM posts WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo '<div class="post">';
        echo '<h2>' . htmlspecialchars($row['title']) . '</h2>';
        echo '<p class="date">' . htmlspecialchars($row['date']) . '</p>';
        echo '<div class="content">' . nl2br(htmlspecialchars($row['content'])) . '</div>';
        echo '</div>';
    } else {
        echo '<h2>Post not found</h2>';
    }
} else {
    echo '<h2>Poem Title</h2>';
    echo '<p>Select a poem to read</p>';
}
?>