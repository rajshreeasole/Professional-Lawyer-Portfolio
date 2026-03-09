<?php
if(isset($_POST['name'])){
$server = "localhost:3307";
$username = "root";
$password = "";
$database = "trip";

// Establish connection
$con =mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . $con->connect_error);
}
else{
    // echo "succesffully connected" ;
}

$name  = $_POST['name'] ;
$age   = $_POST['age'] ;
$email = $_POST['email'] ;
$msg   = $_POST['msg'] ;
$sql="INSERT INTO `trip` (`name`, `age`, `email`, `msg`) VALUES ('$name', '$age', '$email', '$msg')";
echo $sql;
if($con->query($sql)== true){
// echo "successfully inserted";
}
else{
    echo "ERROR : -$sql <br> $conn->error";
}

$con->close();
}
?>

<html>
    <body>
        <h1>Hello, Welcome to Rajshree's World</h1>
        <?php
        echo "<p>Hello guys data are successssssfully inserted";
        ?>
        <form action="index.php" method="post">
            <input type="text" name="name" placeholder="Username" required>
            <br>
            <input type="number" name="age" placeholder="Enter Age" required>
            <br>
            <input type="email" name="email" placeholder="Enter Email" required>
            <br>
            <textarea name="msg" placeholder="Enter your message" required></textarea>
            <br>
            <button type="submit">Submit</button>
        </form>
    </body>
</html>