<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    include 'eseheader.php';

}
?>

<!DOCTYPE html>
<html lang="en">
<head><link rel="stylesheet" type="text/css" href="at.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Question Loader</title>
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
</head>
<body>
    <form action="" method="post">
        <input type="text" name="pattern_name" id="name" placeholder="Name">
        <label for="questionCountInput">Enter Number of Questions:</label>
        <input type="number" name="qnum" id="questionCountInput" min="1" required onchange="generateQuestions();">
        <div id="questionContainer"></div>
        <button type="submit">Submit</button>
    </form><script src="htmx.js"></script>
</body>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['qnum'] && $_POST['pattern_name']) {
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
?>