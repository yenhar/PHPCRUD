<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db.php';

if (!isset($_GET['id'])) {
    die("No contact ID provided.");
}

$id = (int) $_GET['id'];

// Fetch the current contact
$stmt = $pdo->prepare("SELECT * FROM personinfo WHERE id = :id");
$stmt->execute([':id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    die("Contact not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);

    $imagePath = $contact['image']; // keep old image by default

    if (isset($_FILES['image']) && $_FILES['image']['tmp_name'] !== '') {
        $uploadsDir = 'uploads/';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $imagePath = $uploadsDir . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // Update in database
    $stmt = $pdo->prepare("
        UPDATE personinfo
        SET name = :name, email = :email, phone = :phone, image = :image
        WHERE id = :id
    ");

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':image' => $imagePath,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Contact</title>
</head>

<body>
    <h2>Update Contact</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($contact['name']); ?>" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>" required>

        <label for="phone">Phone</label>
        <input id="phone" type="text" name="phone" value="<?php echo htmlspecialchars($contact['phone']); ?>" required>

        <label for="image">Contact Image</label>
        <input id="image" type="file" name="image" accept="image/*">
        <p>Current image:</p>
        <img src="<?php echo htmlspecialchars($contact['image']); ?>" height="50">

        <button type="submit">Update Contact</button>
    </form>

    <a href="index.php">Back to contacts</a>
</body>

</html>