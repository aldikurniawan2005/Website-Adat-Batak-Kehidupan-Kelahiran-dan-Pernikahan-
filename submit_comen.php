<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['name']);
  $comment = htmlspecialchars($_POST['comment']);

  // Append the comment to a text file
  $file = 'comments.txt';
  $current = file_get_contents($file);
  $current .= "<div class='comment'><h5>$name</h5><p>$comment</p></div>\n";
  file_put_contents($file, $current);

  // Redirect back to the original page
  header("Location: index.php");
  exit();
}
?>
