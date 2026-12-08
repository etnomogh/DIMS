<?php

#SQL Buddy - Web based MySQL administration
#http://www.sqlbuddy.com/
#login.php
#- login to sql buddy
#MIT license
#2008 Calvin Lough <http://calv.in>

include "functions.php";

// Configuration defaults using modern PHP null coalescing operators
// Backward-compatible fallback logic
$adapter  = (isset($_POST['ADAPTER']))  ? $_POST['ADAPTER']  : ((isset($sbconfig['DefaultAdapter']))  ? $sbconfig['DefaultAdapter']  : "mysql");
$host     = (isset($_POST['HOST']))     ? $_POST['HOST']     : ((isset($sbconfig['DefaultHost']))     ? $sbconfig['DefaultHost']     : "localhost");
$user     = (isset($_POST['USER']))     ? $_POST['USER']     : ((isset($sbconfig['DefaultUser']))     ? $sbconfig['DefaultUser']     : "root");
$pass     = (isset($_POST['PASS']))     ? $_POST['PASS']     : ((isset($sbconfig['DefaultPass']))     ? $sbconfig['DefaultPass']     : "");
$database = (isset($_POST['DATABASE'])) ? $_POST['DATABASE'] : ((isset($sbconfig['DefaultDatabase'])) ? $sbconfig['DefaultDatabase'] : "");
// SQLite only
$database = (isset($sbconfig['DefaultDatabase'])) ? $sbconfig['DefaultDatabase'] : "";	

if ($_POST) {
	if (isset($_POST['ADAPTER']))
		$adapter = $_POST['ADAPTER'];
	
	if (isset($_POST['HOST']))
		$host = $_POST['HOST'];
		
	if (isset($_POST['USER']))
		$user = $_POST['USER'];
		
	if (isset($_POST['PASS']))
		$pass = $_POST['PASS'];
	
	if (isset($_POST['DATABASE']))
		$database = $_POST['DATABASE'];
}

if (!in_array($adapter, $adapterList)) {
	$adapter = "mysql";
}

if (($adapter != "sqlite" && $host && $user && ($pass || $_POST)) || ($adapter == "sqlite" && $database)) {
	
	if ($adapter == "sqlite") {
		$connString = "sqlite:database=$database";
		$connCheck = new SQL($connString);
		$user = "";
		$pass = "";
	} else {
		$connString = "$adapter:host=$host";
		$connCheck = new SQL($connString, $user, $pass);
	}
	
	if ($connCheck->isConnected()) {
		$_SESSION['SB_LOGIN'] = true;
		$_SESSION['SB_LOGIN_STRING'] = $connString;
		$_SESSION['SB_LOGIN_USER'] = $user;
		$_SESSION['SB_LOGIN_PASS'] = $pass;
		
		$path = $_SERVER["SCRIPT_NAME"];
		$pathSplit = explode("/", $path);
		
		$redirect = "";
		
		for ($i=0; $i<count($pathSplit)-1; $i++) {
			if (trim($pathSplit[$i]) != "")
				$redirect .= "/" . $pathSplit[$i];
		}
		
		if (array_key_exists("HTTPS", $_SERVER) && $_SERVER['HTTPS'] == "on") {
			$protocol = "https://";
		} else {
			$protocol = "http://";
		}
		
		$redirect = $protocol . $_SERVER["HTTP_HOST"] . $redirect . "/";
		
		redirect($redirect);
		exit;
	} else {
		$error = __("There was a problem logging you in.");
	}
}

startOutput();
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Title Icon and Meta -->
		 <link rel="icon" href="images/sql_logo.png" type="image/xpng"/>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="icon" href="logo_1.png" type="image/x-icon"/>
		<title>BLIS - Administrative Viewpoint</title>
	
		<link type="text/css" rel="stylesheet" href="<?php echo smartCaching("css/navigation.css"); ?>" />
		<link type="text/css" rel="stylesheet" href="<?php echo smartCaching("css/print.css"); ?>" media="print" />
		<link type="text/css" rel="stylesheet" href="<?php echo themeFile("css/main.css"); ?>" />
	
		<script type="text/javascript" src="<?php echo smartCaching("js/mootools-1.2-core.js"); ?>"></script>
		<script type="text/javascript" src="<?php echo smartCaching("js/helpers.js"); ?>"></script>
		<script type="text/javascript" src="<?php echo smartCaching("js/movement.js"); ?>"></script>

		<style>
			html, body {
				height: 100%;
				margin: 0 !important;
				padding: 0 !important;
			}
			body {
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
				background-color: #f1f5f9 !important;
				display: flex !important;
				justify-content: center !important;
				align-items: center !important;
			}
			#container {
				width: 100%;
				max-width: 400px;
				padding: 20px;
				margin: 0 !important; /* Overrides legacy CSS top margins */
			}
			#loginform {
				background: #ffffff !important;
				border-radius: 8px;
				box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
				padding: 28px;
				border: 1px solid #e2e8f0;
			}
			.loginheader {
    			display: flex !important;
   				justify-content: space-between !important;
    			align-items: center !important;
    			margin-bottom: 16px !important;
			}
			.loginheader h3 {
				margin: 0 !important;
				color: #0f172a;
				font-size: 1.25rem;
			}
			.loginheader a {
    			color: #2563eb !important;
    			text-decoration: none !important;
    			font-size: 14px !important;
    			font-weight: 500 !important;
			}
			.loginheader a:hover {
    			text-decoration: underline !important;
			}
			
			table {
				width: 100%;
				border-collapse: collapse;
			}
			td {
				padding: 8px 0;
			}
			td.field {
				width: 30%;
				font-weight: 600;
				color: #334155;
			}
			input.text, select {
				width: 100%;
				padding: 10px 12px;
				border: 1px solid #cbd5e1 !important;
				border-radius: 6px;
				box-sizing: border-box;
				font-size: 14px;
				background-color: #ffffff !important;
				color: #0f172a !important;
			}
			input.text:focus, select:focus {
				outline: none;
				border-color: #2563eb !important;
				box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
			}
			/* High-contrast Submit Button */
			.inputbutton {
				width: 100% !important;
				background-color: #23355f !important; /* Dark Navy/Slate */
				color: #ffffff !important;
				border: none !important;
				padding: 12px !important;
				border-radius: 6px !important;
				font-size: 15px !important;
				font-weight: 600 !important;
				cursor: pointer !important;
				margin-top: 12px !important;
				transition: background-color 0.2s ease !important;
			}
			.inputbutton:hover {
				background-color: #2563eb !important; /* Vibrant Blue on Hover */
			}
			.errormess {
				background-color: #fef2f2 !important;
				color: #dc2626 !important;
				border: 1px solid #fecaca !important;
				padding: 10px !important;
				border-radius: 6px !important;
				margin-bottom: 12px !important;
				font-size: 13px !important;
			}
		</style>
	</head>
	<body style="background: none">
	<div id="container">
	<div id="loginform">
		<form name="loginform" method="post">
		<div class="loginspacer">
		<?php
		
	// make sure they aren't using IE below version 7

$ua = $_SERVER['HTTP_USER_AGENT'];

$ie = strstr($ua, 'MSIE') ? true : false;
$ieVer = $ie ? preg_split('/msie/i', $ua) : false;
$ieVer = $ieVer ? floatval($ieVer[1]) : false;

// turn into whole number
$ieVer = (int)($ieVer);

if ($ua && $ie && $ieVer < 7) {

    ?>
    <table cellpadding="0" id="tb">
    <tr>
    <td class="loginheader"><h3><?php echo __("Unsupported browser"); ?></h3><a href="http://www.sqlbuddy.com/help/" title="Help"><?php echo __("Help!"); ?></a></td>
    </tr>
    <tr>
    <td><?php echo __("We're sorry, but currently only Internet Explorer 7 is supported. It is available as a free download on Microsoft's website. Other free browsers are also supported, including Firefox, Safari, and Opera."); ?></td>
    </tr>
    </table>
    <?php

} else 	

	?>		
		
			<div class="loginspacer">
    <table cellpadding="0" id="tb">
    <tr>
    <td colspan="2"><div class="loginheader"><h3><strong><?php echo __("Login"); ?></strong></h3><a href="http://www.sqlbuddy.com/help/" title="Help"><?php echo __("Help!"); ?></a></div></td>
    </tr>
    <?php
    if (isset($error)) {
        echo '<tr><td colspan="2"><div class="errormess">' . $error . '</div></td></tr>';
    }
    if (isset($_GET['timeout'])) {
        echo '<tr><td colspan="2"><div class="errormess">' . __("Your session has timed out. Please login again.") . '</div></td></tr>';
    }

    if (sizeof($adapterList) > 1) {

    ?>
    <tr>
    <td class="field"></td>
    <td>
    <select name="ADAPTER" id="ADAPTER" onchange="adapterChange()">
    <?php

    if (in_array("mysql", $adapterList)) {
        ?>
        <option value="mysql"<?php if ($adapter == "mysql") echo " selected"; ?>><?php echo __("MySQL"); ?></option>
        <?php
    }

    if (in_array("sqlite", $adapterList)) {
        ?>
        <option value="sqlite"<?php if ($adapter == "sqlite") echo " selected"; ?>><?php echo __("SQLite"); ?></option>
        <?php
    }

    ?>
    </select>
    </td>
    </tr>
    <?php

    }

    ?>
    </table>
    <table cellpadding="0" id="REGOPTIONS"<?php if ($adapter == "sqlite") echo ' style="display: none"'; ?>>
    <tr>
    <td class="field"><?php echo __("Host"); ?>:</td>
    <td><input type="text" class="text" name="HOST" value="<?php echo $host; ?>" /></td>
    </tr>
    <tr>
    <td class="field"><?php echo __("Username"); ?>:</td>
    <td><input type="text" class="text" name="USER" value="<?php echo $user; ?>" /></td>
    </tr>
    <tr>
    <td class="field"><?php echo __("Password"); ?>:</td>
    <td><input type="password" class="text" name="PASS" id="PASS" /></td>
    </tr>
    </table>
    <table cellpadding="0" id="LITEOPTIONS"<?php if ($adapter == "mysql") echo ' style="display: none"'; ?>>
    <tr>
    <td class="field"><?php echo __("Database"); ?>:</td>
    <td><input type="text" class="text" name="DATABASE" id="DATABASE" value="<?php echo $database; ?>" /></td>
    </tr>
    </table>

    <table cellpadding="0">
    <tr>
    <td colspan="2"><td><input type="submit" class="inputbutton" value="<?php echo __("Submit"); ?>" /></td>
    </tr>
    </table>
</div>
		</div>
		</form>
	</div>
	<script type="text/javascript">
	<!--
	
	<?php
	
	if ($adapter != "sqlite") {
		echo "$('PASS').focus();";
	} else {
		echo "$('DATABASE').focus();";
	}
	
	?>
	
	if (!navigator.cookieEnabled) {
		var tb = $('tb');
		var newTr = new Element('tr');
		var newTd = new Element('td');
		newTd.setAttribute("colspan", 2);
		var newDiv = new Element('div');
		newDiv.className = "errormess";
		newDiv.set('text', "<?php echo __("You don't appear to have cookies enabled. For sessions to work, most php installations require cookies."); ?>");
		newTd.appendChild(newDiv);
		newTr.appendChild(newTd);
		tb.appendChild(newTr);
	}
	
	function adapterChange() {
		var adapter = $('ADAPTER');
		var currentAdapter = adapter.options[adapter.selectedIndex].value;
		
		if (currentAdapter == "sqlite") {
			$('REGOPTIONS').style.display = 'none';
			$('LITEOPTIONS').style.display = '';
			$('DATABASE').focus();
		} else {
			$('REGOPTIONS').style.display = '';
			$('LITEOPTIONS').style.display = 'none';
			$('PASS').focus();
		}
		
	}
	
	// -->
	</script>
</body>
</html>