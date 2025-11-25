<?php
// Detect which page the user wants
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Include header
include 'header.php';

// Load selected page
switch ($page) {

    case "about":
        include 'about.php';
        break;

    case "academics":
        include 'academics.php';
        break;

    case "admissions":
        include 'admissions.php';
        break;

    case "departments":
        include 'departments.php';
        break;

    case "contact":
        include 'contact.php';
        break;

    default:
        // Default home page content
        echo "
        <div class='container'>
            <h1>Welcome to SIWS College (Simple PHP Demo)</h1>
            <p>This is a simple PHP website showing working navigation without images.</p>
            <p>Use the menu above to explore the site.</p>
        </div>
        ";
        break;
}

// Include footer
include 'footer.php';
?>
