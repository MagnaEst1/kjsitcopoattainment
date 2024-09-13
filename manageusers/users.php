<?php
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

// Check if the file was uploaded successfully
if (isset($_FILES['excel_file'])) {
    $file_tmp = $_FILES['excel_file']['tmp_name'];
    $file_name = $_FILES['excel_file']['name'];
    $file_type = $_FILES['excel_file']['type'];
    $file_size = $_FILES['excel_file']['size'];

    // Check if the file is an Excel file
    if ($file_type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || $file_type == 'application/vnd.ms-excel') {
        // Import users from the Excel file
        $reader = new Xlsx();
        $spreadsheet = $reader->load($file_tmp);
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        for ($row = 2; $row <= $highestRow; $row++) {
            $username = $sheet->getCell("A{$row}")->getValue();
            $name = $sheet->getCell("B{$row}")->getValue();
            $department_id = $sheet->getCell("C{$row}")->getValue();
            $role = $sheet->getCell("D{$row}")->getValue();
            $password = $sheet->getCell("E{$row}")->getValue();
        
            // Hash the password using bcrypt
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
            // Insert user into the database
            $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
            $sql = "INSERT INTO users (username, name, department_id, role, password) VALUES ('$username', '$name', '$department_id', '$role', '$hashed_password')";
            mysqli_query($conn, $sql);
        }    } else {
        echo "Error: Invalid file type. Please upload an Excel file.";
    }
} else {
    echo "Error: File not uploaded.";
}
header("Location: add_user.php");
exit;
?>