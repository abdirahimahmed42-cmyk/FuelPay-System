<?php

include 'includes/session.php';

include 'config/db.php';

$message = "";

if(isset($_POST['save'])){

    $mpesa = $_POST['mpesa_code'];

    $amount = $_POST['amount'];

    $fuel = $_POST['fuel_type'];

    $pump = $_POST['pump_number'];

    $plate = $_POST['vehicle_plate'];

    $attendant = $_SESSION['user'];

    // CHECK DUPLICATE MPESA CODE

    $check = "SELECT * FROM transactions
              WHERE mpesa_code='$mpesa'";

    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){

        $message = "<div class='alert alert-danger'>
                    Duplicate M-Pesa Code!
                    </div>";

    } else {

        $insert = "INSERT INTO transactions(

                    mpesa_code,
                    amount,
                    fuel_type,
                    pump_number,
                    vehicle_plate,
                    attendant

                  )

                  VALUES(

                    '$mpesa',
                    '$amount',
                    '$fuel',
                    '$pump',
                    '$plate',
                    '$attendant'

                  )";

        if(mysqli_query($conn, $insert)){

            $message = "<div class='alert alert-success'>
                        Transaction Saved Successfully
                        </div>";

        } else {

            $message = "<div class='alert alert-danger'>
                        Error Saving Transaction
                        </div>";

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Transaction</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">
                Add Fuel Transaction
            </h2>

            <?php echo $message; ?>

            <form method="POST">

                <div class="mb-3">

                    <label>M-Pesa Code</label>

                    <input type="text"
                           name="mpesa_code"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Amount</label>

                    <input type="number"
                           name="amount"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Fuel Type</label>

                    <select name="fuel_type"
                            class="form-control"
                            required>

                        <option value="">
                            Select Fuel Type
                        </option>

                        <option value="Petrol">
                            Petrol
                        </option>

                        <option value="Diesel">
                            Diesel
                        </option>


                    </select>

                </div>

                <div class="mb-3">

                    <label>Pump Number</label>

                    <select name="pump_number"
                            class="form-control"
                            required>

                        <option value="">
                            Select Pump
                        </option>

                        <option value="Pump 1">
                            Pump 1
                        </option>

                        <option value="Pump 2">
                            Pump 2
                        </option>

                        <option value="Pump 3">
                            Pump 3
                        </option>

                        <option value="Pump 4">
                            Pump 4
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Vehicle Plate</label>

                    <input type="text"
                           name="vehicle_plate"
                           class="form-control">

                </div>

                <button type="submit"
                        name="save"
                        class="btn btn-primary">

                    Save Transaction

                </button>

                <a href="dashboard.php"
                   class="btn btn-secondary">

                    Dashboard

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>