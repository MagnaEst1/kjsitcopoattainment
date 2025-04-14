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

    // Query to get the attainment data
    $sql = "SELECT co, prevyr_attainment, current_attainment, reason FROM attainment_data WHERE commonid = '$commonid'";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Initialize an empty array to store the attainment data
        $attainmentData = array();

        // Loop through the results and store the attainment data in the array
        while($row = $result->fetch_assoc()) {
            $attainmentData[$row["co"]] = array(
                "PrevYrAttainment" => $row["prevyr_attainment"],
                "CurrentAttainment" => $row["current_attainment"],
                "Reason" => $row["reason"]
            );
        }

        // Close the connection
        $conn->close();

        // Display the data
        ?><head>
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <link rel="stylesheet" type="text/css" href="theoryclosurelpsavedata.css"></head><h1>Theory Closure Table</h1><style>body{padding: 0;}</style><div class="op">
        <?php
        echo "";
        echo "<table class=\"tab\" border='1'>";
        echo "<tr><th>CO</th><th>Prev Yr Attainment</th><th>Current Attainment<br>". $_COOKIE['year'] ."</th><th>Reason</th></tr>";
        foreach ($attainmentData as $co => $data) {
            echo "<tr><td>$co</td><td>{$data['PrevYrAttainment']}</td><td>{$data['CurrentAttainment']}</td><td>{$data['Reason']}</td></tr>";
        }
        echo "</table>";
        if (isset($_GET['view'])) {
            echo "<br><button id=\"butt\" onclick=\"location.href='added.php'\">Back to Dashboard</button>";
        }
        else{
            echo "<button id=\"butt\" class=\"continue\" onclick=\"location.href='potable.php?commonid=$commonid'\">Continue</button>";
            echo "<br><br><button id=\"butt\" onclick='window.history.go(-1)'>Back</button>";
        }
    } else {
        echo "No results found";
    }
} else {
    echo "Commonid is not set";
}
}
?></div>