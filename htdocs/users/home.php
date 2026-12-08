<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$__lang_util_paths = array(
    dirname(__FILE__) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'lang_util.php',
    dirname(__FILE__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'lang_util.php',
    dirname(__FILE__) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'lang_util.php'
);
foreach ($__lang_util_paths as $__lang_util_path) {
    if (is_file($__lang_util_path)) {
        require_once $__lang_util_path;
        if (class_exists('LangUtil')) {
            break;
        }
    }
}

include("redirect.php");
include("includes/header.php");

if (class_exists('LangUtil')) {
    call_user_func(array('LangUtil', 'setPageId'), 'home');
}
$lang_util_available = class_exists('LangUtil');

if (!class_exists('PageElems')) {
    $__page_elems_paths = array(
        dirname(__FILE__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'page_elems.php',
        dirname(__FILE__) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'page_elems.php',
        dirname(__FILE__) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'page_elems.php'
    );
    foreach ($__page_elems_paths as $__page_elems_path) {
        if (is_file($__page_elems_path)) {
            require_once $__page_elems_path;
            if (class_exists('PageElems')) {
                break;
            }
        }
    }
}

$page_elems = null;
if (class_exists('PageElems')) {
    $page_elems = new PageElems();
    if ($lang_util_available && class_exists('LangUtil')) {
        $profile_tip = call_user_func(array('LangUtil', 'getPageTerm'), 'TIPS_PWD');
        $page_elems->getSideTip(call_user_func(array('LangUtil', 'getGeneralTerm'), 'TIPS'), $profile_tip);
    } else {
        $profile_tip = '';
    }
}

if (!isset($VERSION)) {
    $VERSION = '3.8.1';
}

# Enable JavaScript for recording user props and latency values
# Attaches record.js to this HTML
if (isset($script_elems) && is_object($script_elems) && method_exists($script_elems, 'enableLatencyRecord')) {
    $script_elems->enableLatencyRecord();
}

?>
<style type='text/css'>
.warning {
    
    border: 1px solid;
    width: 350px;
    margin: 10px 0px;
    padding:15px 10px 15px 50px;
    background-repeat: no-repeat;
    background-position: 10px center;
    color: #9F6000;
    background-color: #FEEFB3;
    background-image: url('../includes/img/knob_attention.png');
}
.update_error {
    
    border: 1px solid;
    width: 500px;
    margin: 10px 0px;
    padding:15px 10px 15px 50px;
    background-repeat: no-repeat;
    background-position: 10px center;
    color: #D8000C;
    background-color: #FFBABA;
    background-image: url('../includes/img/knob_cancel.png');
}
.update_success {
    
    border: 1px solid;
    width: 350px;
    margin: 10px 0px;
    padding:15px 10px 15px 50px;
    background-repeat: no-repeat;
    background-position: 10px center;
    color: #000000;
    background-color: #99FF99;
    background-image: url('../includes/img/knob_valid_green.png');
}
</style>

<script type='text/javascript'>

$(document).ready(function(){
    $.ajax({
		type : 'POST',
		url : 'update/check_version.php',
		success : function(data) {
			if ( data=='0' ) 
             {
                            $('#update_div').show();
			}
			else 
             {
                            // $('#update_div').show();
                            $('#update_div').hide();
			}
		}
	});
    //$('#update_div').show();
});

function blis_update_t()
{
    $('#update_spinner').show();
    setTimeout( "blis_update();", 5000); 
}

function blis_update()
{
    $.ajax({
		url : '../update/blis_update.php',
		success : function(data) {
			if ( data=="true" ) {
                            $('#update_failure').hide();
                             $('#update_div').hide();
                            $('#update_spinner').hide();
                            $('#update_success').show();
			}
			else {
                                $('#update_success').hide();
                                 $('#update_div').hide();
                                $('#update_spinner').hide();
				$('#update_failure').show();
			}
		}
	});
        
    //$('#update_button').show();
}

</script>

<br>
<span class='page_title'><?php echo $lang_util_available ? call_user_func(array('LangUtil', 'getTitle')) : 'Home'; ?></span>
<br><br>

<?php
if ($lang_util_available) {
    echo call_user_func(array('LangUtil', 'getPageTerm'), 'WELCOME').", " . $_SESSION['username'] . ".<br><br>";
    echo call_user_func(array('LangUtil', 'getPageTerm'), 'TIPS_BLISINTRO');
} else {
    echo "Welcome, " . $_SESSION['username'] . ".<br><br>";
}
?>
<br><br>
    <div id="update_div2" style="display:none;" class="warning">
    <a rel='facebox' id='update_link' href='../update/blis_update.php'>Click here to complete update to version <?php echo $VERSION ?></a>
    </div>

    <div id="update_div" style="display:none;" class="warning">
    <a id='update_link' href='javascript:blis_update_t();'>Click here to complete update to version <?php echo $VERSION ?></a>
    </div>

<div id='update_spinner' style='display:none;'>
<?php
$spinner_message = "Updating to C4G BLIS ".$VERSION."<br>";
$page_elems->getProgressSpinnerBig($spinner_message);
?>
</div>

 <div id="update_failure" style="display:none;" class="update_error">
    Update Error! Please Try Again by clicking <a id='update_link' href='javascript:blis_update_t();'>here</a><br>
    If still unsuccessful report error UE5 to dsaiteja@gatech.edu
    </div>

 <div id="update_success"  style="display:none;" class="update_success">
    Update Successful! Welcome to C4G BLIS <?php echo $VERSION; ?>
    </div>




<?php
$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : null;

$lis_admin_level = defined('LIS_ADMIN') ? LIS_ADMIN : null;
$lis_superadmin_level = defined('LIS_SUPERADMIN') ? LIS_SUPERADMIN : null;
$lis_countrydir_level = defined('LIS_COUNTRYDIR') ? LIS_COUNTRYDIR : null;
$lis_tech_rw_level = defined('LIS_TECH_RW') ? LIS_TECH_RW : null;
$lis_tech_showpname_level = defined('LIS_TECH_SHOWPNAME') ? LIS_TECH_SHOWPNAME : null;
$lis_tech_ro_level = defined('LIS_TECH_RO') ? LIS_TECH_RO : null;

# If technician user, show lab workflow
if ($user_level == $lis_admin_level || $user_level == $lis_superadmin_level || $user_level == $lis_countrydir_level) {
?>
   

<?php
}
?>
<?php
# If technician user, show lab workflow
if ($user_level == $lis_tech_rw_level || $user_level == $lis_tech_showpname_level || $user_level == $lis_tech_ro_level) {
    //$page_elems->getLabConfigStatus($_SESSION['lab_config_id']);
} else if (
    isset($_SESSION['user_id'], $_SESSION['user_level'])
    && class_exists('User')
    && User::onlyOneLabConfig($_SESSION['user_id'], $_SESSION['user_level'])
) {
    //$lab_config_list = get_lab_configs($_SESSION['user_id']);
    //$page_elems->getLabConfigStatus($lab_config_list[0]->id);
} else {
    //echo "<br>";
}
echo "<br>";
?>
<?php
include("includes/footer.php");
?>