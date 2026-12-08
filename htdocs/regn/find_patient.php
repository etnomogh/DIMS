<?php
#
# (c) C4G, Santosh Vempala, Ruban Monu and Amol Shintre
# Main page for starting patient lookup
# 1st step of specimen registration
#
include("redirect.php");
include("includes/header.php");
LangUtil::setPageId("find_patient");

if (!function_exists('putUILog')) {
	function putUILog($pageId, $action, $screenType, $formName, $data, $check) {
		return;
	}
}

putUILog('find_patient', 'X', basename($_SERVER['REQUEST_URI'], ".php"), 'X', 'X', 'X');



$script_elems->enableDatePicker();
$script_elems->enableJQueryForm();

$lab_config = get_lab_config_by_id($_SESSION['lab_config_id']);

if (!isset($script_elems)) {
	class BLISScriptElementsFallback {
		public function enableDatePicker() {}
		public function enableJQueryForm() {}
		public function getProgressSpinner($message) {}
		public function bindEnterToClick($selector, $buttonSelector) {}
	}
	$script_elems = new BLISScriptElementsFallback();
}
?>
<script type='text/javascript'>
$(document).ready(function() {
	$('#psearch_progress_spinner').hide();
	$('#add_anyway_link').attr("href", "new_patient.php");
	$('#pq').focus();
	$('#p_attrib').change(function() {
		$('#pq').focus();
	});
});

function restrictCharacters(e) {
	
	var alphabets = /[A-Za-z]/g;
	var numbers = /[0-9]/g;
	var specialCharacter = /[_&.]/g;
	if(!e) var e = window.event;
	if( e.keyCode ) code = e.keyCode;
	else if ( e.which) code = e.which;
	var character = String.fromCharCode(code);
	
	if( !e.ctrlKey && code!=9 && code!=8 && code!=27 && code!=36 && code!=37 && code!=38  && code!=40 &&code!=13 &&code!=32 ) {
		if ( !character.match(alphabets) && !character.match(numbers) && !character.match(specialCharacter))
			return false;
		else
			return true;
	}
	else
		return true;
}

function fetch_patients()
{
	$("#target_div_id_del").hide();
	$('#psearch_progress_spinner').show();
	var patient_id = $('#pq').attr("value").trim();
	patient_id = patient_id.replace(/[^a-z0-9 ]/gi,'');
	var search_attrib = $('#p_attrib').attr("value");
	var check_url = "ajax/patient_check_name.php?n="+patient_id;
	$.ajax({ url: check_url, success: function(response){
			if(response == "false" && search_attrib == 1)
			{
				$('#psearch_progress_spinner').hide();
				window.location="new_patient.php?n="+patient_id+"&jmp=1";
			}
			else
			{
				continue_fetch_patients();
			}
		}
	});
}

function delete_patient_profile(patientId){
	if(ConfirmDelete()){
	var params = "patient_id="+patientId+"&lab_config_id="+<?php echo $lab_config->id;?>;
	//alert("patient Id " + patient_id);
	$.ajax({
		type: "POST",
		url: "ajax/delete_patient.php",
		data: params,
		success: function(msg) {
			if(msg.indexOf("1")> -1){
				$("#target_div_id_del").html("Patient successfully deleted");
			} else {
				$("#target_div_id_del").html("Patient cannot be deleted");
			}
			$("#target_div_id_del").show();
			$("#patients_found").html('');
			$("#add_anyway_div").hide();
		}
	}); 
}
}

function ConfirmDelete()
{
  var x = confirm("Are you sure you want to delete?");
  if (x)
      return true;
  else
    return false;
}


function continue_fetch_patients()
{
	var patient_id = $('#pq').attr("value").trim();
	patient_id = patient_id.replace(/[^a-z0-9 ]/gi,'');
	var search_attrib = $('#p_attrib').attr("value");
	var condition_attrib = $('#h_attrib').attr("value");
	$('#psearch_progress_spinner').show();
	if(patient_id == "")
	{
		$('#psearch_progress_spinner').hide();
		$('#add_anyway_div').show();
		return;
	}
	var url = 'ajax/search_p.php';
	$("#patients_found").load(url, 
		{q: patient_id, a: search_attrib, c: condition_attrib}, 
		function(response)
		{
			$('#psearch_progress_spinner').hide();
			if(search_attrib == 1)
			{
				$('#add_anyway_link').html(" If not this name '<b>"+patient_id+"</b>' <?php echo LangUtil::$pageTerms['ADD_NEW_PATIENT']; ?>&raquo;");
				$('#add_anyway_link').attr("href", "new_patient.php?n="+patient_id);
			}
			else
			{
				$('#add_anyway_link').html("If not this name. <?php echo LangUtil::$pageTerms['ADD_NEW_PATIENT']; ?> &raquo;");
				$('#add_anyway_link').attr("href", "new_patient.php");
			}
			$('#add_anyway_div').show();
		}
	);
}

function hideCondition(p_attrib)
{
	if(parseInt(p_attrib)==1)
		$('#h_attrib').show();
	else
		$('#h_attrib').hide();
}
</script>

<p style="text-align: right;"><a rel='facebox' href='#Registration'>Page Help</a></p>
<span class='page_title'><?php echo LangUtil::getTitle(); ?></span>
<div class='sidetip_patient'>
<br />
<br />
		<?php
		if(LangUtil::$pageTerms['TIPS_REGISTRATION_1']!="-") {
			echo "This page allows us to register new patients or lookup existing patients based on name, patient ID or number.";
			echo "</br>";
		}	
		
		?>
</div>


<!--| <a href='new_patient.php' title='Click to add a new patient in the system'>Add New Patient &raquo;</a>-->
<br><br>
<style>
  /* Base Container Layout */
  .search-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.75rem;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  /* Form Control Grouping */
  .search-form .form-group {
    display: flex;
    flex-direction: column;
  }

  /* Common Input & Select Styles */
  .search-form select,
  .search-form input[type="text"] {
    height: 40px;
    padding: 0 0.875rem;
    font-size: 0.9375rem;
    color: #1f2937;
    background-color: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    outline: none;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  /* Focus States for Accessibility */
  .search-form select:focus,
  .search-form input[type="text"]:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
  }

  /* Text Input Adjustments */
  .search-form input[type="text"] {
    min-width: 220px;
  }

  /* Modernized Search Button */
  .search-form .btn-search {
    height: 40px;
    padding: 0 1.25rem;
    font-size: 0.9375rem;
    font-weight: 500;
    color: #ffffff;
    background-color: #2563eb;
    border: 1px solid transparent;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .search-form .btn-search:hover {
    background-color: #1d4ed8;
  }

  .search-form .btn-search:active {
    background-color: #1e40af;
  }

  /* Spinner Area */
  .search-form .spinner-wrapper {
    display: inline-flex;
    align-items: center;
    margin-left: 0.25rem;
  }

  /* Screen Reader / Utility Helper */
  .sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
  }
</style>

<form class="search-form" onsubmit="event.preventDefault(); fetch_patients();">
  <!-- Search Attribute Select -->
  <label for="p_attrib" class="sr-only">Search Attribute</label>
  <select 
    name="p_attrib" 
    id="p_attrib" 
    onchange="hideCondition(this.value);"
  >
    <?php $page_elems->getPatientSearchAttribSelect(); ?>
  </select>

  <!-- Condition Select -->
  <label for="h_attrib" class="sr-only">Search Condition</label>
  <select name="h_attrib" id="h_attrib">
    <?php $page_elems->getPatientSearchCondition(); ?>
  </select>

  <!-- Query Input -->
  <label for="pq" class="sr-only">Search Query</label>
  <input 
    type="text" 
    name="pq" 
    id="pq" 
    placeholder="Enter patient search..." 
    onkeypress="return restrictCharacters(event);" 
    autocomplete="off"
  />

  <!-- Search Button -->
  <button type="submit" id="psearch_button" class="btn-search">
    <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
  </button>

  <!-- Progress Spinner -->
  <span id="psearch_progress_spinner" class="spinner-wrapper">
    <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SEARCHING']); ?>
  </span>
</form>
<br>
<div id='Registration' class='right_pane' style='display:none;margin-left:10px;'>
	<ul>
		<?php
		if(LangUtil::$pageTerms['TIPS_REGISTRATION_1']!="-") {
			echo "<li>";
			echo LangUtil::$pageTerms['TIPS_REGISTRATION_1'];
			echo "</li>";
		}	
		if(LangUtil::$pageTerms['TIPS_REGISTRATION_2']!="-") {
			echo "<li>"; 
			echo LangUtil::$pageTerms['TIPS_REGISTRATION_2'];
			echo "</li>";
		}
		if(LangUtil::$pageTerms['TIPS_PATIENT_LOOKUP']!="-")	{
			echo "<li>"; 
			echo LangUtil::$pageTerms['TIPS_PATIENT_LOOKUP'];
			echo "</li>"; 
		}
		?>
	</ul>
</div>
<div id='patients_found' style='position:relative;left:10px;'> </div><br/>
<div id='target_div_id_del' style='position:relative;left:10px;'></div>
<br>
<div id='add_anyway_div' style='display:none'>
<a id='add_anyway_link' href='new_patient.php'><?php echo LangUtil::$pageTerms['ADD_NEW_PATIENT']; ?> &raquo;</a>
</div>
<br>
<br>
<?php $script_elems->bindEnterToClick('#pq', '#psearch_button'); ?>
<?php include("includes/footer.php"); ?>