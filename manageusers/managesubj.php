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

    echo "<link rel='stylesheet' type='text/css' href='subjstyle.css'>";
    echo "<style>
    .outer-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }
    .container {
        font-family: \"Fira Sans Condensed\", sans-serif;
        width: min(980px, 95%);
        margin-top: 40px;
        text-align: center;
        padding: 30px;
        font-size: 20px;
        background-color: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
        border-radius: 10px;
        backdrop-filter: blur(10px);
        animation: slide-up 1s;
    }
    #title {
        color: #a50c22;
        margin-bottom: 8px;
    }
    .subtext {
        margin: 0 0 16px;
        color: #333;
        font-size: 17px;
        text-align: center;
    }
    .add-subject-form {
        max-width: 700px;
        margin: 0 auto 16px;
        text-align: left;
    }
    .field-block {
        margin-bottom: 12px;
    }
    .field-block label {
        display: block;
        margin-bottom: 8px;
        font-weight: 700;
    }
    .field-block input[type='text'],
    .field-block select {
        width: 100%;
        box-sizing: border-box;
    }
    .top-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        margin-bottom: 12px;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid rgba(0, 0, 0, 0.12);
        background: rgba(255, 255, 255, 0.45);
    }
    .import-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
    .import-form label {
        margin: 0;
        font-weight: 700;
    }
    .subjects-toggle-row {
        width: 100%;
        text-align: left;
        margin-top: 8px;
    }
    .existing-subjects-toggle {
        min-width: 250px;
        height: 48px;
        padding: 0 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 17px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .existing-subjects-toggle .arrow {
        font-size: 18px;
        line-height: 1;
    }
    .existing-subjects-container {
        font-family: \"Fira Sans Condensed\", sans-serif;
        width: min(980px, 95%);
        text-align: center;
        padding: 30px;
        font-size: 20px;
        background-color: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
        border-radius: 10px;
        backdrop-filter: blur(10px);
        animation: slide-up 1s;
    }
    #search-input {
        width: min(360px, 100%);
        margin-bottom: 10px;
    }
    </style>";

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
    echo "<div class='outer-container'>";
    echo "<div class='container add-subject-container'>";
    echo "<h1 id='title'><i class='fas fa-book'></i> Manage Subjects</h1>";
    echo "<p class='subtext'>Add a subject manually, or import subjects from Excel file.</p>";
    echo "<form method='POST' class='add-subject-form'>";
    echo "<div class='field-block'><label for='subject_name'><i class='fas fa-book'></i> Subject Name</label><input type='text' id='subject_name' name='subject_name' required></div>";

echo "<div class='field-block'><label for='department_id'><i class='fas fa-building'></i> Department</label><select name='department_id' id='department_id'>";

   
    
    // Retrieve departments from the database
    $sql = "SELECT * FROM departments";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<option value='". $row["id"]. "'>". $row["department_name"]. "</option>";
        }
    }
    
    echo "</select></div>";
    echo "<div class='field-block'><label for='semester_id'><i class='fas fa-calendar-alt'></i> Semester</label><select name='semester_id' id='semester_id'>";
    
    // Retrieve semesters from the database
    $sql = "SELECT * FROM semesters";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<option value='". $row["semester_id"]. "'>". $row["semester_name"]. "</option>";
        }
    }
    
    echo "</select></div>";
    
    // Get the current year
    $currentYear = date("Y");
    
    // Define the number of years to show before and after the current year
    $yearsToShowBefore = 2; // Last 2 years
    $yearsToShowAfter = 2;  // Upcoming 2 years
    
    echo "<div class='field-block'><label for='year'><i class='fas fa-calendar'></i> Year</label>";
    echo "<select name='year' id='year'>";
    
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
    
    echo "</select></div>";
    
    echo "<button type='submit' name='add_subject' id='butt'>
        <i class='fas fa-plus'></i> Add
      </button>";
    echo "</form>";
    echo "<div class='top-actions'>";
    echo "<form method='POST' enctype='multipart/form-data' class='import-form'>";
    echo "<label for='excel_file'><i class='fas fa-upload'></i> Import from Excel:</label>";
    echo "<input id='excel_file' type='file' name='excel_file' accept='.xlsx, .xls'>";
    echo "<input id=\"butt\" type='submit' name='excelimport' value='Import'>";
    echo "<input id=\"butt\" type='submit' name='excelimport_bsh' value='BSH Upload'>";
    echo "<button id=\"butt\" type='button' onclick=\"window.location.href='download_subject_template.php'\"><i class='fas fa-download'></i> Download Subject Template</button>";
    echo "</form>";
    echo "</div>";
    $showSubjects = isset($_GET['show_subjects']) && $_GET['show_subjects'] === '1';

    echo "<div class='subjects-toggle-row'>";
    if ($showSubjects) {
        echo "<button id=\"butt\" class='existing-subjects-toggle' type='button' onclick=\"window.location.href='managesubj.php'\"><i class='fas fa-angle-double-down arrow'></i> Hide Existing Subjects</button>";
    } else {
        echo "<button id=\"butt\" class='existing-subjects-toggle' type='button' onclick=\"window.location.href='managesubj.php?show_subjects=1'\"><i class='fas fa-angle-double-right arrow'></i> Show Existing Subjects</button>";
    }
    echo "</div>";
    echo "</div>";

    if ($showSubjects) {
        echo "<div class='existing-subjects-container'>";
        echo "<h2>Existing Subjects</h2>";
        echo "<input type='text' id='search-input' placeholder='Search'>";
        ?>
<script>
    var searchInput = document.getElementById('search-input');
    if (searchInput) {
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
    }
</script>
<?php
        // Retrieve subjects from the database only when requested.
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
        echo "</div>";
    }
    echo "</div>";
// Display form for adding a new subject


    if (isset($_POST["excelimport"]) || isset($_POST["excelimport_bsh"])) {
        $isBshUpload = isset($_POST["excelimport_bsh"]);
        $excel_file = $_FILES["excel_file"]["tmp_name"];

        if (empty($excel_file)) {
            $_SESSION['message'] = "Please select an Excel file to import.";
            header("Location: ".$_SERVER['REQUEST_URI']);
            exit;
        }

        $bshDepartmentIds = array();
        if ($isBshUpload) {
            $deptSql = "SELECT id FROM departments WHERE LOWER(department_name) LIKE 'bsh%'";
            $deptResult = $conn->query($deptSql);
            if ($deptResult) {
                while ($deptRow = $deptResult->fetch_assoc()) {
                    $bshDepartmentIds[] = $deptRow['id'];
                }
            }

            if (count($bshDepartmentIds) === 0) {
                $_SESSION['message'] = "No departments starting with BSH were found.";
                header("Location: ".$_SERVER['REQUEST_URI']);
                exit;
            }
        }
    
        $reader = new Xlsx();
        $spreadsheet = $reader->load($excel_file);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
    $i = 0;
        foreach ($sheetData as $row) {
            $i++;
    if ($i == 1) {
        continue; // Skip the first row
    }
            $subject_name = trim((string)$row[0]);
            $department_id = trim((string)$row[1]);
            $semester_id = trim((string)$row[2]);
            $year = trim((string)$row[3]);
            $p = strtolower(trim((string)$row[4]));

            // Skip empty lines in the sheet.
            if ($subject_name === '') {
                continue;
            }

            if ($semester_id === '' || !ctype_digit($semester_id)) {
                continue;
            }

            if ($year === '' || !ctype_digit($year)) {
                continue;
            }

            if (!$isBshUpload && ($department_id === '' || !ctype_digit($department_id))) {
               // echo "Error: Invalid department ID '$department_id' in row " . ($i + 1) . ". Skipping this row.";
                continue;
            }

            $targetDepartments = $isBshUpload ? $bshDepartmentIds : array($department_id);

            foreach ($targetDepartments as $targetDepartmentId) {
                if($p === 'p'){
                    // Insert practical subject for each target department
                $sql = "INSERT INTO subjectspracticals (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$targetDepartmentId', '$semester_id', '$year')";
                $conn->query($sql);
                }
                elseif ($p === 's') {
                    // Insert SAT subject for each target department
                $sql = "INSERT INTO subjectssat (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$targetDepartmentId', '$semester_id', '$year')";
                $conn->query($sql);
                }
                else {
                // Insert theory subject for each target department
                $sql = "INSERT INTO subjects (subject_name, department_id, semester_id, year) VALUES ('$subject_name', '$targetDepartmentId', '$semester_id', '$year')";
                $conn->query($sql);
                }
            }
        }
        $_SESSION['message'] = $isBshUpload ? "Subjects uploaded to all BSH departments successfully!" : "Subjects imported successfully!";
        header("Location: ".$_SERVER['REQUEST_URI']);
        
        exit;
        
    }

    $conn->close();

 } ?> 