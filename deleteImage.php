<?php 

    include_once('functions.php');

    if (isset($_GET['del'])) {
        $id = $_GET['del'];
        $deletedata = new DB_con();
        $sql = $deletedata->deleteImage($id);

        if ($sql) {
            echo "<script>alert('Record Deleted Successfully!');</script>";
            echo "<script>window.location.href='index.php'</script>";
        }
    }
 
    header("location: indexgallery2.php");
?>