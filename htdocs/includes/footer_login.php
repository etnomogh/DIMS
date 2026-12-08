<?php
# (c) C4G, Santosh Vempala, Ruban Monu and Amol Shintre -->

#
# Dedicated footer for login page
# Closes open database connections and renders a clean footer navigation.
#

include_once("../lang/lang_util.php");
include("db_close.php");
LangUtil::setPageId("footer");

// Safe fallback if session locale is not set yet
$locale = isset($_SESSION['locale']) ? $_SESSION['locale'] : 'en';
?>

</div><!-- end of center_pane -->

<style type="text/css">
    #bottom_pane {
        width: 100%;
        padding: 20px 0 30px 0;
        margin-top: 40px;
        background-color: transparent;
        border-top: 1px solid #e1e8ed;
        text-align: center;
        font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    }

    .footer_message {
        font-size: 13px;
        color: #7f8c8d;
        line-height: 1.8;
    }

    .footer_message a {
        color: #3498db;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .footer_message a:hover {
        color: #1d6fa5;
        text-decoration: underline;
    }

    .footer-divider {
        margin: 0 8px;
        color: #bdc3c7;
    }

    .active-lang {
        font-weight: bold;
        color: #2c3e50;
    }
</style>

<div id="bottom_pane">
    <div class="footer_message">
        <!-- Documentation Links -->
		 <a href="../docs/BLIS_User_Guide_v2.7.pdf" target="_blank">BLIS 2.7</a>
        <span class="footer-divider">|</span>

        <a href="../docs/faq/faq.html" target="_blank">FAQ</a>
        <span class="footer-divider">|</span>
        
        <?php if ($locale === "fr"): ?>
            <a href="../docs/user_guide_fr/index.html" target="_blank">Guide de l'utilisateur</a>
        <?php else: ?>
            <a href="../docs/user_guide_en/index.html" target="_blank">User Guide</a>
        <?php endif; ?>
        
        <span class="footer-divider">|</span>
		<!-- Updated link in footer_login.php -->
<a href="feedback/comments.php?src=<?php echo $_SERVER['PHP_SELF']; ?>" target="_blank">Contact Us</a>
        <br>

        <!-- System Version & Language Switcher -->
        <span>C4G BLIS v<?php echo isset($VERSION) ? $VERSION : '3.8.1'; ?> - <?php echo LangUtil::getPageTerm("FOOTER_MSG"); ?></span>
        <span class="footer-divider">|</span>

        <!-- Language Options -->
        <?php if ($locale !== "en"): ?>
            <a href="lang_switch?to=en">English</a>
        <?php else: ?>
            <span class="active-lang">English</span>
        <?php endif; ?>

        <span class="footer-divider">|</span>

        <?php if ($locale !== "fr"): ?>
            <a href="lang_switch?to=fr">Français</a>
        <?php else: ?>
            <span class="active-lang">Français</span>
        <?php endif; ?>

        <span class="footer-divider">|</span>

        <?php if ($locale !== "default"): ?>
            <a href="lang_switch?to=default">Default</a>
        <?php else: ?>
            <span class="active-lang">Default</span>
        <?php endif; ?>

        <?php
        // Load time tracker execution (if enabled in environment)
        if (isset($TRACK_LOADTIME) && $TRACK_LOADTIME) {
            $endtime = microtime();
            $endarray = explode(" ", $endtime);
            $endtime = $endarray[1] + $endarray[0];
            $totaltime = round($endtime - $starttime, 5);
            $page_name = $_SERVER['PHP_SELF'];
            $page_name_parts = explode("/", $page_name);
            $file_name = $page_name_parts[count($page_name_parts) - 1] . ".dat";
            
            $file_handle = @fopen("../feedback/loadtimes/" . $file_name, "a");
            if ($file_handle) {
                fwrite($file_handle, $totaltime . "\n");
                fclose($file_handle);
            }
            echo "<br><small style='color: #95a5a6;'>$file_name loaded in {$totaltime}s</small>";
        }
        ?>
    </div>
</div><!-- end of bottom_pane -->

</body>
</html>