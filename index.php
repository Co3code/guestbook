<?php
    // guestbook/index.php

    // Path to the file where messages will be saved
    $filename = "submissions.txt";

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Clean the input
        $name    = htmlspecialchars(trim($_POST["name"]));
        $message = htmlspecialchars(trim($_POST["message"]));

        // Add timestamp
        $timestamp = date("Y-m-d H:i:s");

        // Prepare data line
        $data = "[$timestamp] Name: $name | Message: $message" . PHP_EOL;

        // Save to file (append to avoid overwriting)
        file_put_contents($filename, $data, FILE_APPEND);

        echo "<p style='color:green;'>✅ Message saved successfully!</p>";
    }

    // Read all messages if file exists
    $messages = [];
    if (file_exists($filename)) {
        $messages = file($filename, FILE_IGNORE_NEW_LINES);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guestbook</title>
</head>
<body>
    <h1>Guestbook</h1>

    <!-- Form to submit new message -->
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" required></textarea><br><br>

        <button type="submit">Submit</button>
    </form>

    <hr>

    <h2>Messages:</h2>
    <?php if (! empty($messages)): ?>
        <ul>
            <?php foreach (array_reverse($messages) as $msg): ?>
                <li><?php echo $msg; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No messages yet. Be the first!</p>
    <?php endif; ?>
</body>
</html>

<!-- 💡 Explanation:
file_put_contents() → saves text to a file.
FILE_APPEND → adds new data at the end (instead of overwriting).
PHP_EOL → adds a line break (so each entry starts on a new line).
htmlspecialchars() + trim() → clean up input before saving.
date() → adds a timestamp, super useful for logs or entries.
-->
