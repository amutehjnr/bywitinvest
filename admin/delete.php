<?php require('../includes/conn.php');
session_start();
$okk = $_SESSION['u_id'];


if (isset($_GET['id'])){
            $id = (int)$_GET['id'];

$sql = "DELETE FROM wallet_tbl WHERE id='".$id."'";
    if (mysqli_query($conn,$sql) === TRUE) {
    echo ("<script LANGUAGE='JavaScript'>
    window.alert('Record Deleted');
    window.location.href='wallet.php';
    </script>");
} else {
    echo '<script language="javascript">';
echo 'alert("Error Deleting Record")';
echo '</script>';
}
}



?> 
