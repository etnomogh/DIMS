<?php 
include("../includes/db_lib.php"); //
require_once("../includes/user_lib.php"); //
$reset_before_date = "2030-08-30"; //[cite: 1]
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/x-icon" href="logo.png">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> <!--[cite: 1] -->
<title>BLIS - Password Reset</title>
<style type="text/css">
    * {
        box-sizing: border-box;
    }

    body {
        font-family: "Segoe UI", Tahoma, Arial, sans-serif; /*[cite: 1] */
        font-size: 15px;
        color: #2B1B17; /*[cite: 1] */
        background-color: #f4f7f6;
        margin: 0;
        padding: 0;
    }

    /* Top Navigation Header */
    #top_pane {
        color: #ffffff;
        background: #2c3e50;
        padding: 0 20px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .lis_title {
        font-size: 20px;
        font-weight: 600;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    /* Main Container */
    .page-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 0 20px;
    }

    /* Card Box */
    .card {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        border: 1px solid #e1e8ed;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #f0f3f5;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .card-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
    }

    .back-link {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: color 0.2s ease;
    }

    .back-link:hover {
        color: #1d6fa5;
        text-decoration: underline;
    }

    /* Alert Boxes */
    .alert {
        padding: 14px 18px;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.5;
        margin-top: 10px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
</head>
<body>

<div id="top_pane">
    <div id="top_pane_user_info"></div> <!--[cite: 1] -->
    <span class="lis_title">Basic Laboratory Information Management System</span> 
    <!--[cite: 1] -->
    <div id="menus">
        <ul id="globalnav" style="list-style: none; margin: 0; padding: 0;"> <!--[cite: 1] -->
            <span id="backup_div"></span>
             <!--[cite: 1] -->
        </ul>
    </div>
</div>

<div class="page-container">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><?php echo LangUtil::$generalTerms['PWD_RESET']; ?></span> <!--[cite: 1] -->
            <a href='javascript:history.go(-1);' class="back-link">&laquo; <?php echo LangUtil::$generalTerms['CMD_BACK']; ?></a> <!--[cite: 1] -->
        </div>

        <div class="card-body">
            <?php 
            $today = date("Y-m-d");  //[cite: 1]
            if (strtotime($reset_before_date) > strtotime($today)) { //[cite: 1]
                echo '<div class="alert alert-success">';
                password_reset_flush($reset_before_date); //[cite: 1]
                echo LangUtil::$generalTerms["PASSWORDRESET_COMPLETE"]; //[cite: 1]
                echo '</div>';
            } else {
                echo '<div class="alert alert-error">';
                echo LangUtil::$generalTerms["PASSWORDRESET_ERR"]; //[cite: 1]
                echo '</div>';
            }
            ?>

            <div id='confirm_msg'></div> <!--[cite: 1] -->
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?> <!--[cite: 1] -->
</body>
</html>