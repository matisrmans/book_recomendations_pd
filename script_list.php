<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
</head>
<body>
    <?php
        $local = "localhost";
        $user = "book_review_user_24092025";
        $pass = "password";
        $db = "book_review_24092025";

        $conn = new mysqli($local, $user,$pass,$db);

        if ($conn->connect_error){
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM book_review";
        $result = $conn->query($sql);

        if ($result->num_rows >0) {
            while($row = $result->fetch_assoc()){
                echo "<ul>";
                echo "<li>id: " . $row['id'] . "</li><br>";
                echo "<li>name: " . $row['full_name'] . "</li><br>";
                echo "<li>title: " . $row['book_title'] . "</li><br>";
                echo "<li>review: " . $row['review_text'] . "</li><br>";
                echo "<li>rating: " . $row['rating'] . "</li><br>";
                echo "</ul>";
            }
        }else{
            echo "0 results";
        }

    
    ?>

    <a href=index.html>Go back to form</a>


</body>
</html>