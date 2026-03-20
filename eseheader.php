<?php
// Your PHP code here
?>

<!-- HTML code -->
<html><meta name="viewport" content="width=device-width, initial-scale=1" />
<head>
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
            font-size:20px;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #cccccc;

        }
        .header ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        .header li {
            margin-right: 20px;
            padding-right: 20px;
            border-right: 2px solid #000000;
            padding-right: 10px;
            font-weight: bold;
            text-align: center; /* Add a vertical line separator */
        }
        
        .header li:last-child {
            border-right: none; /* Remove the vertical line separator for the last item */
        }
        .logo {
    width: 300;
    height: 100px;
    
}
.somaiyatrust {

    width: 195;
    height: 50px;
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

@media only screen and (max-width: 1200px) {
    .header-context-value {
        max-width: 130px;
    }
}

@media only screen and (max-width: 900px) {
    .header {
        flex-direction: column;
        gap: 10px;
    }

    .header-context-value {
        max-width: 120px;
    }
}
    </style>
</head>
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
</nav><?php } else{ ?>

<nav class="header animate-slide-up">
    <div class="logos animate-float-in">
        <img src="kjsieit-logo.svg" alt="Logo" class="logo" onclick="location.href='user_dashboard.php'" style="cursor:pointer;">
    </div>
    <?php if(isset($dashboard)){?> <h1 id="header"><?php echo $dashboard?></h1><?php }?>
   <?php if(!isset($dashboard) &&!isset($practicals) && !isset($sat) ){?> <ul>
        <li><a href="user_dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'user_dashboard.php') echo 'class="active"'; ?>>DASHBOARD</a></li>
        <li><a href="atmainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'atmainnew.php') echo 'class="active"'; ?>>TERM TEST 1</a></li>
        <li><a href="at1mainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'at1mainnew.php') echo 'class="active"'; ?>>TERM TEST 2</a></li>
        
        <li><a href="ia.php" <?php if(basename($_SERVER['PHP_SELF']) == 'ia.php') echo 'class="active"'; ?>>IA</a></li>
        <li><a href="assgn.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn.php') echo 'class="active"'; ?>>ASSIGNMENT 1</a></li>
        <li><a href="assgn1.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn1.php') echo 'class="active"'; ?>>ASSIGNMENT 2</a></li>
        <li><a href="eseq.php" <?php if(basename($_SERVER['PHP_SELF']) == 'eseq.php') echo 'class="active"'; ?>>END SEM</a></li>
        
        
        <li><a href="coursemain.php" <?php if(basename($_SERVER['PHP_SELF']) == 'coursemain.php') echo 'class="active"'; ?>>COURSE EXIT</a></li>
        
        <li><a href="logout.php" <?php if(basename($_SERVER['PHP_SELF']) == 'logout.php') echo 'class="active"'; ?>>LOGOUT</a></li>
    </ul><?php }?>
    <div class="logos animate-float-in">
    <img class="somaiyatrust" src="somaiyatrust.svg" alt="Logo 2"> </div>
</nav>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$context_pages = array(
    'atmainnew.php',
    'at1mainnew.php',
    'ia.php',
    'assgn.php',
    'assgn1.php',
    'eseq.php',
    'coursemain.php'
);

if (!isset($practicals) && !isset($sat) && in_array($current_page, $context_pages, true)) {
    $theory_department = $_COOKIE['department_name'] ?? 'N/A';
    $theory_year = $_COOKIE['year'] ?? 'N/A';
    $theory_semester = $_COOKIE['semester_id'] ?? 'N/A';
    $theory_subject = $_COOKIE['subject_name'] ?? 'N/A';
?>
<div class="header-context" aria-label="Current Selection Context">
    <span class="header-context-item"><span class="header-context-label">Dept</span><span class="header-context-value"><?php echo htmlspecialchars($theory_department); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Year</span><span class="header-context-value"><?php echo htmlspecialchars($theory_year); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Sem</span><span class="header-context-value"><?php echo htmlspecialchars($theory_semester); ?></span></span>
    <span class="header-context-item"><span class="header-context-label">Subject</span><span class="header-context-value"><?php echo htmlspecialchars($theory_subject); ?></span></span>
</div>
<?php } ?>
</body>
</html> 

<?php } ?>