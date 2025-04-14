<?php ob_start();
  session_start();// Check if the user is logged in

  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    include 'header.php';

}
?>


<html lang="en">
<head><link rel="stylesheet" type="text/css" href="deptstyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ESE Patterns</title>

    <script>
        function generateQuestions() {
            const questionCount = document.getElementById('questionCountInput').value;
            const questionContainer = document.getElementById('questionContainer');
            questionContainer.innerHTML = ''; // Clear previous questions

            for (let i = 1; i <= questionCount; i++) {
                const questionDiv = document.createElement('div');
                questionDiv.innerHTML = `
                    <label>Question ${i}: </label><br>
                    <label for="subQuestionCount${i}">Number of Subquestions:</label>
                    <input type="number" id="subQuestionCount${i}" name="subqnum${i}" min="0" value="0" onchange="generateSubQuestions(${i});"><br>
                    <div id="subQuestionContainer${i}"></div>
                    <br>
                `;
                questionContainer.appendChild(questionDiv);
            }
        }

        function generateSubQuestions(questionIndex) {
            const subQuestionCount = document.getElementById(`subQuestionCount${questionIndex}`).value;
            const subQuestionContainer = document.getElementById(`subQuestionContainer${questionIndex}`);
            subQuestionContainer.innerHTML = ''; // Clear previous subquestions

            for (let j = 1; j <= subQuestionCount; j++) {
                subQuestionContainer.innerHTML += `
                    <label>Subquestion ${j} for Question ${questionIndex}: <input type="text" name="subquestion${questionIndex}_${j}" value="Q${j}" required><input type="number" name="maxmarks${questionIndex}_${j}" value=20 required></label><br>
                `;
            }
        }
    </script>

    <style>
         input[type="number"] {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
    width: 170px;
  }
    </style>
</head>
<body>
    <div class="glassmorphism-box">
    <form action="" method="post">
        <label for="name">Pattern Name: </label>
        <input type="text" name="pattern_name" id="name" >
        <br>
        <label for="questionCountInput">Enter Number of Questions:</label>
        <input type="number" name="qnum" id="questionCountInput" min="1" required onchange="generateQuestions();">
        <div id="questionContainer"></div>
        <br>
        <button id="butt" type="submit">Submit</button>
    </form><script src="htmx.js"></script>
    <table id="department-table">
    <tr>
        <th>Pattern Name</th>
        <th>Actions</th>
    </tr>
    <?php
    // Database connection
    $db_host = 'localhost';
    $db_username = 'coporoot';
    $db_password = 'ouT5sHs4UbBAKG6';
    $db_name = 'coponew'; 
    $conn = new mysqli($db_host, $db_username, $db_password, $db_name);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch existing patterns
    $query = "SELECT * FROM esepatterns WHERE id IN (SELECT MAX(id) FROM esepatterns GROUP BY pattern_labels) ";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['pattern_labels']) . "</td>";
            echo "<td>
                    <form action='' method='post' style='display:inline;'>
                        <input type='hidden' name='action' value='edit'>
                        <input type='hidden' name='pattern_labels' value='" . $row['pattern_labels'] . "'>
                        <input type='text' name='pattern_name' value='" . htmlspecialchars($row['pattern_labels']) . "' required>
                        <button id='butt' type='submit'>Edit</button>
                    </form>
                    <form action='' method='post' style='display:inline;'>
                        <input type='hidden' name='pattern_labels' value='" . $row['pattern_labels'] . "'>
                        <input type='hidden' name='action' value='delete'>
                        <button id= 'butt' type='submit' onclick='return confirm(\"Are you sure you want to delete this pattern?\");'>Delete</button>
                    </form>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No patterns found.</td></tr>";
    }
    ?>
</table>
</div>
</body>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['qnum']) && isset($_POST['pattern_name'])) {
    $db_host = 'localhost';
    $db_username = 'coporoot';
    $db_password = 'ouT5sHs4UbBAKG6';
    $db_name = 'coponew'; 
    $conn = new mysqli($db_host, $db_username, $db_password, $db_name);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    function determineLevel($percentage, $upperRange, $lowerRange) {
        if ($percentage >= $upperRange) {
            return 3;
        } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
            return 2;
        } else {
            return 1;
        }
    }

    $qnum=$_POST['qnum'];
    $pattern_name=$_POST['pattern_name'];
    $pattern_labels = "SELECT DISTINCT pattern_labels FROM esepatterns";
    $stmt = $conn->prepare($pattern_labels);
    $stmt->execute();
    $result = $stmt->get_result();
    $name=true;
    while ($row = $result->fetch_assoc()){
        if ($pattern_name==$pattern_labels) {
            $name=false;
        }
    }
    if ($name) {
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO esepatterns (qnumber, subqnum, labels, max_marks,pattern_labels) VALUES (?, ?, ?, ?,?)");

    // Loop through the questions
    for ($i = 1; $i <= $qnum; $i++) {
        // Get the number of questions
        $subqnum = $_POST['subqnum'.$i];
        // Loop through the subquestions (assuming a maximum of 3 subquestions)
        for ($j = 1; $j <= $subqnum; $j++) {
            $subquestionKey = "subquestion{$i}_{$j}";
            $maxmarksKey = "maxmarks{$i}_{$j}";

            // Check if the keys exist in the POST array
            if (isset($_POST[$subquestionKey]) && isset($_POST[$maxmarksKey])) {
                $labels = $_POST[$subquestionKey];
                $max_marks = $_POST[$maxmarksKey];

                // Bind parameters and execute the statement
                $stmt->bind_param("iisis", $i, $j, $labels, $max_marks,$pattern_name);
                $stmt->execute();
            }
        }
    }

    }

}
// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pattern_labels'])) {
    $pattern_labels = $_POST['pattern_labels'];
    
    if ($_POST['action'] == 'edit') {
        $pattern_name = $_POST['pattern_name'];

        // Update the pattern in the database
        $stmt = $conn->prepare("UPDATE esepatterns SET pattern_labels = ? WHERE pattern_labels = ?");
        $stmt->bind_param("ss", $pattern_name, $pattern_labels);
        $stmt->execute();
        $stmt->close();
        
    } elseif ($_POST['action'] == 'delete') {
        // Handle delete logic
        $stmt = $conn->prepare("DELETE FROM esepatterns WHERE pattern_labels = ?");
        $stmt->bind_param("s", $pattern_labels);
        $stmt->execute();
        $stmt->close();
    }
    ob_clean();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit; // Ensure no further code is executed after the redirect
}
    
?>