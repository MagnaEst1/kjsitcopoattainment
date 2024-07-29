<?php

require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
$db_name = 'save_data';

// Create a connection to the database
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

// Step 1: Read the Excel data into a PHPSpreadsheet object
//$reader = new Xlsx();
//$spreadsheet = $reader->load('copod1.xlsx'); // Update the path to your file
//$worksheet = $spreadsheet->getActiveSheet();

if (isset($_FILES['excel_file'])) {
    $file_tmp = $_FILES['excel_file']['tmp_name'];
    $file_name = $_FILES['excel_file']['name'];
    $file_type = $_FILES['excel_file']['type'];
    $file_size = $_FILES['excel_file']['size'];

    if ($file_type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
        $reader = new Xlsx();
        $spreadsheet = $reader->load($file_tmp);
        $worksheet = $spreadsheet->getActiveSheet();
    } else {
        echo "Invalid file type. Please upload an Excel file (.xlsx).";
        exit;
    }
} else {
    echo "No file uploaded.";
    exit;
}

// Step 3: Calculate the number of students meeting or exceeding target for each question


$marksQ1 = $worksheet->rangeToArray('C2:C'. $worksheet->getHighestRow()); 
$marksQ2 = $worksheet->rangeToArray('D2:D'. $worksheet->getHighestRow()); 
$marksQ3 = $worksheet->rangeToArray('E2:E'. $worksheet->getHighestRow()); 
$marksQ4 = $worksheet->rangeToArray('F2:F'. $worksheet->getHighestRow()); 
$marksQ5 = $worksheet->rangeToArray('G2:G'. $worksheet->getHighestRow()); 
$marksQ6 = $worksheet->rangeToArray('H2:H'. $worksheet->getHighestRow()); 

// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow()-1;
$count=0;
$sum=0;
$average="";
foreach ($marksQ1 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;

echo $average;

echo " ";

$count=0;
$sum=0;
foreach ($marksQ2 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;
echo $average;

echo " ";

$count=0;
$sum=0;
foreach ($marksQ3 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;
echo $average;
echo " ";

$count=0;
$sum=0;
foreach ($marksQ4 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;
echo "$average";

echo " ";

$count=0;
$sum=0;
foreach ($marksQ5 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;
echo $average;

echo " ";

$count=0;
$sum=0;

foreach ($marksQ6 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum=$cell[0]+$sum;
    }
}
$average=$sum/$count;
echo $average;

echo " ";
// output the result


echo "<head>";
echo "    <link rel='stylesheet' type='text/css' href='at.css'>";
echo "</head>";
echo "<div class=\"colevelstt\">";




// output the result in the container
echo $average;
echo "<br><br>";
echo "<button onclick=\"location.href='at1.html'\" id=\"butt\">Continue</button>";
echo " ";
echo "<button onclick=\"history.go(-1)\" id=\"butt\">Back</button>";

echo "</div>";
$common_id =$_COOKIE['common_id'];
//$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
//setcookie('common_id', $common_id, time() + 18000);
/*foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    //$sql = "UPDATE co_levels SET TT1_Level='$averageLevel' where Common_ID='$common_id' AND CO='$co'";
    //$sql = "INSERT INTO co_levels (Common_ID, CO, TT1_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    $sql = "SELECT * FROM co_levels WHERE Common_ID='$common_id' AND CO='$co'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE co_levels SET TT1_Level='$averageLevel' WHERE Common_ID='$common_id' AND CO='$co'";
    } else {
        $sql = "INSERT INTO co_levels (Common_ID, CO, TT1_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    }
    mysqli_query($conn, $sql);
}
*/
mysqli_close($conn);

//header('Location: at1.html');
exit
?>
