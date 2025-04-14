<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>

<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}


  else{
    $dashboard = 'Theory';include 'eseheader.php';
// Check if the commonid is set in the GET request
if (isset($_GET['commonid'])) {
    $commonid = $_GET['commonid'];

    // Connect to the database
    $servername = "localhost";
    $username = "coporoot";
    $password = "ouT5sHs4UbBAKG6";
    $dbname = "coposave_data";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to get the CurrentYr attainment
    $sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$commonid' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Initialize an empty array to store the CurrentYr attainment
        $currentYrAttainment = array();

        // Loop through the results and store the CurrentYr attainment in the array
        while($row = $result->fetch_assoc()) {
            $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
        }

        // Close the connection
        
    } else {
        echo "No results found";
        $currentYrAttainment = array();
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["CO$i"] = 0;
        }
    }
} else {
    echo "Commonid is not set";
    $currentYrAttainment = array();
    for ($i = 1; $i <= 6; $i++) {
        $currentYrAttainment["CO$i"] = 0;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process the submitted data
    $data = array();
    for ($i = 1; $i <= 6; $i++) {
        $data["CO$i"] = array(
            "PrevYrAttainment" => $_POST["PrevYrAttainment$i"],
            "CurrentAttainment" => $_POST["CurrentAttainment$i"],
            "Reason" => $_POST["Reason$i"]
        );
    }

    // Get the username from the cookie
    $username = $_COOKIE['username'];


// Insert the data into the database
$sql = "INSERT INTO attainment_data (commonid, username, co, prevyr_attainment, current_attainment, reason) VALUES ";
$values = array();
foreach ($data as $co => $row) {
    $values[] = "('$commonid', '$username', '$co', '{$row['PrevYrAttainment']}', '{$row['CurrentAttainment']}', '{$row['Reason']}')";
}
$sql .= implode(", ", $values);
$sql .= " ON DUPLICATE KEY UPDATE prevyr_attainment = VALUES(prevyr_attainment), reason = VALUES(reason)";
$conn->query($sql);

}
$conn->close();
?>

<html>
<head> <link rel="stylesheet" type="text/css" href="theoryclosurelp.css">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attainment Table</title>
    
</head><style>
      input::-webkit-outer-spin-button,
      input::-webkit-inner-spin-button {
         -webkit-appearance: none;
      }

   </style><style>body{padding: 0;}</style>
<body>
    <h1>Theory Closure Table</h1>
    <div  class="op">

           <form method="post">
        <table class="tab">
            <tr>
                <th>CO</th>
                <th>PrevYrAttainment</th>
                <th>CurrentAttainment<br><?php echo $_COOKIE['year'] ?></th>
                <th>Action/Justification/Reason</th>
            </tr>
            <?php for ($i = 1; $i <= 6; $i++) { ?>
            <tr>
                <td>CO<?= $i ?></td>
                <td><input type="number" min="0" max="3" step="0.01" name="PrevYrAttainment<?= $i ?>" value="<?php if (isset($data["CO$i"])) echo $data["CO$i"]['PrevYrAttainment']; ?>"></td>
                <td><input class="attnew" type="number" min="0" max="3" step="0.01" name="CurrentAttainment<?= $i ?>" style="background-color: #f0f0f0;" value="<?php echo number_format($currentYrAttainment["CO$i"], 2); ?>"></td>
                <td><input type="text" name="Reason<?= $i ?>" value="<?php if (isset($data["CO$i"])) echo $data["CO$i"]['Reason']; ?>"></td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <button type="submit" id="butt">Submit</button>
        
    </form>
    <button id="butt" onclick='window.history.go(-1)'>Back</button>
    <script>
   const inputs = document.querySelectorAll('input.attnew');

inputs.forEach(input => {
  input.addEventListener('keydown', (e) => {
    e.preventDefault();
  });
});
</script>
               <?php if (!empty($data)) { 
        echo '<p>Data Submitted</p>';
         
echo "<button id=\"butt\" class=\"continue\" onclick=\"location.href='theoryclosurelpsavedata.php?commonid=$commonid'\">Continue</button>";

    /*<h2>Submitted Data:</h2>
    <table>
        <tr>
            <th>CO</th>
            <th>PrevYrAttainment</th>
            <th>CurrentAttainment</th>
            <th>Reason</th>
        </tr>
        <?php foreach ($data as $co => $row) { ?>
        <tr>
            <td><?= $co ?></td>
            <td><?= $row['PrevYrAttainment'] ?></td>
            <td><?= $row['CurrentAttainment'] ?></td>
            <td><?= $row['Reason'] ?></td>
        </tr>?>
        <?php }
    </table>*/ ?>
    <?php }} ?>
    <?php if (isset($_GET['t'])) {
        ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Values to populate
            const prevYrAttainmentValues = [1, 2, 3, 1, 3, 3];
            const reasonValues = ['A', 'B', 'C', 'D', 'E', 'E'];

            // Populate the fields
            for (let i = 0; i < prevYrAttainmentValues.length; i++) {
                // Set PrevYrAttainment value
                document.querySelector(`input[name="PrevYrAttainment${i + 1}"]`).value = prevYrAttainmentValues[i];
                // Set Reason value
                document.querySelector(`input[name="Reason${i + 1}"]`).value = reasonValues[i];
            }
        });
    </script>
        <?php
    }?>
    </div>
   
    </body>

 
</html>

<?php
include 'esefooter.php';
?>
