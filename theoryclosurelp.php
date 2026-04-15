<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['ajax']) && $_GET['ajax'] === '1') {
      $commonid = $_GET['commonid'] ?? '';
      $username = $_COOKIE['username'] ?? '';

      header('Content-Type: application/json');

      if ($commonid === '' || $username === '') {
          echo json_encode(array('success' => false, 'message' => 'Missing session details.'));
          exit;
      }

      $servername = "localhost";
      $dbUsername = "coporoot";
      $password = "ouT5sHs4UbBAKG6";
      $dbname = "coposave_data";

      $saveConn = new mysqli($servername, $dbUsername, $password, $dbname);
      if ($saveConn->connect_error) {
          echo json_encode(array('success' => false, 'message' => 'Connection failed'));
          exit;
      }

      $data = array();
      for ($i = 1; $i <= 6; $i++) {
          $data["CO$i"] = array(
              "PrevYrAttainment" => $_POST["PrevYrAttainment$i"],
              "CurrentAttainment" => $_POST["CurrentAttainment$i"],
              "Reason" => $_POST["Reason$i"]
          );
      }

      $sql = "INSERT INTO attainment_data (commonid, username, co, prevyr_attainment, current_attainment, reason) VALUES ";
      $values = array();
      foreach ($data as $co => $row) {
          $values[] = "('$commonid', '$username', '$co', '{$row['PrevYrAttainment']}', '{$row['CurrentAttainment']}', '{$row['Reason']}')";
      }
      $sql .= implode(", ", $values);
      $sql .= " ON DUPLICATE KEY UPDATE username = VALUES(username), prevyr_attainment = VALUES(prevyr_attainment), current_attainment = VALUES(current_attainment), reason = VALUES(reason)";

      if ($saveConn->query($sql)) {
          echo json_encode(array(
              'success' => true,
              'next' => 'potable.php?commonid=' . rawurlencode($commonid)
          ));
      } else {
          echo json_encode(array('success' => false, 'message' => 'Save failed.'));
      }
      $saveConn->close();
      exit;
  }


  else{
    include 'eseheader.php';
// Check if the commonid is set in the GET request
    $showTable = false;
    $pageMessage = '';
    $savedData = array();
    $currentYrAttainment = array();
    $data = array();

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
        $showTable = true;
        // Initialize an empty array to store the CurrentYr attainment
        // Loop through the results and store the CurrentYr attainment in the array
        while($row = $result->fetch_assoc()) {
            $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
        }
    }

    if ($showTable) {
        $savedSql = "SELECT co, prevyr_attainment, reason FROM attainment_data WHERE commonid = '$commonid'";
        $savedResult = $conn->query($savedSql);

        if ($savedResult && $savedResult->num_rows > 0) {
            while ($savedRow = $savedResult->fetch_assoc()) {
                $savedData[$savedRow["co"]] = array(
                    "PrevYrAttainment" => $savedRow["prevyr_attainment"],
                    "Reason" => $savedRow["reason"]
                );
            }
        }

        for ($i = 1; $i <= 6; $i++) {
            if (!isset($currentYrAttainment["CO$i"])) {
                $currentYrAttainment["CO$i"] = 0;
            }
        }
    } else {
        $pageMessage = "No Attainment is calculated before filling the closure table.";
    }
} else {
    $pageMessage = "Commonid is not set";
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
$sql .= " ON DUPLICATE KEY UPDATE username = VALUES(username), prevyr_attainment = VALUES(prevyr_attainment), current_attainment = VALUES(current_attainment), reason = VALUES(reason)";
$conn->query($sql);

    echo "<script>window.location.href='theoryclosurelpsavedata.php?commonid=$commonid';</script>";
exit;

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
    <script>
    if (window.history.replaceState) {
        window.history.replaceState(null, '', window.location.href);
    }
    </script>
    <?php if ($showTable) { ?>
    <h1>Theory Closure Table</h1>
    <div  class="op">

           <form method="post" id="closureForm">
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
                <td><input type="number" min="0" max="3" step="0.01" name="PrevYrAttainment<?= $i ?>" value="<?php echo htmlspecialchars($savedData["CO$i"]["PrevYrAttainment"] ?? ''); ?>"></td>
                <td><input class="attnew" type="number" min="0" max="3" step="0.01" name="CurrentAttainment<?= $i ?>" style="background-color: #f0f0f0;" value="<?php echo number_format((float)($currentYrAttainment["CO$i"] ?? 0), 2); ?>"></td>
                <td><input type="text" name="Reason<?= $i ?>" value="<?php echo htmlspecialchars($savedData["CO$i"]["Reason"] ?? ''); ?>"></td>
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

const closureForm = document.getElementById('closureForm');
if (closureForm) {
    closureForm.addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(closureForm);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'theoryclosurelp.php?commonid=<?php echo rawurlencode($commonid ?? ''); ?>&ajax=1', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success && response.next) {
                        window.location.href = response.next;
                    } else {
                        alert(response.message || 'Could not save closure data.');
                    }
                } catch (error) {
                    alert('Could not save closure data.');
                }
            } else {
                alert('Request failed. Returned status of ' + xhr.status);
            }
        };
        xhr.send(formData);
    });
}
</script>
               <?php if (!empty($data)) {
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
    <?php } ?>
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
    <?php } else { ?>
        <h1>Theory Closure Table</h1>
        <div class="op">
            <p><?php echo htmlspecialchars($pageMessage); ?></p>
            <button id="butt" onclick='window.history.go(-1)'>Back</button>
        </div>
    <?php } ?>
   
    </body>

 
</html>

<?php
include 'esefooter.php';
?>

<?php } ?>
