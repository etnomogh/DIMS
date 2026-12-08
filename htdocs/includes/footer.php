<!-- (c) C4G, Santosh Vempala, Ruban Monu and Amol Shintre -->

<script type="text/javascript">
	function changeTheme(theme) {
		alert(theme);
		$.ajax({
		type : 'POST',
		url : 'users/changetheme.php?theme='+theme,
		success : function(data) {
			alert(data);
		}
	});
	}
</script>

<?php
#
# This is the footer file to display at the end of the file.
# Closes any open database connections, and-
# displays footer so the users know the page is done loading.
#
include_once("../lang/lang_util.php");
include("db_close.php");
LangUtil::setPageId("footer");
?>


</div><!-- end of center_pane-->

<div id='bottom_pane'>
	<br>
	<hr>
	<div class='footer_message'>
	
		<!-- Documentation Links -->
		<a href="../docs/faq/faq.html" target="_blank">FAQ</a>
		<span class="footer-divider">|</span>
		
		<?php if ($locale === "fr"): ?>
            <a href="../docs/user_guide_fr/index.html" target="_blank">Guide de l'utilisateur</a>
        <?php else: ?>
            <a href="../docs/user_guide_en/index.html" target="_blank">User Guide</a>
        <?php endif; ?>

		<span class="footer-divider">|</span>

		<a rel='facebox' href='feedback/comments.php?src=<?php echo $_SERVER['PHP_SELF']; ?>'><?php echo "Comments" ?>?</a> |
		C4G BLIS v<?php echo $VERSION; ?> - <?php echo LangUtil::getPageTerm("FOOTER_MSG"); ?>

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

		// Change Theme:
		//echo "<a href=\"javascript:changeTheme('Blue');\">Blue</a> | <a href=\"javascript:changeTheme('Grey');\">Grey</a>";
		
		if($TRACK_LOADTIME)
		{
			$endtime = microtime();
			$endarray = explode(" ", $endtime);
			$endtime = $endarray[1] + $endarray[0];
			$totaltime = $endtime - $starttime;
			$totaltime = round($totaltime,5);
			$page_name = $_SERVER['PHP_SELF'];
			$page_name_parts = explode("/", $page_name);
			$file_name = $page_name_parts[count($page_name_parts)-1].".dat";
			$file_handle = fopen("../feedback/loadtimes/".$file_name, "a");
			fwrite($file_handle, $totaltime."\n");
			fclose($file_handle);
			echo "<br>$file_name This page loaded in $totaltime seconds.";
		}
		if($TRACK_LOADTIMEJS)
		{
			echo "<script type='text/javascript'>alert(new Date().getTime() - t.getTime());</script>";
		}
		?>
		<br><br>
	</div>
</div><!--end of bottom_pane-->
</body>
</html>
