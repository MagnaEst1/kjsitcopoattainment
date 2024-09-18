    <?php
    ob_start();
        require_once '../vendor/autoload.php';
        use PhpOffice\PhpSpreadsheet\Spreadsheet;
        use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: adminlogin.html');
    exit;
}else {
    include 'header.php';
    if (isset($_SESSION['message'])) {
        echo $_SESSION['message'];
        unset($_SESSION['message']); // Remove the message from the session
    }
    // Database connection parameters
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

    // Handle add subject request
    if (isset($_POST["add_subject"])) {
        $subject_name = $_POST["subject_name"];
        $department_id = $_POST["department_id"];
        $semester_id = $_POST["semester_id"];

        // Insert subject into the database
        $sql = "INSERT INTO subjects (subject_name, department_id, semester_id) VALUES ('$subject_name', '$department_id', '$semester_id')";

        if ($conn->query($sql) === TRUE) {
            
        $_SESSION['message'] = "Subject added successfully!";
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    // Handle remove subject request
    if (isset($_POST["remove_subject"])) {
        $subject_id = $_POST["subject_id"];

        // Delete subject from the database
        $sql = "DELETE FROM subjects WHERE subject_id = '$subject_id'";

        if ($conn->query($sql) === TRUE) {
            
        $_SESSION['message'] = "Subject removed successfully!";
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    echo "<h2>Add Subject</h2>";
    echo "<form method='POST'>";
    echo "<div id=\"box\">";
    echo "Subject Name: <input type='text' name='subject_name' ><br><br>";
    echo "Department: <select name='department_id'>";
   
    
    // Retrieve departments from the database
    $sql = "SELECT * FROM departments";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<option value='". $row["id"]. "'>". $row["department_name"]. "</option>";
        }
    }
    
    echo "</select><br><br>";
    echo "Semester: <select name='semester_id'>";
    
    // Retrieve semesters from the database
    $sql = "SELECT * FROM semesters";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<option value='". $row["semester_id"]. "'>". $row["semester_name"]. "</option>";
        }
    }
    
    echo "</select><br><br>";
    echo "<input type='submit' name='add_subject' value='Add' id='butt'>";
    echo "</form>";
    echo "</div>";
    // Retrieve subjects from the database
    $sql = "SELECT * FROM subjects";
    $result = $conn->query($sql);

    // Display subjects in a table
    echo "<head> <link rel=\"stylesheet\" type=\"text/css\" href=\"subjstyle.css\"></head>";
    
    echo "<h2>Existing Subjects</h2>";
    
echo "<input type='text' id='search-input' placeholder='Search'>";?>
<script>
    var searchInput = document.getElementById('search-input');
    searchInput.addEventListener('keyup', function() {
        var searchTerm = searchInput.value.toLowerCase();
        var tableRows = document.getElementById('department-table').rows;
        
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
</script><?php
    // Retrieve subjects from the database
$sql = "SELECT s.subject_id, s.subject_name, d.department_name, s.semester_id, sy.year 
FROM subjects s 
LEFT JOIN departments d ON s.department_id = d.id 
LEFT JOIN subjectyears sy ON s.subject_id = sy.subject_id";
$result = $conn->query($sql);

echo "<table border='1' id=\"department-table\" >";
echo "<tr><th>Subject ID</th><th>Subject Name</th><th>Department</th><th>Semester</th><th>Year</th><th>Actions</th></tr>";

if ($result->num_rows > 0) {
// Output data of each row
while($row = $result->fetch_assoc()) {
echo "<tr>";
echo "<td>" . $row["subject_id"] . "</td>";
echo "<td>" . $row["subject_name"] . "</td>";
echo "<td>" . $row["department_name"] . "</td>";
echo "<td>" . $row["semester_id"] . "</td>";
echo "<td>" . $row["year"] . "</td>";
echo "<td>";
echo "<form method='POST'>";
echo "<input type='hidden' name='subject_id' value='" . $row["subject_id"] . "'>";
echo "<input type='submit' name='remove_subject' id=\"butt\" value='Remove'>";
echo "</form>";
echo "</td>";
echo "</tr>";
}
} else {
echo "<tr><td colspan='6'>No subjects found.</td></tr>";
}
echo "</table>";
// Display form for adding a new subject
    echo "<h2>Import from Excel File</h2>";
echo "<form method='POST' enctype='multipart/form-data'>";
echo "<input type='file' name='excel_file' accept='.xlsx, .xls'>";

echo "<input id=\"butt\" type='submit' name='excelimport' value='Import'>";
echo "</form>";

    if (isset($_POST["excelimport"])) {
        $excel_file = $_FILES["excel_file"]["tmp_name"];
    
        $reader = new Xlsx();
        $spreadsheet = $reader->load($excel_file);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
    $i = 0;
        foreach ($sheetData as $row) {
            $i++;
    if ($i == 1) {
        continue; // Skip the first row
    }
            $subject_name = $row[0];
            $department_id = $row[1];
            $semester_id = $row[2];
            if (empty($department_id) || !is_numeric($department_id)) {
               // echo "Error: Invalid department ID '$department_id' in row " . ($i + 1) . ". Skipping this row.";
                continue;
            }
            // Insert subject into the database
            $sql = "INSERT INTO subjects (subject_name, department_id, semester_id) VALUES ('$subject_name', '$department_id', '$semester_id')";
            $conn->query($sql);
        }
        $_SESSION['message'] = "Subjects imported successfully!";
        header("Location: ".$_SERVER['REQUEST_URI']);
        
        exit;
        
    }
// Handle add subject to year request
if (isset($_POST["add_subject_to_year"])) {
    $subject_id = $_POST["subject_id"];
    $year = $_POST["year"];

    // Insert subject to year into the database
    $sql = "INSERT INTO subjectyears (year, subject_id) VALUES ('$year', '$subject_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Subject added to year successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
echo "<hr><h2>Add Subject to Year</h2>";


echo "<h2>Import from Excel File</h2>";
echo "<form method='POST' enctype='multipart/form-data'>";
echo "<input type='file' name='excel_file' accept='.xlsx, .xls'>";

echo "<input id=\"butt\" type='submit' name='subjectyrimprt' value='Import'>";
echo "</form>";

if (isset($_POST["subjectyrimprt"])) {
    $excel_file = $_FILES["excel_file"]["tmp_name"];
    
    $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    $spreadsheet = $reader->load($excel_file);
    $sheetData = $spreadsheet->getActiveSheet()->toArray();
    
    $i = 0;
    foreach ($sheetData as $row) {
        $i++;
        if ($i == 1) {
            continue; // Skip the first row
        }
        $year = $row[0];
        $subject_name = $row[1];
        // Retrieve subject_id from subjects table
        $sql_subject_id = "SELECT subject_id FROM subjects WHERE subject_name = '$subject_name'";
        $result_subject_id = $conn->query($sql_subject_id);
        $subject_id_row = $result_subject_id->fetch_assoc();
        $subject_id = $subject_id_row["subject_id"];

        // Insert subject year into the database
        $sql = "INSERT INTO subjectyears (year, subject_id) VALUES ('$year', '$subject_id')";
        $conn->query($sql);
    }
    $_SESSION['message'] = "Subject years imported successfully!";
    header("Location: ".$_SERVER['REQUEST_URI']);
    exit;
}

echo "<form method='POST'>";?>
<?php
echo "Subject: <select id=\"subject-select\" name=\"subject_id\">";
// Retrieve subjects from the database
$sql = "SELECT * FROM subjects";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<option value='". $row["subject_id"]. "'>". $row["subject_name"]. "</option>";
    }
}

echo "</select><br><br>";
echo "Year: <select name='year'>";

// Get the current year
$current_year = date("Y");

// Generate the year options
for ($i = 0; $i <= 3; $i++) {
    $year = $current_year - $i;
    echo "<option value='". $year . "-" . ($year + 1) . "'>". $year . "-" . ($year + 1) . "</option>";
}

echo "</select><br><br>";
echo "<input type='submit' name='add_subject_to_year' value='Add'>";
echo "</form>";

echo "<table border='1' id=\"department-table\" >";
echo "<tr><th>YS ID</th><th>Year</th><th>Subject</th><th>Actions</th></tr>";



// Handle remove subject from year request
if (isset($_POST["remove_subject_from_year"])) {
    $ys_id = $_POST["ys_id"];

    // Delete subject from year from the database
    $sql = "DELETE FROM subjectyears WHERE ys_id = '$ys_id'";

    if ($conn->query($sql) === TRUE) {
        echo "Subject removed from year successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

if ($result->num_rows > 0) {
    // Output data of each row
    
$sql = "SELECT * FROM subjectyears";
$result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
        $subject_id = $row["subject_id"];
        $sql_subj = "SELECT subject_name FROM subjects WHERE subject_id = '$subject_id'";
        $result_subj = $conn->query($sql_subj);
        $subj_row = $result_subj->fetch_assoc();
        $subject_name = $subj_row["subject_name"];

        echo "<tr>";
        echo "<td>" . $row["ys_id"] . "</td>";
        echo "<td>" . $row["year"] . "</td>";
        echo "<td>" . $subject_name . "</td>";
        echo "<td>";
        echo "<form method='POST'>";
        echo "<input type='hidden' name='ys_id' value='" . $row["ys_id"] . "'>";
        echo "<input type='submit' name='remove_subject_from_year' id=\"butt\" value='Remove'>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No subjects found.</td></tr>";
}
echo "</table>";
    $conn->close();

 } ?>