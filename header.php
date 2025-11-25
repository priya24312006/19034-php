<?php
$current = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html>
<head>
    <title>SIWS College - Simple PHP Demo</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="nav-container">
        <h2 class="logo">SIWS College</h2>

        <nav>
            <a href="index.php" class="<?php echo ($current=='home')?'active':''; ?>">Home</a>
            <a href="index.php?page=about" class="<?php echo ($current=='about')?'active':''; ?>">About</a>
            <a href="index.php?page=academics" class="<?php echo ($current=='academics')?'active':''; ?>">Academics</a>
            <a href="index.php?page=admissions" class="<?php echo ($current=='admissions')?'active':''; ?>">Admissions</a>
            <a href="index.php?page=departments" class="<?php echo ($current=='departments')?'active':''; ?>">Departments</a>
            <a href="index.php?page=contact" class="<?php echo ($current=='contact')?'active':''; ?>">Contact</a>
        </nav>
    </div>
</header>

<hr>
