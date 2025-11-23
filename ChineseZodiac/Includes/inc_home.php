<!-- inc_home.php -->
<main class="main-content">
<?php 
include("Includes/inc_home_links_bar.php");
if (isset($_GET['section'])) {
    switch ($_GET['section']) {
        case 'zodiac':
            include('Includes/inc_chinese_zodiac.php');
            break;
        case 'php':

        default:
            include('Includes/inc_php_info.php');
            break;
    }
}
else //If no section has been selected, then display the default page
    include('Includes/inc_php_info.php');
?>
</main>