<?php
// Your PHP code here
?>

<!-- HTML code -->
<html><meta name="viewport" content="width=device-width, initial-scale=1" />
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap');

body {
            font-family: "Fira Sans Condensed", sans-serif; margin: 0%;
        }
        .logos {
    display: flex;
    padding: 10px;
    align-items: center;
    justify-content: space-between;
    background-color: #f8f4f4;
}
#header{
 
 text-align: center;
 color: #a50c22;
 font-size: 2.75rem;
 font-family: "Fira Sans Condensed";

}
        .header {
            background-color: #f8f4f4; /* White */
            padding: 10px;
            
            /*margin-top: 30px; /* Add this line */
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: clamp(14px, 1.2vw, 20px);
            gap: 10px;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #cccccc;

        }
        .header ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            align-items: center;
            gap: 6px;
            min-width: 0;
            overflow: hidden;
        }
        .header li {
            margin-right: 0;
            padding-right: 10px;
            border-right: 2px solid #000000;
            font-weight: bold;
            text-align: center; /* Add a vertical line separator */
            flex: 0 0 auto;
            min-width: 0;
        }
        
        .header li:last-child {
            border-right: none; /* Remove the vertical line separator for the last item */
        }
        .logo {
            width: clamp(140px, 18vw, 300px);
            height: auto;
            max-width: 100%;
            object-fit: contain;
    
}
.somaiyatrust {
            width: clamp(90px, 11vw, 195px);
            height: 3rem;
            max-width: 100%;
            object-fit: contain;
}
        .header a:hover {
    color: #b6212e;
}
        .header a {
            text-align: center;
            font-weight: bold;
            color: #333333; /* Dark Gray */
            text-decoration: none;
            position: relative; /* Add this */
            font-size: clamp(0.65rem, 0.95vw, 1rem);
        }
        .header a::before {
            text-align: center;
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            background-color: #333333; /* Dark Gray */
            bottom: 0;
            left: 50%; /* Start from the center */
            transform: translateX(-50%); /* Adjust the position */
            transition: width 0.2s ease-in-out; /* Add animation */
            visibility: hidden; /* Hide by default */
        }
        .header a:hover::before {
            color: #a50c22;
            width: 100%;
            visibility: visible; /* Show on hover */
        }
        .animate-float-in {
  animation: none;
}

.active {
    color: #b6212e !important;
    border-bottom: 2.5px solid #b6212e;
    pointer-events: none;
}

.header-context {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin: 10px 12px 6px 12px;
}

.header-context-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background-color: #fff;
    border: 1px solid #e5d4d7;
    border-radius: 999px;
    padding: 6px 10px;
    font-size: 0.82rem;
    line-height: 1.2;
    color: #2f2f2f;
    white-space: nowrap;
}

.header-context-label {
    font-weight: 700;
    color: #a50c22;
}

.header-context-value {
    max-width: 145px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.theory-edit-card {
    margin: 6px 12px 10px 12px;
    border: 1px solid #e8d8db;
    background: #ffffff;
    border-radius: 12px;
    padding: 10px 12px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.theory-edit-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 999px;
    padding: 5px 10px;
    border: 1px solid transparent;
    font-weight: 700;
    font-size: 0.88rem;
}

.theory-edit-pill.completed {
    color: #146c43;
    border-color: #b7e4c7;
    background: #eaf7ef;
}

.theory-edit-pill.pending {
    color: #b02a37;
    border-color: #f1b5bd;
    background: #fff1f3;
}

.theory-edit-message {
    font-size: 0.88rem;
    color: #3b3b3b;
}

.theory-edit-preview {
    width: 100%;
    text-align: center;
    font-size: 0.84rem;
    color: #4a4a4a;
}

.theory-edit-skip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #cfb1b6;
    background: #fff;
    color: #a50c22;
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 700;
}

.theory-edit-skip:hover {
    background: #a50c22;
    color: #fff;
    border-color: #a50c22;
}

.hamburger {
  display: none;
  font-size: 28px;
  cursor: pointer;
  color: #333;
  padding: 5px;
}

@media only screen and (max-width: 1050px) {
  .header {
    flex-wrap: wrap;
    align-items: center;
  }
  .header .logos:first-child {
    order: 1;
    margin-right: auto;
  }
  .header .logos:last-child {
    order: 2;
    margin-left: 0;
  }
  .hamburger {
    display: block;
    order: 3;
    margin-left: 15px;
  }
  .header #header {
    order: 4;
    width: 100%;
    text-align: center;
    margin-top: 10px;
  }
  .header ul {
    order: 5;
    width: 100%;
    display: none;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
    padding-bottom: 10px;
  }
  .header ul.show {
    display: flex;
  }
  .header li {
    border-right: none;
    padding-right: 0;
    width: 100%;
    flex: 1 1 100%;
  }
  .header a {
    display: block;
    padding: 10px;
    background: rgba(0,0,0,0.05);
    border-radius: 5px;
    font-size: 14px;
  }
}

@media only screen and (max-width: 1200px) {
    .header-context-value {
        max-width: 130px;
    }

    .header {
        font-size: clamp(13px, 1vw, 18px);
    }
}

@media only screen and (max-width: 900px) {

    .header-context-value {
        max-width: 120px;
    }

    .logo {
        width: clamp(120px, 16vw, 220px);
        height: auto;
    }

    .somaiyatrust {
        width: auto;
        height: 45px;
    }
}

@media only screen and (max-width: 600px) {
    .header {
        padding: 8px 6px;
        font-size: clamp(12px, 0.95vw, 16px);
    }

    .logo {
        width: clamp(110px, 14vw, 170px);
        height: auto;
    }

    .somaiyatrust {
        width: auto;
        height: 35px;
    }
}
    </style>
</head>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$hide_main_menu_pages = array(
    'theoryclosurelpsavedata.php',
    'potablesavedata.php',
    'theorysavedata.php',
    'indirectsavedata.php',
    'indirectpotablesavedata.php'
);
$show_main_menu = !in_array($current_page, $hide_main_menu_pages, true);
?>
<body><?php if(isset($practicals)|| isset($sat)){?>
<nav class="header animate-slide-up">
    <div class="logos animate-float-in">
        <img src="../kjsieit-logo.svg" alt="Logo" class="logo" onclick="location.href='../user_dashboard.php'" style="cursor:pointer;">
    </div><h1 id="header">
    <?php
    echo isset($practicals) ? $practicals : (isset($sat) ? $sat : '');
    ?>
</h1>
  <div class="logos animate-float-in">
    <img class="somaiyatrust" src="../somaiyatrust.svg" alt="Logo 2"> </div>
</nav>
<?php
if (isset($practicals)) {
    $practical_context_pages = array(
        'practicalsmain.php',
        'practicalswmain.php',
        'practicalsassgn.php',
        'potable.php'
    );

    $practical_editing_enabled = isset($_COOKIE['editing_mode']) && $_COOKIE['editing_mode'] === '1';
    $practical_current_page = basename($_SERVER['PHP_SELF']);

    if ($practical_editing_enabled && in_array($practical_current_page, $practical_context_pages, true)) {
        $practical_department = $_COOKIE['department_name'] ?? 'N/A';
        $practical_year = $_COOKIE['year'] ?? 'N/A';
        $practical_semester = $_COOKIE['semester_id'] ?? 'N/A';
        $practical_subject = $_COOKIE['subject_name'] ?? 'N/A';
        $practical_username = $_COOKIE['username'] ?? '';
        $practical_common_id = $_COOKIE['common_id'] ?? '';

        $tw_completed = false;
        $exit_completed = false;
        $orals_completed = false;
        $assgn_completed = false;
        $po_completed = false;
        $practical_preview = '';

        if ($practical_username !== '' && $practical_common_id !== '') {
            $practical_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$practical_conn->connect_error) {
                $practical_sql = 'SELECT lo1, lo2, lo3, lo4, lo5, lo6, E_LO1, E_LO2, E_LO3, E_LO4, E_LO5, E_LO6, O_LO, Assgn_LO FROM practicals WHERE username = ? AND common_id = ? LIMIT 1';
                $practical_stmt = $practical_conn->prepare($practical_sql);
                if ($practical_stmt) {
                    $practical_stmt->bind_param('ss', $practical_username, $practical_common_id);
                    $practical_stmt->execute();
                    $practical_result = $practical_stmt->get_result();
                    $practical_row = $practical_result ? $practical_result->fetch_assoc() : null;

                    if ($practical_row) {
                        $tw_preview_parts = array();
                        $exit_preview_parts = array();
                        for ($i = 1; $i <= 6; $i++) {
                            $tw_key = 'lo' . $i;
                            $exit_key = 'E_LO' . $i;
                            if ($practical_row[$tw_key] !== null && $practical_row[$tw_key] !== '') {
                                $tw_preview_parts[] = 'LO' . $i . ': ' . $practical_row[$tw_key];
                            }
                            if ($practical_row[$exit_key] !== null && $practical_row[$exit_key] !== '') {
                                $exit_preview_parts[] = 'LO' . $i . ': ' . $practical_row[$exit_key];
                            }
                        }

                        $tw_completed =
                            $practical_row['lo1'] !== null && $practical_row['lo1'] !== '' &&
                            $practical_row['lo2'] !== null && $practical_row['lo2'] !== '' &&
                            $practical_row['lo3'] !== null && $practical_row['lo3'] !== '' &&
                            $practical_row['lo4'] !== null && $practical_row['lo4'] !== '' &&
                            $practical_row['lo5'] !== null && $practical_row['lo5'] !== '' &&
                            $practical_row['lo6'] !== null && $practical_row['lo6'] !== '';

                        $exit_completed =
                            $practical_row['E_LO1'] !== null && $practical_row['E_LO1'] !== '' &&
                            $practical_row['E_LO2'] !== null && $practical_row['E_LO2'] !== '' &&
                            $practical_row['E_LO3'] !== null && $practical_row['E_LO3'] !== '' &&
                            $practical_row['E_LO4'] !== null && $practical_row['E_LO4'] !== '' &&
                            $practical_row['E_LO5'] !== null && $practical_row['E_LO5'] !== '' &&
                            $practical_row['E_LO6'] !== null && $practical_row['E_LO6'] !== '';

                        $orals_completed = $practical_row['O_LO'] !== null;
                        $assgn_completed = $practical_row['Assgn_LO'] !== null;

                        if ($practical_current_page === 'practicalsmain.php') {
                            $tw_preview = !empty($tw_preview_parts) ? ('TW ' . implode(' | ', $tw_preview_parts)) : '';
                            $exit_preview = !empty($exit_preview_parts) ? ('Exit ' . implode(' | ', $exit_preview_parts)) : '';
                            if ($tw_preview !== '' && $exit_preview !== '') {
                                $practical_preview = $tw_preview . "\n" . $exit_preview;
                            } elseif ($tw_preview !== '') {
                                $practical_preview = $tw_preview;
                            } elseif ($exit_preview !== '') {
                                $practical_preview = $exit_preview;
                            }
                        } elseif ($practical_current_page === 'practicalswmain.php' && $orals_completed) {
                            $practical_preview = 'Orals: ' . $practical_row['O_LO'];
                        } elseif ($practical_current_page === 'practicalsassgn.php' && $assgn_completed) {
                            $practical_preview = 'Assignment: ' . $practical_row['Assgn_LO'];
                        }
                    }
                    $practical_stmt->close();
                }
                $practical_conn->close();
            }

            $po_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$po_conn->connect_error) {
                $po_sql = 'SELECT 1 FROM co_pso_data WHERE commonid = ? LIMIT 1';
                $po_stmt = $po_conn->prepare($po_sql);
                if ($po_stmt) {
                    $po_stmt->bind_param('s', $practical_common_id);
                    $po_stmt->execute();
                    $po_result = $po_stmt->get_result();
                    $po_completed = $po_result && $po_result->num_rows > 0;
                    $po_stmt->close();
                }

                if ($po_completed && $practical_current_page === 'potable.php') {
                    $po_preview_sql = 'SELECT co, sum FROM co_pso_data WHERE commonid = ? ORDER BY co';
                    $po_preview_stmt = $po_conn->prepare($po_preview_sql);
                    if ($po_preview_stmt) {
                        $po_preview_stmt->bind_param('s', $practical_common_id);
                        $po_preview_stmt->execute();
                        $po_preview_result = $po_preview_stmt->get_result();
                        $po_preview_parts = array();
                        while ($po_preview_result && ($po_preview_row = $po_preview_result->fetch_assoc())) {
                            $po_preview_parts[] = $po_preview_row['co'] . ': Sum=' . $po_preview_row['sum'];
                        }
                        if (!empty($po_preview_parts)) {
                            $practical_preview = implode(' | ', $po_preview_parts);
                        }
                        $po_preview_stmt->close();
                    }
                }

                $po_conn->close();
            }
        }

        $practical_completed = false;
        $practical_skip_target = '../user_dashboard.php';

        if ($practical_current_page === 'practicalsmain.php') {
            $practical_completed = $tw_completed && $exit_completed;

            if (isset($_GET['withorals'])) {
                $practical_skip_target = 'practicalswmain.php' . (isset($_GET['withassgn']) ? '?withassgn=true' : '');
            } elseif (isset($_GET['withassgn'])) {
                $practical_skip_target = 'practicalsassgn.php';
            } else {
                $practical_skip_target = 'potable.php?commonid=' . urlencode($practical_common_id);
            }
        } elseif ($practical_current_page === 'practicalswmain.php') {
            $practical_completed = $orals_completed;
            $practical_skip_target = isset($_GET['withassgn'])
                ? 'practicalsassgn.php'
                : 'potable.php?commonid=' . urlencode($practical_common_id);
        } elseif ($practical_current_page === 'practicalsassgn.php') {
            $practical_completed = $assgn_completed;
            $practical_skip_target = 'potable.php?commonid=' . urlencode($practical_common_id);
        } elseif ($practical_current_page === 'potable.php') {
            $practical_completed = $po_completed;
            $practical_skip_target = '../user_dashboard.php';
        }
?>
<div class="header-context" aria-label="Current Selection Context">
    <span class="header-context-item"><span class="header-context-label">Dept</span><span class="header-context-value"><?php echo htmlspecialchars($practical_department); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Year</span><span class="header-context-value"><?php echo htmlspecialchars($practical_year); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Sem</span><span class="header-context-value"><?php echo htmlspecialchars($practical_semester); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Subject</span><span class="header-context-value"><?php echo htmlspecialchars($practical_subject); ?></span></span>
</div>
<div class="theory-edit-card" aria-label="Practicals Edit Status">
    <span class="theory-edit-pill <?php echo $practical_completed ? 'completed' : 'pending'; ?>">
        <?php echo $practical_completed ? 'Completed' : 'Pending'; ?>
    </span>
    <span class="theory-edit-message">
        <?php echo $practical_completed ? 'Your previous input is already saved. You can update it anytime on this page.' : 'No previous input is available for this section yet. You can start entering details now.'; ?>
    </span>
    <?php if ($practical_completed) { ?>
    <a class="theory-edit-skip" href="<?php echo htmlspecialchars($practical_skip_target); ?>">Skip</a>
    <?php } ?>
    <?php if ($practical_completed && $practical_preview !== '') { ?>
    <span class="theory-edit-preview"><?php echo nl2br(htmlspecialchars($practical_preview)); ?></span>
    <?php } ?>
</div>
<?php
    }
}

if (isset($sat)) {
    $sat_context_pages = array(
        'satmain.php',
        'potable.php'
    );

    $sat_editing_enabled = isset($_COOKIE['editing_mode']) && $_COOKIE['editing_mode'] === '1';
    $sat_current_page = basename($_SERVER['PHP_SELF']);

    if ($sat_editing_enabled && in_array($sat_current_page, $sat_context_pages, true)) {
        $sat_department = $_COOKIE['department_name'] ?? 'N/A';
        $sat_year = $_COOKIE['year'] ?? 'N/A';
        $sat_semester = $_COOKIE['semester_id'] ?? 'N/A';
        $sat_subject = $_COOKIE['subject_name'] ?? 'N/A';
        $sat_username = $_COOKIE['username'] ?? '';
        $sat_common_id = $_COOKIE['common_id'] ?? '';

        $sat_completed = false;
        $sat_po_completed = false;
        $sat_preview = '';

        if ($sat_username !== '' && $sat_common_id !== '') {
            $sat_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$sat_conn->connect_error) {
                $sat_sql = 'SELECT lo1, lo2, lo3, lo4, lo5, lo6 FROM sat WHERE username = ? AND common_id = ? LIMIT 1';
                $sat_stmt = $sat_conn->prepare($sat_sql);
                if ($sat_stmt) {
                    $sat_stmt->bind_param('ss', $sat_username, $sat_common_id);
                    $sat_stmt->execute();
                    $sat_result = $sat_stmt->get_result();
                    $sat_row = $sat_result ? $sat_result->fetch_assoc() : null;
                    if ($sat_row) {
                        $sat_completed =
                            $sat_row['lo1'] !== null && $sat_row['lo1'] !== '' &&
                            $sat_row['lo2'] !== null && $sat_row['lo2'] !== '' &&
                            $sat_row['lo3'] !== null && $sat_row['lo3'] !== '' &&
                            $sat_row['lo4'] !== null && $sat_row['lo4'] !== '' &&
                            $sat_row['lo5'] !== null && $sat_row['lo5'] !== '' &&
                            $sat_row['lo6'] !== null && $sat_row['lo6'] !== '';

                        $sat_preview_parts = array();
                        for ($i = 1; $i <= 6; $i++) {
                            $key = 'lo' . $i;
                            if ($sat_row[$key] !== null && $sat_row[$key] !== '') {
                                $sat_preview_parts[] = 'SO' . $i . ': ' . $sat_row[$key];
                            }
                        }
                        if (!empty($sat_preview_parts) && $sat_current_page === 'satmain.php') {
                            $sat_preview = implode(' | ', $sat_preview_parts);
                        }
                    }
                    $sat_stmt->close();
                }

                $sat_po_sql = 'SELECT co, sum FROM co_pso_data WHERE commonid = ? ORDER BY co';
                $sat_po_stmt = $sat_conn->prepare($sat_po_sql);
                if ($sat_po_stmt) {
                    $sat_po_stmt->bind_param('s', $sat_common_id);
                    $sat_po_stmt->execute();
                    $sat_po_result = $sat_po_stmt->get_result();
                    $sat_po_parts = array();
                    while ($sat_po_result && ($sat_po_row = $sat_po_result->fetch_assoc())) {
                        $sat_po_parts[] = $sat_po_row['co'] . ': Sum=' . $sat_po_row['sum'];
                    }
                    $sat_po_completed = !empty($sat_po_parts);
                    if ($sat_current_page === 'potable.php' && $sat_po_completed) {
                        $sat_preview = implode(' | ', $sat_po_parts);
                    }
                    $sat_po_stmt->close();
                }

                $sat_conn->close();
            }
        }

        $sat_section_completed = $sat_current_page === 'satmain.php' ? $sat_completed : $sat_po_completed;
        $sat_skip_target = $sat_current_page === 'satmain.php'
            ? 'potable.php?commonid=' . urlencode($sat_common_id)
            : '../user_dashboard.php';
?>
<div class="header-context" aria-label="Current Selection Context">
    <span class="header-context-item"><span class="header-context-label">Dept</span><span class="header-context-value"><?php echo htmlspecialchars($sat_department); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Year</span><span class="header-context-value"><?php echo htmlspecialchars($sat_year); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Sem</span><span class="header-context-value"><?php echo htmlspecialchars($sat_semester); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Subject</span><span class="header-context-value"><?php echo htmlspecialchars($sat_subject); ?></span></span>
</div>
<div class="theory-edit-card" aria-label="SAT Edit Status">
    <span class="theory-edit-pill <?php echo $sat_section_completed ? 'completed' : 'pending'; ?>">
        <?php echo $sat_section_completed ? 'Completed' : 'Pending'; ?>
    </span>
    <span class="theory-edit-message">
        <?php echo $sat_section_completed ? 'Your previous input is already saved. You can update it anytime on this page.' : 'No previous input is available for this section yet. You can start entering details now.'; ?>
    </span>
    <?php if ($sat_section_completed) { ?>
    <a class="theory-edit-skip" href="<?php echo htmlspecialchars($sat_skip_target); ?>">Skip</a>
    <?php } ?>
    <?php if ($sat_section_completed && $sat_preview !== '') { ?>
    <span class="theory-edit-preview"><?php echo nl2br(htmlspecialchars($sat_preview)); ?></span>
    <?php } ?>
</div>
<?php
    }
}
?>
<?php } else{ ?>

<nav class="header animate-slide-up">
    <div class="logos animate-float-in">
        <img src="kjsieit-logo.svg" alt="Logo" class="logo" onclick="location.href='user_dashboard.php'" style="cursor:pointer;">
    </div>
    <?php if(isset($dashboard)){?> <h1 id="header"><?php echo $dashboard?></h1><?php }?>
    <?php if(!isset($dashboard) &&!isset($practicals) && !isset($sat) && $show_main_menu){?> 
    <div class="hamburger animate-float-in" onclick="document.getElementById('nav-menu').classList.toggle('show')">
      <i class="fas fa-bars"></i>
    </div>
    <ul id="nav-menu">
        <li><a href="user_dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'user_dashboard.php') echo 'class="active"'; ?>>DASHBOARD</a></li>
        <li><a href="atmainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'atmainnew.php') echo 'class="active"'; ?>>TERM TEST 1</a></li>
        <li><a href="at1mainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'at1mainnew.php') echo 'class="active"'; ?>>TERM TEST 2</a></li>
        
        <li><a href="ia.php" <?php if(basename($_SERVER['PHP_SELF']) == 'ia.php') echo 'class="active"'; ?>>IA</a></li>
        <li><a href="assgn.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn.php') echo 'class="active"'; ?>>ASSIGNMENT 1</a></li>
        <li><a href="assgn1.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn1.php') echo 'class="active"'; ?>>ASSIGNMENT 2</a></li>
        <li><a href="eseq.php" <?php if(basename($_SERVER['PHP_SELF']) == 'eseq.php') echo 'class="active"'; ?>>END SEM</a></li>
        
        <li><a href="coursemain.php" <?php if(basename($_SERVER['PHP_SELF']) == 'coursemain.php') echo 'class="active"'; ?>>COURSE EXIT</a></li>
         <li><a href="theoryclosurelp.php?commonid=<?php echo urlencode($_COOKIE['common_id'] ?? ''); ?>" <?php if(basename($_SERVER['PHP_SELF']) == 'theoryclosurelp.php') echo 'class="active"'; ?>>CLOSURE TABLE</a></li>
        <li><a href="potable.php?commonid=<?php echo urlencode($_COOKIE['common_id'] ?? ''); ?>" <?php if(basename($_SERVER['PHP_SELF']) == 'potable.php') echo 'class="active"'; ?>>PO TABLE</a></li>
        <li><a href="logout.php" <?php if(basename($_SERVER['PHP_SELF']) == 'logout.php') echo 'class="active"'; ?>>LOGOUT</a></li>
    </ul><?php }?>
    <div class="logos animate-float-in">
    <img class="somaiyatrust" src="somaiyatrust.svg" alt="Logo 2"> </div>
</nav>
<?php
$indirect_context_pages = array(
    'indirect.php',
    'potableindirect.php'
);

if (isset($dashboard) && $dashboard === 'Indirect') {
    $indirect_editing_enabled = isset($_COOKIE['editing_mode']) && $_COOKIE['editing_mode'] === '1';
    $indirect_current_page = basename($_SERVER['PHP_SELF']);

    if ($indirect_editing_enabled && in_array($indirect_current_page, $indirect_context_pages, true)) {
        $indirect_department = $_COOKIE['department_name'] ?? 'N/A';
        $indirect_year = $_COOKIE['year'] ?? 'N/A';
        $indirect_semester = $_COOKIE['semester_id'] ?? 'N/A';
        $indirect_subject = $_COOKIE['subject_name'] ?? 'N/A';
        $indirect_common_id = $_COOKIE['common_id'] ?? '';

        $indirect_completed = false;
        $indirect_po_completed = false;
        $indirect_preview = '';

        if ($indirect_common_id !== '') {
            $indirect_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$indirect_conn->connect_error) {
                $indirect_sql = 'SELECT CO, levels FROM indirect WHERE common_id = ? ORDER BY CO';
                $indirect_stmt = $indirect_conn->prepare($indirect_sql);
                if ($indirect_stmt) {
                    $indirect_stmt->bind_param('s', $indirect_common_id);
                    $indirect_stmt->execute();
                    $indirect_result = $indirect_stmt->get_result();
                    $indirect_parts = array();
                    while ($indirect_result && ($indirect_row = $indirect_result->fetch_assoc())) {
                        if ($indirect_row['levels'] !== null && $indirect_row['levels'] !== '') {
                            $indirect_parts[] = $indirect_row['CO'] . ': ' . $indirect_row['levels'];
                        }
                    }
                    $indirect_completed = !empty($indirect_parts);
                    if ($indirect_current_page === 'indirect.php' && $indirect_completed) {
                        $indirect_preview = implode(' | ', $indirect_parts);
                    }
                    $indirect_stmt->close();
                }

                $indirect_po_sql = 'SELECT co, sum FROM co_pso_data WHERE commonid = ? ORDER BY co';
                $indirect_po_stmt = $indirect_conn->prepare($indirect_po_sql);
                if ($indirect_po_stmt) {
                    $indirect_po_stmt->bind_param('s', $indirect_common_id);
                    $indirect_po_stmt->execute();
                    $indirect_po_result = $indirect_po_stmt->get_result();
                    $indirect_po_parts = array();
                    while ($indirect_po_result && ($indirect_po_row = $indirect_po_result->fetch_assoc())) {
                        $indirect_po_parts[] = $indirect_po_row['co'] . ': Sum=' . $indirect_po_row['sum'];
                    }
                    $indirect_po_completed = !empty($indirect_po_parts);
                    if ($indirect_current_page === 'potableindirect.php' && $indirect_po_completed) {
                        $indirect_preview = implode(' | ', $indirect_po_parts);
                    }
                    $indirect_po_stmt->close();
                }

                $indirect_conn->close();
            }
        }

        $indirect_section_completed = $indirect_current_page === 'indirect.php' ? $indirect_completed : $indirect_po_completed;
        $indirect_skip_target = $indirect_current_page === 'indirect.php'
            ? 'potableindirect.php?commonid=' . urlencode($indirect_common_id)
            : 'user_dashboard.php';
?>
<div class="header-context" aria-label="Current Selection Context">
    <span class="header-context-item"><span class="header-context-label">Dept</span><span class="header-context-value"><?php echo htmlspecialchars($indirect_department); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Year</span><span class="header-context-value"><?php echo htmlspecialchars($indirect_year); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Sem</span><span class="header-context-value"><?php echo htmlspecialchars($indirect_semester); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Subject</span><span class="header-context-value"><?php echo htmlspecialchars($indirect_subject); ?></span></span>
</div>
<div class="theory-edit-card" aria-label="Indirect Edit Status">
    <span class="theory-edit-pill <?php echo $indirect_section_completed ? 'completed' : 'pending'; ?>">
        <?php echo $indirect_section_completed ? 'Completed' : 'Pending'; ?>
    </span>
    <span class="theory-edit-message">
        <?php echo $indirect_section_completed ? 'Your previous input is already saved. You can update it anytime on this page.' : 'No previous input is available for this section yet. You can start entering details now.'; ?>
    </span>
    <?php if ($indirect_section_completed) { ?>
    <a class="theory-edit-skip" href="<?php echo htmlspecialchars($indirect_skip_target); ?>">Skip</a>
    <?php } ?>
    <?php if ($indirect_section_completed && $indirect_preview !== '') { ?>
    <span class="theory-edit-preview"><?php echo nl2br(htmlspecialchars($indirect_preview)); ?></span>
    <?php } ?>
</div>
<?php
    }
}

$context_pages = array(
    'atmainnew.php',
    'at1mainnew.php',
    'ia.php',
    'assgn.php',
    'assgn1.php',
    'eseq.php',
    'coursemain.php',
    'theoryclosurelp.php',
    'potable.php'
);

if (!isset($practicals) && !isset($sat) && in_array($current_page, $context_pages, true)) {
    $theory_department = $_COOKIE['department_name'] ?? 'N/A';
    $theory_year = $_COOKIE['year'] ?? 'N/A';
    $theory_semester = $_COOKIE['semester_id'] ?? 'N/A';
    $theory_subject = $_COOKIE['subject_name'] ?? 'N/A';

    $from_edit = isset($_GET['from_edit']) && $_GET['from_edit'] === '1';

    $theory_field_map = array(
        'atmainnew.php' => 'TT1',
        'at1mainnew.php' => 'TT2',
        'ia.php' => 'IA',
        'assgn.php' => 'A1',
        'assgn1.php' => 'A2',
        'eseq.php' => 'ESE',
        'coursemain.php' => 'CE'
    );

    $theory_preview_column_map = array(
        'atmainnew.php' => 'TT1_Level',
        'at1mainnew.php' => 'TT2_Level',
        'ia.php' => 'IA',
        'assgn.php' => 'Assignment',
        'assgn1.php' => 'Assignment',
        'eseq.php' => 'ESE',
        'coursemain.php' => 'CE'
    );

    $saved_table_map = array(
        'theoryclosurelp.php' => 'attainment_data',
        'potable.php' => 'co_pso_data'
    );

    $theory_completed = false;
    $theory_status_text = 'Pending';
    $theory_message = 'No previous input is available for this section yet. You can start entering details now.';
    $theory_saved_preview = '';
    $theory_skip_target = 'user_dashboard.php';
    $show_theory_status_card = false;
    $editing_mode_enabled = $from_edit || (isset($_COOKIE['editing_mode']) && $_COOKIE['editing_mode'] === '1');

    $theory_skip_map = array(
        'atmainnew.php' => 'at1mainnew.php',
        'at1mainnew.php' => 'ia.php',
        'ia.php' => 'assgn.php',
        'assgn.php' => 'assgn1.php',
        'assgn1.php' => 'eseq.php',
        'eseq.php' => 'coursemain.php',
        'coursemain.php' => 'theoryclosurelp.php?commonid=' . urlencode($_COOKIE['common_id'] ?? ''),
        'theoryclosurelp.php' => 'potable.php?commonid=' . urlencode($_COOKIE['common_id'] ?? ''),
        'potable.php' => 'user_dashboard.php'
    );
    if (isset($theory_skip_map[$current_page])) {
        $theory_skip_target = $theory_skip_map[$current_page];
    }

    if ($editing_mode_enabled && isset($theory_field_map[$current_page])) {
        $edit_username = $_COOKIE['username'] ?? '';
        $edit_common_id = $_COOKIE['common_id'] ?? '';

        if ($edit_username !== '' && $edit_common_id !== '') {
            $status_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');
            if (!$status_conn->connect_error) {
                $status_column = $theory_field_map[$current_page];
                $status_sql = "SELECT {$status_column} FROM entries WHERE username = ? AND common_id = ? LIMIT 1";
                $status_stmt = $status_conn->prepare($status_sql);
                if ($status_stmt) {
                    $status_stmt->bind_param('ss', $edit_username, $edit_common_id);
                    $status_stmt->execute();
                    $status_result = $status_stmt->get_result();
                    $status_row = $status_result ? $status_result->fetch_assoc() : null;
                    if ($status_row && isset($status_row[$status_column])) {
                        $value = $status_row[$status_column];
                        $theory_completed = !empty($value) && $value !== '0';
                    }
                    $status_stmt->close();
                }
                $status_conn->close();
            }

            $preview_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$preview_conn->connect_error) {
                $preview_column = $theory_preview_column_map[$current_page] ?? '';
                if ($preview_column !== '') {
                    $preview_sql = "SELECT CO, {$preview_column} AS level_value FROM co_levels WHERE common_id = ? ORDER BY CO";
                    $preview_stmt = $preview_conn->prepare($preview_sql);
                    if ($preview_stmt) {
                        $preview_stmt->bind_param('s', $edit_common_id);
                        $preview_stmt->execute();
                        $preview_result = $preview_stmt->get_result();
                        $preview_parts = array();
                        while ($preview_result && ($preview_row = $preview_result->fetch_assoc())) {
                            if ($preview_row['level_value'] !== null && $preview_row['level_value'] !== '') {
                                $preview_parts[] = $preview_row['CO'] . ': ' . $preview_row['level_value'];
                            }
                        }
                        if (!empty($preview_parts)) {
                            $theory_saved_preview = implode(' | ', $preview_parts);
                            // Fallback for flows where entries flag is not updated yet (e.g., ESE).
                            $theory_completed = true;
                        }
                        $preview_stmt->close();
                    }
                }
                $preview_conn->close();
            }
        }

        if ($theory_completed) {
            $theory_status_text = 'Completed';
            $theory_message = 'Your previous input is already saved. You can update it anytime on this page.';
        }
        $show_theory_status_card = true;
    } elseif ($editing_mode_enabled && isset($saved_table_map[$current_page])) {
        $edit_common_id = $_COOKIE['common_id'] ?? '';
        if ($edit_common_id !== '') {
            $save_status_conn = @new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
            if (!$save_status_conn->connect_error) {
                $table_name = $saved_table_map[$current_page];
                $save_sql = "SELECT 1 FROM {$table_name} WHERE commonid = ? LIMIT 1";
                $save_stmt = $save_status_conn->prepare($save_sql);
                if ($save_stmt) {
                    $save_stmt->bind_param('s', $edit_common_id);
                    $save_stmt->execute();
                    $save_result = $save_stmt->get_result();
                    $theory_completed = $save_result && $save_result->num_rows > 0;
                    $save_stmt->close();
                }

                if ($theory_completed && $current_page === 'theoryclosurelp.php') {
                    $preview_sql = "SELECT co, prevyr_attainment, current_attainment FROM attainment_data WHERE commonid = ? ORDER BY co";
                    $preview_stmt = $save_status_conn->prepare($preview_sql);
                    if ($preview_stmt) {
                        $preview_stmt->bind_param('s', $edit_common_id);
                        $preview_stmt->execute();
                        $preview_result = $preview_stmt->get_result();
                        $preview_parts = array();
                        while ($preview_result && ($preview_row = $preview_result->fetch_assoc())) {
                            $preview_parts[] = $preview_row['co'] . ': P=' . $preview_row['prevyr_attainment'] . ', C=' . $preview_row['current_attainment'];
                        }
                        if (!empty($preview_parts)) {
                            $theory_saved_preview = implode(' | ', $preview_parts);
                        }
                        $preview_stmt->close();
                    }
                }

                if ($theory_completed && $current_page === 'potable.php') {
                    $preview_sql = "SELECT co, sum FROM co_pso_data WHERE commonid = ? ORDER BY co";
                    $preview_stmt = $save_status_conn->prepare($preview_sql);
                    if ($preview_stmt) {
                        $preview_stmt->bind_param('s', $edit_common_id);
                        $preview_stmt->execute();
                        $preview_result = $preview_stmt->get_result();
                        $preview_parts = array();
                        while ($preview_result && ($preview_row = $preview_result->fetch_assoc())) {
                            $preview_parts[] = $preview_row['co'] . ': Sum=' . $preview_row['sum'];
                        }
                        if (!empty($preview_parts)) {
                            $theory_saved_preview = implode(' | ', $preview_parts);
                        }
                        $preview_stmt->close();
                    }
                }

                $save_status_conn->close();
            }
        }

        if ($theory_completed) {
            $theory_status_text = 'Completed';
            $theory_message = 'Your previous input is already saved. You can update it anytime on this page.';
        }
        $show_theory_status_card = $theory_completed;
    }
?>
<div class="header-context" aria-label="Current Selection Context">
    <span class="header-context-item"><span class="header-context-label">Dept</span><span class="header-context-value"><?php echo htmlspecialchars($theory_department); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Year</span><span class="header-context-value"><?php echo htmlspecialchars($theory_year); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Sem</span><span class="header-context-value"><?php echo htmlspecialchars($theory_semester); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Subject</span><span class="header-context-value"><?php echo htmlspecialchars($theory_subject); ?></span></span>
</div>
<?php if ($editing_mode_enabled && $show_theory_status_card) { ?>
<div class="theory-edit-card" aria-label="Theory Edit Status">
    <span class="theory-edit-pill <?php echo $theory_completed ? 'completed' : 'pending'; ?>">
        <?php echo htmlspecialchars($theory_status_text); ?>
    </span>
    <span class="theory-edit-message"><?php echo htmlspecialchars($theory_message); ?></span>
    <?php if ($theory_completed) { ?>
    <a class="theory-edit-skip" href="<?php echo htmlspecialchars($theory_skip_target); ?>">Skip</a>
    <?php } ?>
    <?php if ($theory_completed && $theory_saved_preview !== '') { ?>
    <span class="theory-edit-preview"><?php echo htmlspecialchars($theory_saved_preview); ?></span>
    <?php } ?>
</div>
<?php } ?>
<script>
(function () {
    var currentPage = '<?php echo htmlspecialchars($current_page, ENT_QUOTES); ?>';
    var username = '<?php echo htmlspecialchars($_COOKIE['username'] ?? '', ENT_QUOTES); ?>';
    var commonId = '<?php echo htmlspecialchars($_COOKIE['common_id'] ?? '', ENT_QUOTES); ?>';

    if (!username || !commonId || !currentPage) {
        return;
    }

    var storageKey = 'theoryDraft:' + username + ':' + commonId + ':' + currentPage;

    function restoreDraft() {
        var raw = localStorage.getItem(storageKey);
        if (!raw) {
            return;
        }

        var data;
        try {
            data = JSON.parse(raw);
        } catch (e) {
            return;
        }

        Object.keys(data).forEach(function (fieldName) {
            var fields = document.querySelectorAll('[name="' + CSS.escape(fieldName) + '"]');
            if (!fields.length) {
                return;
            }

            var first = fields[0];
            if (first.type === 'radio') {
                Array.prototype.forEach.call(fields, function (field) {
                    field.checked = field.value === data[fieldName];
                });
                return;
            }

            if (first.type === 'checkbox') {
                var storedValues = Array.isArray(data[fieldName]) ? data[fieldName] : [];
                Array.prototype.forEach.call(fields, function (field) {
                    field.checked = storedValues.indexOf(field.value) !== -1;
                });
                return;
            }

            first.value = data[fieldName];
        });
    }

    function collectDraft() {
        var payload = {};
        var fields = document.querySelectorAll('input[name], select[name], textarea[name]');

        Array.prototype.forEach.call(fields, function (field) {
            if (field.disabled || field.type === 'file' || field.type === 'password' || field.type === 'hidden') {
                return;
            }

            var name = field.name;
            if (!name) {
                return;
            }

            if (field.type === 'radio') {
                if (field.checked) {
                    payload[name] = field.value;
                }
                return;
            }

            if (field.type === 'checkbox') {
                if (!payload[name]) {
                    payload[name] = [];
                }
                if (field.checked) {
                    payload[name].push(field.value);
                }
                return;
            }

            payload[name] = field.value;
        });

        localStorage.setItem(storageKey, JSON.stringify(payload));
    }

    document.addEventListener('DOMContentLoaded', function () {
        restoreDraft();

        document.addEventListener('input', function (event) {
            if (event.target && event.target.matches('input[name], select[name], textarea[name]')) {
                collectDraft();
            }
        });

        document.addEventListener('change', function (event) {
            if (event.target && event.target.matches('input[name], select[name], textarea[name]')) {
                collectDraft();
            }
        });
    });
})();
</script>
<?php } ?>
</body>
</html> 

<?php } ?>