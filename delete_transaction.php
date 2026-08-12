<?php

include 'includes/session.php';

include 'config/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $delete = "DELETE FROM transactions
               WHERE transaction_id='$id'";

    if(mysqli_query($conn, $delete)){

        header("Location: transactions.php");

    } else {

        echo "Error deleting transaction";

    }

} else {

    header("Location: transactions.php");

}

?>