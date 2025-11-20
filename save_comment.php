<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $comment = htmlspecialchars($_POST['comment']);
    
    $commentData = "Nama: $name\nKomentar: $comment\n\n";
    file_put_contents('comments.txt', $commentData, FILE_APPEND);
    
    header("Location: index.html?status=success");
    exit();
}
?>
