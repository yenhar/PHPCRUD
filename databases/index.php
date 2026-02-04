<?php
require 'db.php';

// Fetch contacts from database
$stmt = $pdo->query("SELECT id, name, email, phone, image FROM PersonInfo ORDER BY id DESC");
$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts</title>
</head>

<body>
    <div>
        <h2>Hello World</h2>
        <a href="create.php">Create new contact</a>
    </div>

    <ul>
        <?php if (count($contacts) > 0): ?>
            <?php foreach ($contacts as $contact): ?>
                <li>
                    <img src="<?php echo htmlspecialchars($contact['image']); ?>" height="50">

                    <?php
                    echo htmlspecialchars($contact['name']) .
                        " (" .
                        htmlspecialchars($contact['email']) .
                        ", " .
                        htmlspecialchars($contact['phone']) .
                        ")";
                    ?>

                    <a href="delete.php?id=<?php echo $contact['id']; ?>" onclick="return confirm('Delete this contact?')">
                        Delete contact
                    </a>
                    <a href="update.php?id=<?php echo $contact['id']; ?>">Update contact</a>

                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No contacts found.</li>
        <?php endif; ?>
    </ul>
</body>

</html>