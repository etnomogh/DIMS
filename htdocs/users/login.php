<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Establish Sessionsecurely before headers are sent
if (session_id() == '') {
	session_start();
}

include("redirect.php");
include("includes/stats_lib.php");
include("includes/password_reset_need.php");

if (!function_exists('password_reset_required')) {
	function password_reset_required() {
		return false;
	}
}

$file = "../../BlisSetup.html";
$content =<<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="refresh" content="0"; url={base_url}>
	<title>Redirecting to BLIS</title>
</head>
</html>
HTML;

file_put_contents($file, $content);

# If already logged in, redirect to home page
if(isset($_SESSION['user_id'])) {
	header("Location: home.php");
	exit();
}
include("includes/header_login.php");

if (!class_exists('LangUtil')) {
	class LangUtil {
		public static function setPageId(string $page_id) {}
		public static function getPageTerm(string $key) { return $key; }
		public static function getGeneralTerm(string $key) { return $key; }
	}
}

if (!class_exists('PageElems')) {
	class PageElems {
		public function getSideTip(string $title, string $content) {}
	}
}

LangUtil::setPageId("login");

$page_elems = new PageElems();
$login_tip = "If you have forgotten your password then please contact your I.T. Administrator for assistance.";
$page_elems->getSideTip(LangUtil::getGeneralTerm("TIPS"), $login_tip);
?>
<style type="text/css"> 
	#login_area {
		background-color:#F5F5F5;
		border:1px solid #C0C0C0;
		border-radius:8px;
		box-shadow: 0px 4px 12px #C0C0C0;
		padding:20px 28px;
		margin-top: 10px;
	}
	#login_area td {
		padding: 8px 6px;
	}
	.uniform_width {
		width: 220px;
		padding: 6px 10px;
		border: 1px solid #C0C0C0;
		border-radius: 4px;
		font-size: 14px;
		transition: border-color 0.3s ease-in-out;
	}
	.uniform_width:focus {
		border-color: #3B5998;
		outline: none;
		box-shadow: 0 0 5px rgba(59, 89, 152, 0.5);
	}
	.btn {
		color:white; 
		background-color:#3B5998;
		border: none;
		border-radius: 4px; 
		font-weight:bold; 
		font-size:14px; 
		height:34px;
		padding: 0px 18px; 
		cursor:pointer;
		transition: background-color 0.3s ease-in-out;
	}
	.btn:hover {
		background-color:#2d4373;
	}
	.error_string {
		color: red;
		font-weight: 500;
		font-size: 12px;
	}
	.error-text {
		color: red;
		font-size: 12px;
	}
	#caps_lock_msg_div {
		color: red;
		background-color: #fff3f3;
		border: 1px solid #ffcccc;
		padding: 4px 8px;
		border-radius: 4px;
		margin-top: 4px;
		display: inline-block;
		font-size: 12px;
	}
</style> 

<script type='text/javascript'>
function load() {	
	if (typeof $ !== 'undefined') {
		$('#username_error').hide();
		$('#password_error').hide();
	} else {
		if(document.getElementById('username_error')) document.getElementById('username_error').style.display = 'none';
		if(document.getElementById('password_error')) document.getElementById('password_error').style.display = 'none';
	}
}


function check_input_boxes() {
	var valid = true;
	if($.trim($('#username').val()) == "") {
		$('#username_error').show();
		valid = false;
	} else {
		$('#username_error').hide();
	}

	if($.trim($('#password').val()) == "") {
		$('#password_error').show();
		valid = false;
	} else {
		$('#password_error').hide();
	}

	if(valid) {
		$('#form_login').submit();
	}
}


function unload()
{
	document.getElementById("username_error").value == "";
	document.getElementById("password_error").value == "";
}

$(document).ready(function(){
	load();
	//alert( "You are running jQuery version: " + $.fn.jquery );
	/* var passwordNeed = false;
	$.ajax({
		url : "ajax/password_rest_need.php",
		success: function(data) {
			if(data == 'need') passwordNeed = true;
		},
		dataType: "String"
	}); */
	$('#username').focus();
});

function capLock(e)
{
	kc = e.keyCode?e.keyCode:e.which;
	if(kc == 8)
	{
		//delete key pressed, maintain same state
		return;
	}		
	sk = e.shiftKey?e.shiftKey:((kc == 16)?true:false);
	if(((kc >= 65 && kc <= 90) && !sk)||((kc >= 97 && kc <= 122) && sk))
		$('#caps_lock_msg_div').show();
	else
		$('#caps_lock_msg_div').hide();
}
</script>

<table>
	<tr valign='top'>
		<td>
			<div id="login_area">
				<form name="form_login" id='form_login' action="validate.php" method="post">
				<table cellpadding="6px" cellspacing='10px'>
				<?php
					if(isset($_REQUEST['to'])) {
						echo "<tr><td></td><td><span id='server_msg' class='error_string'>".LangUtil::getPageTerm("MSG_TIMED_OUT")."</span></td></tr>";
					} else if(isset($_REQUEST['err'])) {
						echo "<tr><td></td><td><span id='server_msg' class='error_string'>".LangUtil::getPageTerm("MSG_ERR_PWD")."</span></td></tr>";
					} else if(isset($_REQUEST['errPR'])) {
						echo "<tr><td></td><td><span id='server_msg' class='error_string'>".LangUtil::getPageTerm("MSG_ERR_PWDRST")."</span></td></tr>";
					}
				?>
					<tr valign='middle'>
						<td align='right'> 
							<strong><?php echo LangUtil::getGeneralTerm("USERNAME"); ?>:</strong>
						</td>
						<td>
							<input type="text" name="username" id="username" value="" size="20" class='uniform_width' />
							<!-- Hidden by default via CSS inline style -->
							<label class="error" for="username" id="username_error" style="display:none;"><small><font color="red"><?php echo LangUtil::getGeneralTerm("MSG_REQDFIELD"); ?></font></small></label> 
						</td>
					</tr>
					<tr valign='top'>
						<td align='right'>
							<strong><?php echo LangUtil::getGeneralTerm("PWD"); ?>:</strong>
						</td>
						<td>
							<input type="password" name="password" id="password" value="" size="20" class='uniform_width' onkeypress="capLock(event);" onkeydown="capLock(event);" />
							<!-- Hidden by default via CSS inline style -->
							<label class="error" for="password" id="password_error" style="display:none;"><small><font color="red"><?php echo LangUtil::getGeneralTerm("MSG_REQDFIELD"); ?></font></small></label>
							<br>
							<div id="caps_lock_msg_div" style="display:none"><font color='red'><small><?php echo LangUtil::getPageTerm("MSG_CAPSLOCK"); ?></small></font></div>
						</td>
					</tr>				
					<tr>
						<td></td>
						<td>
							<input type="button" class="btn" id="login_button" value="<?php echo LangUtil::getGeneralTerm("CMD_LOGIN"); ?>" onclick="check_input_boxes()"/>
						</td>
					<tr>
						<td></td>
						<td>
							<a href='password_reset.php'>
								<small><?php echo LangUtil::getPageTerm("MSG_NEWPWD"); ?></small>
							</a>
						</td>
					</tr>
					<?php 
					$password_reset_needed = password_reset_required();
					if($password_reset_needed){
					?>
					<tr>
						<td>
						</td>
						<td>
							<a href='oneTime_password_reset.php'>
								<small>Reset the Password</small>
							</a>
						</td>
					</tr>
					<?php }?>
				</table>
				</form>
			</div>
		</td>
		<td>
		</td>
		<td>
		</td>
	</tr>
</table>

<?php
if (!isset($script_elems) || !is_object($script_elems)) {
	if (!class_exists('ScriptElems')) {
		class ScriptElems {
			public function bindEnterToClick($selector, $button) {}
		}
	}
	$script_elems = new ScriptElems();
}
$script_elems->bindEnterToClick("#password", "#login_button");
?>
<?php
include("includes/footer_login.php");
?>