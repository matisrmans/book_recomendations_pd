<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saving</title>
</head>
<body>
    <?php
        require_once 'Review.php';
        
        $local = "localhost";
        $user = "book_review_user_24092025";
        $pass = "password";
        $db = "book_review_24092025";

        $conn = new mysqli($local, $user,$pass,$db);

        if ($conn->connect_error){
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO book_review(full_name, book_title, review_text, rating) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss", $full,$title,$review,$rating);


        $full = $_POST['first'] . " " . $_POST['last'];
        $title = $_POST['book_title'];
        $review = $_POST['review_text'];
        $rating = $_POST['rating'];
        $rev = new Review($full, $title, $review, $rating);
        $stmt->execute();

        var_dump($rev);

        echo "Succesfully Added!!";


        $stmt->close();
        $conn->close();
    ?>

    <a href="index.html">Return to form</a>
    <a href="script_list.php">Go to list</a>
</body>
</html>