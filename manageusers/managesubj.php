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
        $year= $_POST["year"];
        // Insert subject into the database
        $sql = "INSERT INTO subjects (subject_name, department_id, semester_id,year) VALUES ('$subject_name', '$department_id', '$semester_id','$year')";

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
    echo "<i class='fas fa-book'></i> Subject Name: <input type='text' name='subject_name'><br><br>";

echo "<i class='fas fa-building'></i> Department: <select name='department_id'>";

   
    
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
    echo "<i class='fas fa-calendar-alt'></i> Semester: <select name='semester_id'>";
    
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
    
    // Get the current year
    $currentYear = date("Y");
    
    // Define the number of years to show before and after the current year
    $yearsToShowBefore = 2; // Last 2 years
    $yearsToShowAfter = 2;  // Upcoming 2 years
    
    echo "<i class='fas fa-calendar'></i> Year: ";
    echo "<select name='year'>";
    
    // Loop for the last 2 years
    for ($i = $yearsToShowBefore; $i > 0; $i--) {
        $year = $currentYear - $i;
        $formattedYear = $year . '-' . substr($year + 1, 2);
        echo "<option value='$year'>$formattedYear</option>";
    }
    
    // Current year
    $formattedYear = $currentYear . '-' . substr($currentYear + 1, 2);
    echo "<option value='$currentYear'>$formattedYear</option>";
    
    // Loop for the upcoming 2 years
    for ($i = 1; $i <= $yearsToShowAfter; $i++) {
        $year = $currentYear + $i;
        $formattedYear = $year . '-' . substr($year + 1, 2);
        echo "<option value='$year'>$formattedYear</option>";
    }
    
    echo "</select><br>";
    
    echo "<button type='submit' name='add_subject' id='butt'>
        <i class='fas fa-plus'></i> Add
      </button>";
    echo "</form>";
    echo "</div>";
    // Retrieve subjects from the database
    $sql = "SELECT * FROM subjects";
    $result = $conn->query($sql);

    // Display subjects in a table
    echo "<head> <link rel=\"stylesheet\" type=\"text/css\" href=\"subjstyle.css\"></head>";
    echo "<h2>Import from Excel File</h2>";
        echo "<div style='margin-bottom:10px;'>";
        echo "<a id=\"butt\" href='download_subject_template.php'><i class='fas fa-download'></i> Download Subject Template</a>";
        echo "</div>";
    echo "<form method='POST' enctype='multipart/form-data'>";
    echo "<input type='file' name='excel_file' accept='.xlsx, .xls'>";
    
    echo "<input id=\"butt\" type='submit' name='excelimport' value='Import'>";
    echo "</form>";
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
$sql = "SELECT s.subject_id, s.subject_name, d.department_name, s.semester_id, s.year 
FROM subjects s 
LEFT JOIN departments d ON s.department_id = d.id ";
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
echo "<form method='POST' style='display:inline;'>";
echo "<input type='hidden' name='subject_id' value='" . $row["subject_id"] . "'>";
echo "<button type='submit' name='remove_subject' id='butt' style='background-color: #e74c3c; color:white; border:none; padding: 5px 10px; cursor:pointer;'>
        <i class='fas fa-trash'></i> Remove
      </button>";
echo "</form>";
echo "</form>";
echo "</td>";
echo "</tr>";
}
} else {
echo "<tr><td colspan='6'>No subjects found.</td></tr>";
}
echo "</table>";
// Display form for adding a new subject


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
            $year=$row[3];
            $p=$row[4];
            if (empty($department_id) || !is_numeric($department_id)) {
               // echo "Error: Invalid department ID '$department_id' in row " . ($i + 1) . ". Skipping this row.";
                continue;
            }
            if($p=='p' || $p == 'P'){
                // Insert subject into the database
            $sql = "INSERT INTO subjectspracticals (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$department_id', '$semester_id', '$year')";
            $conn->query($sql);
            }
            if ($p=='s' || $p =='S') {
                // Insert subject into the database
            $sql = "INSERT INTO subjectssat (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$department_id', '$semester_id', '$year')";
            $conn->query($sql);
            }
            if($p==''){
            // Insert subject into the database
            $sql = "INSERT INTO subjects (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$department_id', '$semester_id', '$year')";
            $conn->query($sql);}
        }
        $_SESSION['message'] = "Subjects imported successfully!";
        header("Location: ".$_SERVER['REQUEST_URI']);
        
        exit;
        
    }

    $conn->close();

 } ?> 