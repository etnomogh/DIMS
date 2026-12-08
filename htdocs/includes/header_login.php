<?php
#
# (c) C4G, Santosh Vempala, Ruban Monu and Amol Shintre
#
$path = "../";
set_include_path(get_include_path() . PATH_SEPARATOR . $path);

# Include required libraries
require_once("includes/db_lib.php");
require_once("includes/page_elems.php");
require_once("includes/script_elems.php");
include_once("../lang/lang_util.php");

LangUtil::setPageId("header");

$script_elems = new ScriptElems();
$page_elems = new PageElems();
?>
<!DOCTYPE html>
<html lang="<?php echo (isset($_SESSION['locale']) && $_SESSION['locale'] == 'fr') ? 'fr' : 'en'; ?>">
    <head>
        <link rel="icon" type="image/x-icon" href="logo.png">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Basic Laboratory Information Management System v<?php echo $VERSION; ?></title>
        <link rel="stylesheet" type="text/css" href="css/Style_.css">

       <!--<style type="text/css">
            body {
                background-image: url('images/bg_pic.png'); /* Place your image in htdocs/images/ */
                background-repeat: no-repeat;
                background-position: center center;
                background-attachment: fixed;
                background-size: cover;
            }
        </style>-->

        <?php
        require_once("styles.php");
        $script_elems->enableJQuery();
        ?>
            <div id="top_pane">
        <div id="top_pane_user_info">
        </div>
        <table cellspacing="10px" style="width: 100%;">
            <tr>
                <td style="text-align: center; vertical-align: middle;">
                    <!-- Optional: Brand Logo -->
                    <img src="logo.png" alt="BLIS Logo" style="height: 42px; vertical-align: middle; margin-right: 12px;">
                    
                    <!-- Prominent Title -->
                    <span class="lis_title" style="font-size: 30px; font-weight: bold; color: #ffffff; vertical-align: middle; letter-spacing: 0.5px;">
                        Basic Laboratory Information Management System v<?php echo $VERSION; ?>
                    </span>
                </td>
            </tr>
        </table>
</div
    </head>

    <body>
<?php 
$script_elems->enablePageloadIndicator();

$current_page = basename($_SERVER['PHP_SELF']);
$is_login_page = ($current_page == 'login.php' || $current_page == 'index.php');
?>
