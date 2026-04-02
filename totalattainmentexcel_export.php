<?php
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// Database config
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';
$db = 'coponew';

// Connections
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$connsubj = new mysqli($db_host, $db_username, $db_password, $db);
if ($connsubj->connect_error) {
    die("Connection failed: " . $connsubj->connect_error);
}

$reportName = 'Unknown';
$reportEmail = 'Unknown';
if (isset($_COOKIE['username']) && $_COOKIE['username'] !== '') {
    $username = $_COOKIE['username'];
    $stmt = $connsubj->prepare('SELECT u.name, u.username, d.department_name FROM users u LEFT JOIN departments d ON u.department_id = d.id WHERE u.username = ?');
    if ($stmt) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $reportName = $row['name'] ?? $username;
            $reportEmail = $row['username'] ?? $username;
        } else {
            $reportName = $username;
            $reportEmail = $username;
        }
        $stmt->close();
    }
}

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) return 3;
    elseif ($lowerRange <= $percentage && $percentage < $upperRange) return 2;
    else return 1;
}

function applySheetBranding($worksheet, $sheetTitle, $themeColor, $logoPath, $lastColumn, $year = null, $department = null) {
    $worksheet->mergeCells("A1:{$lastColumn}1");
    $worksheet->mergeCells("A2:{$lastColumn}2");
    $worksheet->mergeCells("A3:{$lastColumn}3");
    
    // Add year and department to the title if provided
    $titleRow1 = 'Attainment';
    if ($year) {
        $titleRow1 .= ' - ' . $year;
    }
    if ($department) {
        $titleRow1 .= ' - ' . $department;
    }
    
    $worksheet->setCellValue('A1', $titleRow1);
    $worksheet->setCellValue('A2', $sheetTitle);
    $worksheet->setCellValue('A3', '');

    $worksheet->getStyle("A1:{$lastColumn}3")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'size' => 16,
            'color' => array('rgb' => '000000')
        ),
        'alignment' => array(
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => $themeColor)
        )
    ));

    $worksheet->getRowDimension(1)->setRowHeight(30);
    $worksheet->getRowDimension(2)->setRowHeight(22);
    $worksheet->getRowDimension(3)->setRowHeight(1);

    if ($logoPath && file_exists($logoPath)) {
        $drawing = new Drawing();
        $drawing->setPath($logoPath);
        $drawing->setHeight(52);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(6);
        $drawing->setOffsetY(4);
        $drawing->setWorksheet($worksheet);
    }
}

function applySheetStyles($worksheet, $headerRow, $dataStartRow, $lastRow, $lastColumn) {
    $worksheet->freezePane('A' . $dataStartRow);

    $worksheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        ),
        'alignment' => array(
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => 'EDEDED')
        )
    ));

    $worksheet->getStyle("A{$headerRow}:{$lastColumn}{$lastRow}")->applyFromArray(array(
        'borders' => array(
            'allBorders' => array(
                'borderStyle' => Border::BORDER_THIN,
                'color' => array('rgb' => 'B0B0B0')
            )
        )
    ));

    $worksheet->getColumnDimension('A')->setWidth(14);
    $worksheet->getColumnDimension('B')->setWidth(28);
    $worksheet->getColumnDimension('C')->setWidth(10);
    $worksheet->getColumnDimension('D')->setWidth(14);
    for ($col = 'E'; $col <= $lastColumn; $col++) {
        $worksheet->getColumnDimension($col)->setWidth(10);
    }
}

function applySectionHeader($worksheet, $row, $title, $lastColumn, $fillColor) {
    $worksheet->mergeCells("A{$row}:{$lastColumn}{$row}");
    $worksheet->setCellValue("A{$row}", $title);
    $worksheet->getStyle("A{$row}:{$lastColumn}{$row}")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        ),
        'alignment' => array(
            'horizontal' => Alignment::HORIZONTAL_LEFT,
            'vertical' => Alignment::VERTICAL_CENTER
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => $fillColor)
        )
    ));
}

function writeTotalAttainmentSection($worksheet, $sectionTitle, $sectionIds, $combined_data, $conn, $connsubj, &$currentRow, $lastColumn, $sectionFillColor, $labelPrefix, $attainmentSource) {
    if (empty($sectionIds)) {
        return;
    }

    $currentRow++;
    applySectionHeader($worksheet, $currentRow, $sectionTitle, $lastColumn, $sectionFillColor);

    foreach ($sectionIds as $common_id) {
        if (!isset($combined_data[$common_id])) {
            continue;
        }

        // Get subject info - first try user_data, then indirect
        $subjectSql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON subjects.semester_id = semesters.semester_id WHERE subject_id = (SELECT subject_id FROM user_data WHERE common_id = '$common_id' LIMIT 1)";
        $subjectResult = $connsubj->query($subjectSql);

        // If not found in user_data, try indirect (indirect table is in coposave_data)
        if (!$subjectResult || $subjectResult->num_rows == 0) {
            $indirectSubjectSql = "SELECT subject_id FROM indirect WHERE common_id = '$common_id' LIMIT 1";
            $indirectSubjectResult = $conn->query($indirectSubjectSql);

            if ($indirectSubjectResult && $indirectSubjectResult->num_rows > 0) {
                $indirectRow = $indirectSubjectResult->fetch_assoc();
                $subject_id = $indirectRow['subject_id'];
                $subjectSql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON subjects.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
                $subjectResult = $connsubj->query($subjectSql);
            }
        }

        // If still not found, try practicals (lab) and SAT
        if (!$subjectResult || $subjectResult->num_rows == 0) {
            $practicalSubjectSql = "SELECT subject_id FROM practicals WHERE common_id = '$common_id' LIMIT 1";
            $practicalSubjectResult = $conn->query($practicalSubjectSql);

            if ($practicalSubjectResult && $practicalSubjectResult->num_rows > 0) {
                $practicalRow = $practicalSubjectResult->fetch_assoc();
                $subject_id = $practicalRow['subject_id'];
                $subjectSql = "SELECT subjectspracticals.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectspracticals JOIN semesters ON subjectspracticals.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
                $subjectResult = $connsubj->query($subjectSql);
            }
        }

        if (!$subjectResult || $subjectResult->num_rows == 0) {
            $satSubjectSql = "SELECT subject_id FROM sat WHERE common_id = '$common_id' LIMIT 1";
            $satSubjectResult = $conn->query($satSubjectSql);

            if ($satSubjectResult && $satSubjectResult->num_rows > 0) {
                $satRow = $satSubjectResult->fetch_assoc();
                $subject_id = $satRow['subject_id'];
                $subjectSql = "SELECT subjectssat.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectssat JOIN semesters ON subjectssat.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
                $subjectResult = $connsubj->query($subjectSql);
            }
        }

        $subjectname = 'Unknown';
        $semester = 'Unknown';
        if ($subjectResult && $subjectResult->num_rows > 0) {
            $row = $subjectResult->fetch_assoc();
            $subjectname = $row["subject_name"];
            $semester = $row["semester_name"];
        }

        // Get PO/PSO data
        $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
        $poResult = $conn->query($query);

        $currentRow++;
        $tableStartRow = $currentRow;
        $tableEndRow = $tableStartRow + 5;

        $worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
        $worksheet->setCellValue("A{$tableStartRow}", $semester);
        $worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
        $worksheet->setCellValue("B{$tableStartRow}", $subjectname);

        $j = 1;
        while ($j <= 6) {
            $co = "CO$j";
            $direct = $combined_data[$common_id]['direct'][$co] ?? 0;
            $indirect = $combined_data[$common_id]['indirect'][$co] ?? 0;
            $attainmentValue = ($attainmentSource === 'indirect') ? $indirect : $direct;

            $worksheet->setCellValue("C{$currentRow}", $labelPrefix . $j);
            $worksheet->setCellValue("D{$currentRow}", $attainmentValue);

            if ($poResult && $poResult->num_rows > 0) {
                $poResult->data_seek($j - 1);
                $poRow = $poResult->fetch_assoc();

                if ($poRow) {
                    for ($i = 1; $i <= 12; $i++) {
                        $value = 0;
                        if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["po$i"]) && $poRow["po$i"] != 0) {
                            $level = determineLevel(($poRow["po$i"] * 100 / $poRow["sum"]), 40, 25);
                            $value = number_format(($attainmentValue * $level) / 3, 2);
                        }
                        $colLetter = Coordinate::stringFromColumnIndex(4 + $i);
                        $worksheet->setCellValue($colLetter . $currentRow, $value);
                    }

                    for ($i = 1; $i <= 3; $i++) {
                        $value = 0;
                        if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["pso$i"]) && $poRow["pso$i"] != 0) {
                            $level = determineLevel(($poRow["pso$i"] * 100 / $poRow["sum"]), 40, 25);
                            $value = number_format(($attainmentValue * $level) / 3, 2);
                        }
                        $colLetter = Coordinate::stringFromColumnIndex(16 + $i);
                        $worksheet->setCellValue($colLetter . $currentRow, $value);
                    }
                }
            }

            $j++;
            $currentRow++;
        }
    }
}

function createAttainmentSheet($spreadsheet, $sheetName, $theory_ids, $practicals_ids, $sat_ids, $conn, $connsubj, $type = 'direct') {
    $worksheet = $spreadsheet->createSheet();
    $worksheet->setTitle($sheetName);

    $lastColumn = 'S';
    $headerRow = 4;
    $dataStartRow = 5;
    $currentRow = 3;

    global $reportName, $reportEmail;
    $logoPath = __DIR__ . DIRECTORY_SEPARATOR . 'kjsieit-logo.png';
    $themeColor = ($type === 'indirect') ? 'E6D7FF' : 'F8D7C1';
    
    // Get year and department from first subject
    $academicYear = null;
    $department = null;
    
    if ($type === 'indirect' && !empty($theory_ids)) {
        // For indirect, fetch from indirect table (coposave_data) joined with subjects from coponew
        $first_common_id = trim($theory_ids[0]);
        $sql = "SELECT s.year, d.department_name FROM indirect i 
                LEFT JOIN coponew.subjects s ON i.subject_id = s.subject_id 
                LEFT JOIN coponew.departments d ON s.department_id = d.id 
                WHERE i.common_id = '$first_common_id' LIMIT 1";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $academicYear = $row['year'];
            $department = $row['department_name'];
        }
    } elseif (!empty($theory_ids)) {
        // For direct, fetch from user_data/subjects
        $first_common_id = trim($theory_ids[0]);
        $sql = "SELECT s.year, d.department_name FROM user_data u 
                JOIN subjects s ON u.subject_id = s.subject_id 
                LEFT JOIN departments d ON s.department_id = d.id 
                WHERE u.common_id = '$first_common_id' LIMIT 1";
        $result = $connsubj->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $academicYear = $row['year'];
            $department = $row['department_name'];
        }
    }
    
    applySheetBranding($worksheet, $sheetName, $themeColor, $logoPath, $lastColumn, $academicYear, $department);
    
    // Header
    $currentRow = $headerRow;
    $worksheet->setCellValue('A' . $currentRow, 'Semester');
    $worksheet->setCellValue('B' . $currentRow, 'Subject');
    $worksheet->setCellValue('C' . $currentRow, 'CO');
    $worksheet->setCellValue('D' . $currentRow, 'Attainment');
    
    // PO1 to PO12
    for ($i = 1; $i <= 12; $i++) {
        $colLetter = Coordinate::stringFromColumnIndex(4 + $i);
        $worksheet->setCellValue($colLetter . $currentRow, 'PO' . $i);
    }
    
    // PSO1 to PSO3
    for ($i = 1; $i <= 3; $i++) {
        $colLetter = Coordinate::stringFromColumnIndex(16 + $i);
        $worksheet->setCellValue($colLetter . $currentRow, 'PSO' . $i);
    }
    
    // Process Theory entries
    if ($type == 'direct' && !empty($theory_ids)) {
        $currentRow++;
        applySectionHeader($worksheet, $currentRow, 'Theory', $lastColumn, 'FCE4D6');
        foreach ($theory_ids as $common_id) {
            $common_id = trim($common_id);
            
            $sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
            $result = $conn->query($sql);
            $subjectSql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON subjects.semester_id = semesters.semester_id WHERE subject_id IN (SELECT subject_id FROM user_data WHERE common_id = '$common_id')";
            $subjectResult = $connsubj->query($subjectSql);
            
            $subjectname = 'Unknown';
            $semester = 'Unknown';
            if ($subjectResult && $subjectResult->num_rows > 0) {
                $row = $subjectResult->fetch_assoc();
                $subjectname = $row["subject_name"];
                $semester = $row["semester_name"];
            }
            
            $currentYrAttainment = array();
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
                }
            } else {
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["CO$i"] = 0;
                }
            }
            
            $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
            $poResult = $conn->query($query);
            
            $currentRow++;
            $tableStartRow = $currentRow;
            $tableEndRow = $tableStartRow + 5;
            
            $worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
            $worksheet->setCellValue("A{$tableStartRow}", $semester);
            $worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
            $worksheet->setCellValue("B{$tableStartRow}", $subjectname);
            
            $j = 1;
            while ($j <= 6) {
                $co = "CO$j";
                $worksheet->setCellValue("C{$currentRow}", $co);
                $worksheet->setCellValue("D{$currentRow}", number_format($currentYrAttainment[$co] ?? 0, 2));
                
                if ($poResult && $poResult->num_rows > 0) {
                    $poResult->data_seek($j - 1);
                    $poRow = $poResult->fetch_assoc();
                    
                    if ($poRow) {
                        for ($i = 1; $i <= 12; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["po$i"]) && $poRow["po$i"] != 0) {
                                $level = determineLevel(($poRow["po$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$co] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
                        }
                        
                        for ($i = 1; $i <= 3; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["pso$i"]) && $poRow["pso$i"] != 0) {
                                $level = determineLevel(($poRow["pso$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$co] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
                        }
                    }
                }
                
                $j++;
                $currentRow++;
            }
            $currentRow++; // Leave blank row
        }
    }
    
    // Process Practicals entries
    if ($type == 'direct' && !empty($practicals_ids)) {
        $currentRow++;
        applySectionHeader($worksheet, $currentRow, 'Practicals', $lastColumn, 'FCE4D6');
        foreach ($practicals_ids as $common_id) {
            $common_id = trim($common_id);
            
            $sql = "SELECT 
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO1 * 0.4 + O_LO * 0.6) ELSE Avg_LO1 END AS Calculated_LO1,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO2 * 0.4 + O_LO * 0.6) ELSE Avg_LO2 END AS Calculated_LO2,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO3 * 0.4 + O_LO * 0.6) ELSE Avg_LO3 END AS Calculated_LO3,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO4 * 0.4 + O_LO * 0.6) ELSE Avg_LO4 END AS Calculated_LO4,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO5 * 0.4 + O_LO * 0.6) ELSE Avg_LO5 END AS Calculated_LO5,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO6 * 0.4 + O_LO * 0.6) ELSE Avg_LO6 END AS Calculated_LO6
            FROM practicals WHERE common_id='$common_id'";
            $result = $conn->query($sql);
            
            $subject_id_sql = "SELECT subject_id FROM practicals WHERE common_id = '$common_id'";
            $subject_id_result = $conn->query($subject_id_sql);
            $subject_id = '';
            if ($subject_id_result && $subject_id_result->num_rows > 0) {
                $sid_row = $subject_id_result->fetch_assoc();
                $subject_id = $sid_row['subject_id'];
            }
            
            $subjectSql = "SELECT subjectspracticals.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectspracticals JOIN semesters ON subjectspracticals.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
            $subjectResult = $connsubj->query($subjectSql);
            
            $subjectname = 'Unknown';
            $semester = 'Unknown';
            if ($subjectResult && $subjectResult->num_rows > 0) {
                $row = $subjectResult->fetch_assoc();
                $subjectname = $row["subject_name"];
                $semester = $row["semester_name"];
            }
            
            $currentYrAttainment = array();
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["LO$i"] = $row["Calculated_LO$i"];
                }
            } else {
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["LO$i"] = 0;
                }
            }
            
            $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
            $poResult = $conn->query($query);
            
            $currentRow++;
            $tableStartRow = $currentRow;
            $tableEndRow = $tableStartRow + 5;
            
            $worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
            $worksheet->setCellValue("A{$tableStartRow}", $semester);
            $worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
            $worksheet->setCellValue("B{$tableStartRow}", $subjectname);
            
            $j = 1;
            while ($j <= 6) {
                $lo = "LO$j";
                $worksheet->setCellValue("C{$currentRow}", $lo);
                $worksheet->setCellValue("D{$currentRow}", number_format($currentYrAttainment[$lo] ?? 0, 2));
                
                if ($poResult && $poResult->num_rows > 0) {
                    $poResult->data_seek($j - 1);
                    $poRow = $poResult->fetch_assoc();
                    
                    if ($poRow) {
                        for ($i = 1; $i <= 12; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["po$i"]) && $poRow["po$i"] != 0) {
                                $level = determineLevel(($poRow["po$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$lo] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
                        }
                        
                        for ($i = 1; $i <= 3; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["pso$i"]) && $poRow["pso$i"] != 0) {
                                $level = determineLevel(($poRow["pso$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$lo] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
                        }
                    }
                }
                
                $j++;
                $currentRow++;
            }
            $currentRow++; // Leave blank row
        }
    }
    
    // Process SAT entries
    if ($type == 'direct' && !empty($sat_ids)) {
        $currentRow++;
        applySectionHeader($worksheet, $currentRow, 'SAT', $lastColumn, 'FCE4D6');
        foreach ($sat_ids as $common_id) {
            $common_id = trim($common_id);
            
            $sql = "SELECT lo1,lo2,lo3,lo4,lo5,lo6 FROM sat WHERE common_id='$common_id'";
            $result = $conn->query($sql);
            
            $subject_id_sql = "SELECT subject_id FROM sat WHERE common_id = '$common_id'";
            $subject_id_result = $conn->query($subject_id_sql);
            $subject_id = '';
            if ($subject_id_result && $subject_id_result->num_rows > 0) {
                $sid_row = $subject_id_result->fetch_assoc();
                $subject_id = $sid_row['subject_id'];
            }
            
            $subjectSql = "SELECT subjectssat.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectssat JOIN semesters ON subjectssat.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
            $subjectResult = $connsubj->query($subjectSql);
            
            $subjectname = 'Unknown';
            $semester = 'Unknown';
            if ($subjectResult && $subjectResult->num_rows > 0) {
                $row = $subjectResult->fetch_assoc();
                $subjectname = $row["subject_name"];
                $semester = $row["semester_name"];
            }
            
            $currentYrAttainment = array();
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["SO$i"] = $row["lo$i"];
                }
            } else {
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["SO$i"] = 0;
                }
            }
            
            $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
            $poResult = $conn->query($query);
            
            $currentRow++;
            $tableStartRow = $currentRow;
            $tableEndRow = $tableStartRow + 5;
            
            $worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
            $worksheet->setCellValue("A{$tableStartRow}", $semester);
            $worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
            $worksheet->setCellValue("B{$tableStartRow}", $subjectname);
            
            $j = 1;
            while ($j <= 6) {
                $so = "SO$j";
                $worksheet->setCellValue("C{$currentRow}", $so);
                $worksheet->setCellValue("D{$currentRow}", number_format($currentYrAttainment[$so] ?? 0, 2));
                
                if ($poResult && $poResult->num_rows > 0) {
                    $poResult->data_seek($j - 1);
                    $poRow = $poResult->fetch_assoc();
                    
                    if ($poRow) {
                        for ($i = 1; $i <= 12; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["po$i"]) && $poRow["po$i"] != 0) {
                                $level = determineLevel(($poRow["po$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$so] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
                        }
                        
                        for ($i = 1; $i <= 3; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["pso$i"]) && $poRow["pso$i"] != 0) {
                                $level = determineLevel(($poRow["pso$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$so] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
                        }
                    }
                }
                
                $j++;
                $currentRow++;
            }
            $currentRow++; // Leave blank row
        }
    }
    
    // Process Indirect entries  
    if ($type == 'indirect' && !empty($theory_ids)) {
        foreach ($theory_ids as $common_id) {
            $common_id = trim($common_id);
            
            $sql = "SELECT CO, levels AS CurrentYr FROM indirect WHERE common_id = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
            $result = $conn->query($sql);
            
            $subIdSql = "SELECT DISTINCT subject_id FROM indirect WHERE common_id = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
            $subject_id_result = $conn->query($subIdSql);
            
            if ($subject_id_result && $subject_id_result->num_rows > 0) {
                $row = $subject_id_result->fetch_assoc();
                $subject_id = $row["subject_id"];
                $subjectSql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON subjects.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
            } else {
                continue;
            }
            
            $subjectResult = $connsubj->query($subjectSql);
            
            $subjectname = 'Unknown';
            $semester = 'Unknown';
            if ($subjectResult && $subjectResult->num_rows > 0) {
                $row = $subjectResult->fetch_assoc();
                $subjectname = $row["subject_name"];
                $semester = $row["semester_name"];
            }
            
            $currentYrAttainment = array();
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
                }
            } else {
                for ($i = 1; $i <= 6; $i++) {
                    $currentYrAttainment["CO$i"] = 0;
                }
            }
            
            $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
            $poResult = $conn->query($query);
            
            $currentRow++;
            $tableStartRow = $currentRow;
            $tableEndRow = $tableStartRow + 5;
            
            $worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
            $worksheet->setCellValue("A{$tableStartRow}", $semester);
            $worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
            $worksheet->setCellValue("B{$tableStartRow}", $subjectname);
            
            $j = 1;
            while ($j <= 6) {
                $co = "CO$j";
                $worksheet->setCellValue("C{$currentRow}", $co);
                $worksheet->setCellValue("D{$currentRow}", number_format($currentYrAttainment[$co] ?? 0, 2));
                
                if ($poResult && $poResult->num_rows > 0) {
                    $poResult->data_seek($j - 1);
                    $poRow = $poResult->fetch_assoc();
                    
                    if ($poRow) {
                        for ($i = 1; $i <= 12; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["po$i"]) && $poRow["po$i"] != 0) {
                                $level = determineLevel(($poRow["po$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$co] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
                        }
                        
                        for ($i = 1; $i <= 3; $i++) {
                            $value = 0;
                            if (isset($poRow["sum"]) && $poRow["sum"] != 0 && isset($poRow["pso$i"]) && $poRow["pso$i"] != 0) {
                                $level = determineLevel(($poRow["pso$i"] * 100 / $poRow["sum"]), 40, 25);
                                $value = number_format((($currentYrAttainment[$co] ?? 0) * $level) / 3, 2);
                            }
                            $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
                        }
                    }
                }
                
                $j++;
                $currentRow++;
            }
            $currentRow++; // Leave blank row
        }
    }
    
    // Add "Total Average" row at the end
    $currentRow++;
    $worksheet->setCellValue("A{$currentRow}", "Total Average");
    $worksheet->mergeCells("A{$currentRow}:C{$currentRow}");

    // Attainment total average (column D)
    $attainmentFormula = "=IF(COUNTIF(D{$dataStartRow}:D" . ($currentRow - 1) . ",\">0\")>0, SUM(D{$dataStartRow}:D" . ($currentRow - 1) . ")/COUNTIF(D{$dataStartRow}:D" . ($currentRow - 1) . ",\">0\"), 0)";
    $worksheet->setCellValue("D{$currentRow}", $attainmentFormula);
    
    // Calculate formulas for each PO column (E to P)
    for ($i = 1; $i <= 12; $i++) {
        $col = chr(68 + $i); // E to P
        $formula = "=IF(COUNTIF({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ",\">0\")>0, SUM({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ")/COUNTIF({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ",\">0\"), 0)";
        $worksheet->setCellValue($col . $currentRow, $formula);
    }
    
    // Calculate formulas for each PSO column (Q to S)
    for ($i = 1; $i <= 3; $i++) {
        $col = chr(80 + $i); // Q to S
        $formula = "=IF(COUNTIF({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ",\">0\")>0, SUM({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ")/COUNTIF({$col}{$dataStartRow}:{$col}" . ($currentRow - 1) . ",\">0\"), 0)";
        $worksheet->setCellValue($col . $currentRow, $formula);
    }
    
    $totalRow = $currentRow;

    applySheetStyles($worksheet, $headerRow, $dataStartRow, $totalRow, $lastColumn);

    // Highlight Total Average row
    $worksheet->getStyle("A{$totalRow}:{$lastColumn}{$totalRow}")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => 'FFF2CC')
        )
    ));

    $currentRow = $totalRow + 3;
    $worksheet->setCellValue("S{$currentRow}", 'Name: ' . $reportName);
    $worksheet->setCellValue("S" . ($currentRow + 1), 'Email: ' . $reportEmail);
    $worksheet->getStyle("S{$currentRow}:S" . ($currentRow + 1))->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        )
    ));

    return array(
        'sheet' => $worksheet,
        'totalRow' => $totalRow
    );
}

function createTotalAttainmentSheet($spreadsheet, $direct_ids, $indirect_ids, $conn, $connsubj, $directTotalRow, $indirectTotalRow) {
    $worksheet = $spreadsheet->createSheet();
    $worksheet->setTitle('Total Attainment');

    $lastColumn = 'S';
    $headerRow = 4;
    $dataStartRow = 5;
    $currentRow = 3;

    global $reportName, $reportEmail;
    $logoPath = __DIR__ . DIRECTORY_SEPARATOR . 'kjsieit-logo.png';
    
    // Get year and department from first direct ID if available
    $academicYear = null;
    $department = null;
    
    if (!empty($direct_ids)) {
        $first_common_id = trim($direct_ids[0]);
        $sql = "SELECT s.year, d.department_name FROM user_data u 
                JOIN subjects s ON u.subject_id = s.subject_id 
                LEFT JOIN departments d ON s.department_id = d.id 
                WHERE u.common_id = '$first_common_id' LIMIT 1";
        $result = $connsubj->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $academicYear = $row['year'];
            $department = $row['department_name'];
        }
    }
    
    applySheetBranding($worksheet, 'Total Attainment', 'DDE7F3', $logoPath, $lastColumn, $academicYear, $department);
    
    // Combine and match common_ids from direct and indirect
    $combined_data = array();
    $direct_sections = array(
        'Theory' => array(),
        'Practicals' => array(),
        'SAT' => array()
    );
    $indirect_section_ids = array();
    
    // Process direct attainment (theory, practicals, SAT)
    foreach ($direct_ids as $common_id) {
        $common_id = trim($common_id);
        $directType = 'Theory';
        
        // Initialize combined_data for this common_id
        if (!isset($combined_data[$common_id])) {
            $combined_data[$common_id] = array('direct' => array(), 'indirect' => array());
        }
        
        // Check coattainment (theory)
        $sql = "SELECT CO, attainment AS att FROM coattainment WHERE commonid = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $combined_data[$common_id]['direct'][$row['CO']] = $row['att'];
            }
            $directType = 'Theory';
        } else {
            // Check practicals (using LO which maps to CO)
            $sql = "SELECT 
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO1 * 0.4 + O_LO * 0.6) ELSE Avg_LO1 END AS Calculated_LO1,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO2 * 0.4 + O_LO * 0.6) ELSE Avg_LO2 END AS Calculated_LO2,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO3 * 0.4 + O_LO * 0.6) ELSE Avg_LO3 END AS Calculated_LO3,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO4 * 0.4 + O_LO * 0.6) ELSE Avg_LO4 END AS Calculated_LO4,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO5 * 0.4 + O_LO * 0.6) ELSE Avg_LO5 END AS Calculated_LO5,
                CASE WHEN O_LO IS NOT NULL THEN (Avg_LO6 * 0.4 + O_LO * 0.6) ELSE Avg_LO6 END AS Calculated_LO6
            FROM practicals WHERE common_id='$common_id'";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                for ($i = 1; $i <= 6; $i++) {
                    $combined_data[$common_id]['direct']["CO$i"] = $row["Calculated_LO$i"];
                }
                $directType = 'Practicals';
            } else {
                // Check SAT (using lo which maps to SO/CO)
                $sql = "SELECT lo1,lo2,lo3,lo4,lo5,lo6 FROM sat WHERE common_id='$common_id'";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    for ($i = 1; $i <= 6; $i++) {
                        $combined_data[$common_id]['direct']["CO$i"] = $row["lo$i"];
                    }
                    $directType = 'SAT';
                }
            }
        }

        if (!in_array($common_id, $direct_sections[$directType], true)) {
            $direct_sections[$directType][] = $common_id;
        }
    }
    
    // Process indirect attainment
    foreach ($indirect_ids as $common_id) {
        $common_id = trim($common_id);
        $sql = "SELECT CO, levels AS att FROM indirect WHERE common_id = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                if (!isset($combined_data[$common_id])) {
                    $combined_data[$common_id] = array('direct' => array(), 'indirect' => array());
                }
                $combined_data[$common_id]['indirect'][$row['CO']] = $row['att'];
            }
            if (!in_array($common_id, $indirect_section_ids, true)) {
                $indirect_section_ids[] = $common_id;
            }
        }
    }
    
    // Create sheet header
    $currentRow = $headerRow;
    $worksheet->setCellValue('A' . $currentRow, 'Semester');
    $worksheet->setCellValue('B' . $currentRow, 'Subject');
    $worksheet->setCellValue('C' . $currentRow, 'CO');
    $worksheet->setCellValue('D' . $currentRow, 'Attainment');
    for ($i = 1; $i <= 12; $i++) {
        $colLetter = Coordinate::stringFromColumnIndex(4 + $i);
        $worksheet->setCellValue($colLetter . $currentRow, 'PO' . $i);
    }
    
    for ($i = 1; $i <= 3; $i++) {
        $colLetter = Coordinate::stringFromColumnIndex(16 + $i);
        $worksheet->setCellValue($colLetter . $currentRow, 'PSO' . $i);
    }
    
    // Fill data by sections
    writeTotalAttainmentSection(
        $worksheet,
        'Direct - Theory',
        $direct_sections['Theory'],
        $combined_data,
        $conn,
        $connsubj,
        $currentRow,
        $lastColumn,
        'FCE4D6',
        'CO',
        'direct'
    );
    writeTotalAttainmentSection(
        $worksheet,
        'Direct - Practicals',
        $direct_sections['Practicals'],
        $combined_data,
        $conn,
        $connsubj,
        $currentRow,
        $lastColumn,
        'FCE4D6',
        'LO',
        'direct'
    );
    writeTotalAttainmentSection(
        $worksheet,
        'Direct - SAT',
        $direct_sections['SAT'],
        $combined_data,
        $conn,
        $connsubj,
        $currentRow,
        $lastColumn,
        'FCE4D6',
        'SO',
        'direct'
    );
    writeTotalAttainmentSection(
        $worksheet,
        'Indirect',
        $indirect_section_ids,
        $combined_data,
        $conn,
        $connsubj,
        $currentRow,
        $lastColumn,
        'E6D7FF',
        'CO',
        'indirect'
    );
    
    // Add weighted Total Average row based on the Direct/Indirect Total Average rows
    $totalRow = $currentRow + 1;

    $worksheet->setCellValue("A{$totalRow}", "Total Average");
    $worksheet->mergeCells("A{$totalRow}:C{$totalRow}");

    // Attainment total average (column D)
    if ($directTotalRow || $indirectTotalRow) {
        $directAtt = $directTotalRow ? "'Direct Attainment'!D{$directTotalRow}*0.8" : "0";
        $indirectAtt = $indirectTotalRow ? "'Indirect Attainment'!D{$indirectTotalRow}*0.2" : "0";
        $worksheet->setCellValue("D{$totalRow}", "=" . $directAtt . "+" . $indirectAtt);
    } else {
        $worksheet->setCellValue("D{$totalRow}", "0");
    }
    
    // Calculate formulas for each PO column (E to P)
    for ($i = 1; $i <= 12; $i++) {
        $col = Coordinate::stringFromColumnIndex(4 + $i);
        $directCol = chr(68 + $i); // E to P on Direct/Indirect sheets
        $indirectCol = chr(68 + $i); // E to P on Direct/Indirect sheets

        $directFormula = $directTotalRow ? "'Direct Attainment'!{$directCol}{$directTotalRow}*0.8" : "0";
        $indirectFormula = $indirectTotalRow ? "'Indirect Attainment'!{$indirectCol}{$indirectTotalRow}*0.2" : "0";

        $worksheet->setCellValue($col . $totalRow, "=" . $directFormula . "+" . $indirectFormula);
    }

    // Calculate formulas for each PSO column (Q to S)
    for ($i = 1; $i <= 3; $i++) {
        $col = Coordinate::stringFromColumnIndex(16 + $i);
        $directCol = chr(80 + $i); // Q to S on Direct/Indirect sheets
        $indirectCol = chr(80 + $i); // Q to S on Direct/Indirect sheets

        $directFormula = $directTotalRow ? "'Direct Attainment'!{$directCol}{$directTotalRow}*0.8" : "0";
        $indirectFormula = $indirectTotalRow ? "'Indirect Attainment'!{$indirectCol}{$indirectTotalRow}*0.2" : "0";

        $worksheet->setCellValue($col . $totalRow, "=" . $directFormula . "+" . $indirectFormula);
    }

    $currentRow = $totalRow;

    applySheetStyles($worksheet, $headerRow, $dataStartRow, $totalRow, $lastColumn);

    // Highlight Total Average row for Total Attainment sheet
    $worksheet->getStyle("A{$totalRow}:{$lastColumn}{$totalRow}")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => 'FFF2CC')
        )
    ));

    $currentRow = $totalRow + 3;
    $worksheet->setCellValue("S{$currentRow}", 'Name: ' . $reportName);
    $worksheet->setCellValue("S" . ($currentRow + 1), 'Email: ' . $reportEmail);
    $worksheet->getStyle("S{$currentRow}:S" . ($currentRow + 1))->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        )
    ));
    
    return $worksheet;
}

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$spreadsheet->removeSheetByIndex(0); // Remove default sheet

// Get selected data
$theory_ids = isset($_GET['theory_common_id']) ? $_GET['theory_common_id'] : array();
$practicals_ids = isset($_GET['practicals_common_id']) ? $_GET['practicals_common_id'] : array();
$sat_ids = isset($_GET['sat_common_id']) ? $_GET['sat_common_id'] : array();
$indirect_ids = isset($_GET['indirect_common_id']) ? $_GET['indirect_common_id'] : array();

// Combine all direct IDs
$all_direct_ids = array_merge($theory_ids, $practicals_ids, $sat_ids);

// Create sheets
$directSheetMeta = null;
$indirectSheetMeta = null;

if (count($theory_ids) > 0 || count($practicals_ids) > 0 || count($sat_ids) > 0) {
    $directSheetMeta = createAttainmentSheet($spreadsheet, 'Direct Attainment', $theory_ids, $practicals_ids, $sat_ids, $conn, $connsubj, 'direct');
}

if (count($indirect_ids) > 0) {
    $indirectSheetMeta = createAttainmentSheet($spreadsheet, 'Indirect Attainment', $indirect_ids, array(), array(), $conn, $connsubj, 'indirect');
}

if ((count($theory_ids) > 0 || count($practicals_ids) > 0 || count($sat_ids) > 0) || count($indirect_ids) > 0) {
    $directTotalRow = $directSheetMeta ? $directSheetMeta['totalRow'] : null;
    $indirectTotalRow = $indirectSheetMeta ? $indirectSheetMeta['totalRow'] : null;
    $totalSheet = createTotalAttainmentSheet($spreadsheet, $all_direct_ids, $indirect_ids, $conn, $connsubj, $directTotalRow, $indirectTotalRow);

    if ($totalSheet) {
        $totalIndex = $spreadsheet->getIndex($totalSheet);
        $spreadsheet->removeSheetByIndex($totalIndex);
        $spreadsheet->addSheet($totalSheet, 0);
    }
}

// Set first sheet as active
if ($spreadsheet->getSheetCount() > 0) {
    $spreadsheet->setActiveSheetIndex(0);
}

// Generate filename
$filename = 'Total_Attainment' . date('d-m-Y') . '.xlsx';

// Output file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

$conn->close();
$connsubj->close();
exit;
?>
