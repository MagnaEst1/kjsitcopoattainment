
<?php
session_start();
ob_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: adminlogin.html');
    exit;
}else {
    include 'header.php'; 
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_SESSION["message"])) {
    echo $_SESSION["message"];
    unset($_SESSION["message"]);
}
$showPatterns = (isset($_GET['show_patterns']) && $_GET['show_patterns'] === '1') || isset($_GET['edit']);
?>
<head>
<link rel="stylesheet" type="text/css" href="pattern.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<div class="outer-container">
<div class="container">
<h1 id="title"><i class="fas fa-diagram-project"></i> Manage Patterns</h1>
<p class="subtext">Create, edit, and organize question patterns with the same workflow as your other admin pages.</p>

<h2><i class="fas fa-circle-plus"></i> Add New Pattern</h2>
<form method="POST" class="add-pattern-form">
    <label for="num_questions"><i class="fas fa-list-ol"></i> Number of Questions:</label>
    <input type="number" id="num_questions" name="num_questions"><br><br>
    <label for="labels"><i class="fas fa-font"></i> Labels:</label>
    <input id="labels" name="labels"><br><br>
    <label for="max_marks"><i class="fas fa-square-poll-horizontal"></i> Max Marks:</label>
    <input type="text" id="max_marks" name="max_marks"><br><br>
    <label for="pattern_name"><i class="fas fa-tag"></i> Pattern Name:</label>
    <input type="text" id="name" name="name"><br><br>
    <input type="hidden" name="add" value="true">
    <input type="submit" id="butt" value="Add">
</form>
<button id="butt" onclick="location.href='./eseqpatterns.php'"><i class="fas fa-file-lines"></i> ESE Patterns</button>

<div class='patterns-toggle-row'>
<?php
if ($showPatterns) {
    echo "<button id=\"butt\" class='existing-patterns-toggle' type='button' onclick=\"window.location.href='managepatterns.php'\"><i class=\"fas fa-angle-double-down arrow\"></i> Hide Existing Patterns</button>";
} else {
    echo "<button id=\"butt\" class='existing-patterns-toggle' type='button' onclick=\"window.location.href='managepatterns.php?show_patterns=1'\"><i class=\"fas fa-angle-double-right arrow\"></i> Show Existing Patterns</button>";
}
?>
</div>
</div>

<?php
if ($showPatterns) {
    $sql = "SELECT * FROM patterns";
    $result = $conn->query($sql);
?>
<div class="existing-patterns-container">
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var searchInput = document.getElementById('search-input');
        if (!searchInput) return;
        searchInput.addEventListener('keyup', function() {
            var searchTerm = searchInput.value.toLowerCase();
            var tableRows = document.getElementById('tab').rows;

            for (var i = 1; i < tableRows.length; i++) {
                var rowText = '';
                for (var j = 0; j < tableRows[i].cells.length; j++) {
                    rowText += tableRows[i].cells[j].textContent.toLowerCase();
                }
                if (rowText.indexOf(searchTerm) === -1) {
                    tableRows[i].style.display = 'none';
                } else {
                    tableRows[i].style.display = 'table-row';
                }
            }
        });
    });
</script>
<?php
    echo "<h2><i class=\"fas fa-table-list\"></i> Existing Patterns</h2>";
    echo "<input type=\"text\" id=\"search-input\" placeholder=\"Search\">";
    if ($result->num_rows > 0) {
        echo "<table id=\"tab\" class=\"department-table\" border='1'>";
        echo "<tr><th><i class='fas fa-tag'></i> Pattern Name</th><th><i class='fas fa-list-ol'></i> Number of Questions</th><th><i class='fas fa-font'></i> Labels</th><th><i class='fas fa-square-poll-horizontal'></i> Max Marks</th><th><i class='fas fa-pen-to-square'></i> Edit</th><th><i class='fas fa-trash'></i> Delete</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["pattern_labels"] . "</td>";
            echo "<td>" . $row["num_questions"] . "</td>";
            echo "<td>" . $row["labels"] . "</td>";
            echo "<td>" . $row["max_marks"] . "</td>";
            echo "<td><button id=\"inbutt\" onclick=\"window.location.href='?show_patterns=1&edit=" . $row["id"] . "'\"><i class='fas fa-pen-to-square'></i> Edit</buttton></td>";
            echo "<td><button id=\"inbutt\" onclick=\"window.location.href='?show_patterns=1&delete_id=" . $row["id"] . "'\"><i class='fas fa-trash'></i> Delete</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No patterns found";
    }
}

// Handle delete request
if (isset($_GET["delete_id"])) {
    $id = $_GET["delete_id"];
    $sql = "DELETE FROM patterns WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION["message"]= "Pattern deleted successfully!";
    ob_end_clean();
    header("Location: " . $_SERVER["PHP_SELF"] . "?show_patterns=1");
    exit;
}
// Edit pattern
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $sql = "SELECT * FROM patterns WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo "<h2><i class='fas fa-pen'></i> Edit Pattern</h2>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
    echo "<label for='name'><i class='fas fa-tag'></i> Name:</label>";
    echo "<input id='name' name='name' value='" . htmlspecialchars($row["pattern_labels"], ENT_QUOTES) . "'>";
    echo "<br><br>";
    //echo "<label for='pattern_name'>Pattern Name:</label>";
    //echo "<input type='text' id='pattern_name' name='pattern_name' value='" . $row["pattern_name"] . "'>";
    //echo "<br><br>";
    echo "<label for='num_questions'><i class='fas fa-list-ol'></i> Number of Questions:</label>";
    echo "<input type='number' id='num_questions' name='num_questions' value='" . $row["num_questions"] . "'>";
    echo "<br><br>";
    echo "<label for='labels'><i class='fas fa-font'></i> Labels:</label>";
    echo "<input id='labels' name='labels' value=" . $row["labels"] . ">";
    echo "<br><br>";
    echo "<label for='max_marks'><i class='fas fa-square-poll-horizontal'></i> Max Marks:</label>";
    echo "<input type='text' id='max_marks' name='max_marks' value='" . $row["max_marks"] . "'>";
    echo "<br><br>";
    echo "<input type='submit' id='butt' value='Update'>";
    echo "</form>";
}

// Update pattern
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = $_POST["id"];
    //$pattern_name = $_POST["pattern_name"];
    $num_questions = $_POST["num_questions"];
    $labels = $_POST["labels"];
    $max_marks = $_POST["max_marks"];
    $pattern_labels = $_POST["name"];

    $sql = "UPDATE patterns SET num_questions = ?, labels = ?, max_marks = ?, pattern_labels = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi",  $num_questions, $labels, $max_marks, $pattern_labels, $id);
    $stmt->execute();

    $_SESSION["message"] = "Pattern updated successfully!";
    ob_end_clean();
    header("Location: " . $_SERVER["PHP_SELF"] . "?show_patterns=1");
    exit;
}

// Add new pattern
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST["id"]) && isset($_POST["num_questions"]) && isset($_POST["labels"]) && isset($_POST["max_marks"])) {
    //$pattern_name = $_POST["pattern_name"];
    $num_questions = $_POST["num_questions"];
    $labels = $_POST["labels"];
    $max_marks = $_POST["max_marks"];
    $pattern_labels = $_POST["name"];
    $sql = "INSERT INTO patterns (num_questions, labels, max_marks, pattern_labels) VALUES ( ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $num_questions, $labels, $max_marks,$pattern_labels);
    $stmt->execute();

    $_SESSION["message"] = "Pattern added successfully!";
    ob_end_clean();
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

$conn->close();
?>
</div>
</div>
</div>

















<?php
}
?>