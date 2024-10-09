<?php     // Create a new spreadsheet
            require 'vendor/autoload.php';

            use PhpOffice\PhpSpreadsheet\Spreadsheet;
            use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}

else {
    $dashboard = 'Theory';
    include 'eseheader.php';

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

       
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set the table data to the spreadsheet
            $sheet->setCellValue('A1', 'CO');
            $sheet->setCellValue('B1', 'Prev Yr Attainment');
            $sheet->setCellValue('C1', 'Current Attainment');
            $sheet->setCellValue('D1', 'Reason');

            $row = 2;
            foreach ($attainmentData as $co => $data) {
                $sheet->setCellValue("A{$row}", $co);
                $sheet->setCellValue("B{$row}", $data['PrevYrAttainment']);
                $sheet->setCellValue("C{$row}", $data['CurrentAttainment']);
                $sheet->setCellValue("D{$row}", $data['Reason']);
                $row++;
            }

            // Save the spreadsheet to an Excel file
            $writer = new Xlsx($spreadsheet);
            $filename = "Theory_Closure_Table_{$commonid}.xlsx";
            $writer->save('theorysavedata/'.$filename);
            header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-disposition: attachment; filename='.$filename);

ob_end_clean();

$writer->save('php://output');
            exit;
        } else {
            echo "No results found";
        }
    } else {
        echo "Commonid is not set";
    }
}
?>