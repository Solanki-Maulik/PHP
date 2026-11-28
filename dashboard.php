<?php 
session_start();
require 'wordobe.php';

if (!isset($_SESSION['email']) || $_SESSION['email'] != 'w1112w@g.in') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM forums";
$result = $conn->query($sql);
?>

<a href="login.php">Logout</a>
<hr>

<?php while($row = $result->fetch_assoc()) { ?>
    <p>
        <?php echo $row["id"]; 
        echo " - " . $row["firstname"];
        echo " - " . $row["email"]; ?>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick=alert("Sure?")>Delete</a>
    </p>
<?php } ?>
