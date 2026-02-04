<?php
require 'db.php';

$uploadsDir = 'uploads/';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_NUMBER_INT);

    if ($name && $email && $phone && isset($_FILES['image'])) {

        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $imagePath = $uploadsDir . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {

            // INSERT INTO DATABASE
            $stmt = $pdo->prepare("
                INSERT INTO personinfo (name, email, phone, image)
                VALUES (:name, :email, :phone, :image)
            ");

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':image' => $imagePath
            ]);

            echo "✅ Contact added successfully!";
        } else {
            echo "❌ Image upload failed.";
        }

    } else {
        echo "❌ Invalid input.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>
        Hellow World niqqa

        <form action="create.php" method="post" enctype="multipart/form-data">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" required>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>

            <label for="phone">Phone</label>
            <input id="phone" type="text" name="phone" required>

            <label for="image">Contact Image</label>
            <input id="image" type="file" name="image" accept="image/*" required>

            <button type="submit">Add Contact</button>
        </form>
    </div>


</body>

</html>