<?php
#
# Results entry page
# Technicians can search for a specimen to enter results for OR import results from a file and validate
#
include("redirect.php");
include("includes/header.php");
LangUtil::setPageId("results_entry");

$script_elems->enableDatePicker();
$script_elems->enableJQueryForm();
$script_elems->enableJQueryValidate();
$script_elems->enableTableSorter();
$script_elems->enableLatencyRecord();
$script_elems->enableTokenInput();

$lab_config = LabConfig::getById($_SESSION['lab_config_id']);

$user_level = $_SESSION['user_level'];
//$user = get_user_by_id($_SESSION[''])
?>
<!-- <div class='batch_results_subdiv_help' id='batch_results_subdiv_help' style='display:none;'>
//	<?php
//		//$tips_string = LangUtil::$pageTerms['TIPS_INFECTIONSUMMARY'];
//		$tips_string = "If you cannot see any information other than Test Name, Results and the Skip Option, please tell your administrator to configure it from Worksheet Configuration";
		//$tips_string = "";
//		$page_elems->getSideTipBatchResults(LangUtil::$generalTerms['TIPS'], $tips_string);
	?>
</div>-->
<style type='text/css'>
/* Overall Container Layout */
  .results-container {
    display: flex; !important;
	flex-direction: row; !important;
	justify-content: flex-start; !important;
	align-items: flex-start; !important;
	width: 100%; !important;
	max-width: 100%; !important;
	margin: 1rem 0 0 0 !important;
	padding: 0 !important;
	float: none !important;
	box-sizing: border-box;
	font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  /* Left Sidebar Navigation */
  .results-sidebar {
    width: 220px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.75rem;
  }

  .results-sidebar .menu_option {
    display: block;
    padding: 0.625rem 0.875rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: #4b5563;
    text-decoration: none;
    border-radius: 0.375rem;
    transition: all 0.15s ease-in-out;
  }

  .results-sidebar .menu_option:hover {
    background-color: #f3f4f6;
    color: #111827;
  }

  .results-sidebar .menu_option.current_menu_option {
    background-color: #2563eb;
    color: #ffffff;
  }

  /* Right Main Content Pane */
  .results-main-content {
    flex-grow: 1;
    min-width: 0;
  }

  /* Common Card Section Styles */
  .card-pane {
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
  }

  .card-pane h3 {
    margin-top: 0;
    margin-bottom: 1.25rem;
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    border-bottom: 1px solid #f3f4f6;
    padding-bottom: 0.75rem;
  }

  /* Grid Form Layout */
  .form-grid {
    display: grid;
    grid-template-columns: minmax(140px, auto) 1fr;
    gap: 1rem;
    align-items: center;
    max-width: 650px;
  }

  .form-grid-inline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
  }

  /* Form Controls */
  select,
  input[type="text"],
  input[type="file"] {
    height: 38px;
    padding: 0 0.75rem;
    font-size: 0.9375rem;
    color: #1f2937;
    background-color: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    outline: none;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    box-sizing: border-box;
  }

  select:focus,
  input[type="text"]:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
  }

  /* Button Controls */
  .btn-primary {
    height: 38px;
    padding: 0 1.25rem;
    font-size: 0.875rem;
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

  .btn-primary:hover {
    background-color: #1d4ed8;
  }

  .btn-primary:active {
    background-color: #1e40af;
  }

  /* Helpers */
  .spinner-wrapper {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }

  .error_string {
    color: #dc2626;
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: block;
  }
</style>
<script type='text/javascript'>
tableml = "";
unreported_fetched = false;

$(document).ready(function(){
	$('#cat_code').change( function() { get_test_types_bycat() });
	$('#worksheet_test_type').change( function() { reset_worksheet_custom_type() });
	get_test_types_bycat();
	$("#worksheet_results").hide();
	$('.results_subdiv').hide();

	<?php 
	global $LIS_VERIFIER;
	if($user_level == $LIS_VERIFIER){
		//right_load("specimen_results");
		?>
		right_load('verify_results'); 
		<?php }
	else {	
	?>

	
	right_load("specimen_results");
	<?php
	} 
	if(isset($_REQUEST['ajax_response']))
	{
		#Rendering after Ajax response (workaround for dynamically loading JS via Ajax)
	?>
		$('#specimen_id').attr("value", "<?php echo $_REQUEST['sid_redirect'] ?>");
	<?php
	}
	else
	{
	?>
		$('#fetched_specimen').hide();
	<?php
	}
	?>
	$("#import_results").hide();
	$("#batch_results").hide();
	$('#resultfetch_attrib').change(function() {
	$('#specimen_id').focus();
	});
	$("input[name='is_blank']").change( function() {
		var is_blank = $("input[name='is_blank']:checked").attr("value");
		if(is_blank == "Y")
			$('#num_rows_row').show();
		else
			$('#num_rows_row').hide();
	});
	<?php
	if($SHOW_REPORT_RESULTS === true)
	{
	?>
		load_unreported_results();
	<?php
	}
	?>
	hide_worksheet_link();
});

function get_test_types_bycat()
{
	var cat_code = $('#cat_code').attr("value");
	var location_code = <?php echo $_SESSION['lab_config_id']; ?>;
	$('#worksheet_test_type').load('ajax/tests_selectbycat.php?c='+cat_code+'&l='+location_code+'&all_no');
	reset_worksheet_custom_type();
}

function reset_worksheet_custom_type()
{
	$('#worksheet_custom_type').attr("value", "");
}

function toggle(elem_id)
{
	$('#'+elem_id).toggle();
}

function right_load(destn_div)
{
	hide_worksheet_link();
	$('.results_subdiv').hide();
	$("#"+destn_div).show();
	$('#specimen_id').focus();
	$('.menu_option').removeClass('current_menu_option');
	$('#'+destn_div+'_menu').addClass('current_menu_option');
	$('#'+destn_div+'_subdiv_help').show();
	if(destn_div == 'specimen_results'){
		$('#batch_results_subdiv_help').hide();
	}
	if(destn_div == "report_results")
	{
		load_unreported_results();
	}
}

function load_unreported_results()
{
	if(unreported_fetched == false)
	{
		$('#report_results_load_progress').show();
		$('#report_results_container').load("ajax/results_getunreported.php", function() {
			$('#report_results_load_progress').hide();
		});
		unreported_fetched = true;
	}
}

function checkoruncheckall()
{
	if($('#check_all').attr("checked") == true)
	{
		$(".report_flag").attr("checked", "true");
	}
	else
	{
		$(".report_flag").removeAttr("checked");
	}
}

function hide_worksheet_link()
{
	document.getElementById("worksheet_link").innerHTML = "";
}

function hide_result_form(specimen_id)
{
	var target_div_id = "result_form_pane_"+specimen_id;
	$("#"+target_div_id).html("");
	$('#specimen_id').attr("value", "");
}

function fetch_specimen()
{
	var labsection = document.getElementById('cat_code_labsection_specimen').value;
	
	var specimen_id = $('#specimen_id').attr("value");
	specimen_id = specimen_id.replace(/[^a-z0-9 ]/gi,'');
	$('#fetch_progress_bar').show();
	<?php 
	#Used when Ajax response did not have JavaScript code included 
	?>
	var attrib = $('#resultfetch_attrib').attr("value");
	var condition_attrib = $('#h_attrib').attr("value");
	var first_char =specimen_id.charAt(0);
	if(attrib==1 && isNaN(first_char)==false)
	{
		alert("Please enter a valid name.");
		return;
	}
	var url = 'ajax/result_entry_patient_dyn.php';

	
	$("#fetched_patient_entry").load(url, 
		{a: attrib, t: specimen_id, labsec: labsection, c: condition_attrib }, 
		function() 
		{
			$('#fetch_progress_bar').hide();
			$("#fetched_specimen").show();
			$("#fetched_specimen").html("");
		}
	);
}

// EDITING
function fetch_specimen_by_lab_section()
{
	//var specimen_id = $('#specimen_id').attr("value");
	$('#fetch_progress_bar_labsection').show();
	var lab_section_id = $('#cat_code_labsection').attr("value");
	//alert(lab_section_id);
	var url = 'ajax/result_entry_patient_lab_section.php';
	$("#labsection_results_div").load(url, 
		{labSectionId: lab_section_id}, 
		function() 
		{
			$('#fetch_progress_bar_labsection').hide();
			$("#fetched_specimen_labsetion").show();
			$("#fetched_specimen_labsetion").html("");
		}
	);
}


/* function fetch_specimenPat(patientId,specimenId)
{
var pg=2;
	$('#fetch_progress_bar').show();
	var url = 'ajax/specimen_form_fetch.php';
	//var target_div = "fetch_specimen";
	$('.result_form_pane_patient_').html("Patient Id - "+patientId+" SpecimenID - "+specimenId);
	/* var target_div = "result_form_pane_patient_"+specimen_id;
	$("#"+target_div).load(url, 
		{sid: specimen_id , page_id:pg}, 
		function() 
		{
			$('#fetch_progress_bar').hide();
			$("#fetched_specimen").show();
		}
	); 
} */



function fetch_specimen2(specimen_id)
{
	var user_id = <?php echo $_SESSION['user_id']; ?>;
	var p_id;
	$.ajax({
		type : 'POST',
		url : 'ajax/specimentopatient.php',
		data: "sid="+specimen_id,
		success : function (data) {
			p_id= data;
			$.ajax({
				type : 'POST',
				url : 'ajax/fetchUserLog.php',
				data: "p_id="+p_id+"&log_type=RESULT",
				success : function (data) {
					if ( data != "false" ) {
						var content = "The test results for this patient have been updated already by the following users.";
						content+= "\n\n"+data+"\n\n";
						content += "\nDo you wish to update again?";
						var r = confirm(content);
						if (r == false) {
							return;
						} 				
					}
					var pg=2;
					$('#fetch_progress_bar').show();
					var url = 'ajax/specimen_form_fetch.php';
					//var target_div = "fetch_specimen";
					$('.result_form_pane').html("");
					var target_div = "result_form_pane_"+specimen_id;
					$("#"+target_div).load(url, 
						{sid: specimen_id , page_id:pg}, 
						function() 
						{
							$('#fetch_progress_bar').hide();
							$("#fetched_specimen").show();
						}
					);
				}
			});
		}
	});
}

function fetch_specimen3(specimen_id, test_id)
{
	$('#fetch_progress_bar').show();
	var rows = $('table.tablesorter tr');
	//$('.related_tests_tr_'+specimen_id).toggle();
	//alert("Specimen ID "+specimen_id+" And Existing Test ID "+test_id);
	//$("#result_form_pane_batch_"+specimen_id).html("Specimen Id : "+specimen_id);
	//rows.hide();
	//rows.filter('.related_tests_tr_'+specimen_id).hide();
	//alert("Specimen ID "+specimen_id+" And Existing Test ID "+test_id);
	rows.filter('.related_tests_tr_'+specimen_id).show();
	var url = "related_tests_results_entry.php";
	window.location = url+"?specimen_id="+specimen_id+"&test_id="+test_id;
	//$('#fetch_progress_bar').hide();
}

function verify_control_selection() {
	$('#control_testing_error').hide();
	var test_type_id = $('#verify_test_type_control').attr("value");
	alert(test_type_id);
	//var result = $('#control_testing_form').value("controlTesting");
	var result = document.getElementById('controlTesting').value;
	alert(result);
	//alert(testName);
	if(test_type_id == "")
	{	
		$('#control_testing_error').show();
		return;
	}
	
	$('#control_result_done').show();
	
	//$('#control_testing_form').submit();
}

function toggle_form(form_id, checkbox_obj)
{
	if(checkbox_obj.checked == false)
	{
		$('#'+form_id+' :input').attr('disabled', 'disabled');
		checkbox_obj.disabled=false;
	}
	else
	{
		$('#'+form_id+' :input').removeAttr('disabled');
		checkbox_obj.disabled=false;
	}
}

function submit_forms(specimen_id)
{
	var user_id = <?php echo $_SESSION['user_id']; ?>;
	var p_id;
	$.ajax({
		type : 'POST',
		url : 'ajax/specimentopatient.php',
		data: "sid="+specimen_id,
		success : function (data) {
			p_id= data;
			var form_id_csv = $('#form_id_list').attr("value");
			var form_id_list = form_id_csv.split(",");
			var resultAvailable = 0;
			for(var i = 0; i < form_id_list.length; i++)
			{
				if(!$('#'+form_id_list[i]+'_skip').is(':checked'))
				{
					resultAvailable++;
				}
			}

			//alert(form_id_list.length + " " + resultAvailable);
			if(resultAvailable>1 && resultAvailable == form_id_list.length){
				alert("Enter at least one result to submit ");
				return;
			}

			$('.result_cancel_link').hide();
			$('.result_progress_spinner').show();
			//var target_div_id = "fetched_specimen";
			var target_div_id = "result_form_pane_"+specimen_id;
			var count = 0;
			for(var i = 0; i < form_id_list.length; i++)
			{
				
					if($('#'+form_id_list[i]+'_skip').is(':checked'))
					{
						var params = $('#'+form_id_list[i]).formSerialize();
						
						 $.ajax({
							type: "POST",
							url: "ajax/result_add.php",
							data: params,
							success: function(msg) {
								$("#"+target_div_id).html(msg);
							}
						}); 
					} else {
						count++;
						if(form_id_list.length == count){
							$('.result_cancel_link').show();
							$('.result_progress_spinner').hide();
							alert("Enter the test result to save by enabling the checkbox");
							return;
						}
						continue;
					}
			}
			var data_string = "user_id="+user_id+"&p_id="+p_id+"&log_type=RESULT";
			$.ajax({
				type : 'POST',
				url : 'ajax/addUserLog.php',
				data: data_string
			});	
			$('.result_progress_spinner').hide();
		}
	});

}

function get_batch_form()
{
	$('#batch_result_error').hide();
	tableml = "";
	var test_type_id = $('#batch_test_type').attr("value");
	var date_to_array=$('#yyyy_to').attr("value")+"-"+$('#mm_to').attr("value")+"-"+$('#dd_to').attr("value");
	var date_from_array=$('#yyyy_from').attr("value")+"-"+$('#mm_from').attr("value")+"-"+$('#dd_from').attr("value");
	var table_id = 'batch_result_table';
	if(test_type_id == "")
	{	
		$('#batch_result_error').show();
		$('#batch_form_div').html("");
		return;
	}
	$('#batch_progress_form').show();
	$('#batch_form_div').load(
		"ajax/batch_results_form_fetch.php", 
		{ 
			t_type: test_type_id,
			date_to:date_to_array,
			date_from:date_from_array
		}
		,
		function (){
			<?php
			//Disabled table sorting, as batch entry forms are now aligned with worksheets
			//$('#'+table_id).tablesorter();
			?>
		}
	);
	$.ajax({
		type: "GET",
		url: "ajax/batch_results_form_row.php",
		data: "t_type="+test_type_id+"date_to="+date_to_array+"date_from="+date_from_array, 
		success : function(msg) {
            tableml = msg;
			$('#batch_progress_form').hide();
		}
	});
}

function get_verification_form()
{
	$('#verify_result_error').hide();
	var test_type_id = $('#verify_test_type').attr("value");
	if(test_type_id == "")
	{	
		$('#verify_result_error').show();
		return;
	}
	$('#verify_progress_form').show();
	$('#verify_results_form').submit();
}

function get_worksheet()
{
	$('#worksheet_error').hide();
	var num_rows = $('#num_rows').attr("value");
	if(isNaN(num_rows))
	{
		$('#num_rows').attr("value", "10");
	}
	var worksheet_id = $('#worksheet_custom_type').attr("value")
	var test_type_id = $('#worksheet_test_type').attr("value");
	if(worksheet_id == "" && test_type_id == "")
	{	
		$('#worksheet_error').show();
		return;
	}
	$('#worksheet_progress_form').show();
	$('#worksheet_form').submit();
	$('#worksheet_progress_form').hide();
}

function clear_batch_table()
{
	$('#batch_form_div').html("");
}

function submit_batch_form()
{
	$('#batch_submit_progress').show();
	$('#batch_submit_button').attr("disabled", "disabled");
	$('#batch_cancel_button').hide();
	$('#batch_form').submit();
}

function add_one_batch_row()
{
	var row_count = $('#batch_result_table tr').size();
	var row_html = "<tr valign='top'><td>"+row_count+"</td>"+tableml;
	$('#batch_result_table').append(row_html);
}

function add_five_batch_rows()
{
	for(var i = 0; i < 5; i++)
		add_one_batch_row();
}

function mark_reported()
{
	$('#report_results_progress_div').show();
	$('#report_results_form').ajaxSubmit({
		success: function() {
			$('#report_results_progress_div').hide();
			$('#report_results_form_div').hide();
			$('#report_results_confirm').show();
			unreported_fetched = false;
		}
	});
}

function show_more_pnum()
{
	$(".old_pnum_records").show();
	$("#show_more_pnum_link").hide();
}

function hide_result_confirmation(specimen_id)
{
	var target_div_id = "result_form_pane_"+specimen_id;
	$("#"+target_div_id).html("");
}
function update_numeric_remarks(test_type_id, count, patient_age, patient_sex)
{
	
 <?php # See ajax/specimen_form_fetch.php for field names ?>
	 var values_csv = "";
	 var remarks_input_id = "test_"+test_type_id+"_comments";
	 for(var i = 0; i < count; i++)
	 {
	 var input_id = "measure_"+test_type_id+"_"+i;
	 values_csv += $('#'+input_id).attr("value")+"_";
	 }
	 var url_string = "ajax/fetch_remarks.php";
	values_csv = encodeURIComponent(values_csv);
	var data_string = "lid=<?php echo $_SESSION['lab_config_id']; ?>&ttype="+test_type_id+"&values_csv="+values_csv+"&patient_age="+patient_age+"&patient_sex"+patient_sex;
	 $.ajax({
	 type: "POST",
		 url: url_string,
		 data: data_string,
		 success: function(msg) {
		$("#"+remarks_input_id).attr("value", msg)
		 }
	 });

}


function update_remarks(test_type_id, count, patient_age, patient_sex)
{
	 <?php # See ajax/specimen_form_fetch.php for field names ?>
	 var values_csv = "";
	 var remarks_input_id = "test_"+test_type_id+"_comments";
	 for(var i = 0; i < count; i++)
	 {
	 var input_id = "measure_"+test_type_id+"_"+i;
	 values_csv += $('#'+input_id).attr("value")+"_";
	 }
	 var url_string = "ajax/fetch_remarks.php";
	values_csv = encodeURIComponent(values_csv);
	var data_string = "lid=<?php echo $_SESSION['lab_config_id']; ?>&ttype="+test_type_id+"&values_csv="+values_csv+"&patient_age="+patient_age+"&patient_sex="+patient_sex;
	// var data_string = "lid=<?php echo $_SESSION['lab_config_id']; ?>&ttype="+test_type_id+"&values_csv="+values_csv;
	 $.ajax({
	 type: "POST",
		 url: url_string,
		 data: data_string,
		 success: function(msg) {
		$("#"+remarks_input_id).attr("value", msg)
		 }
	 });
}

function hideCondition(p_attrib)
{
	if(parseInt(p_attrib)==1)
		$('#h_attrib').show();
	else
		$('#h_attrib').hide();
}
</script>
<div class="results-container">
  <!-- Left Navigation Sidebar -->
  <div class="results-sidebar">
    <?php if($user_level != $LIS_VERIFIER){ ?>
      <a href="javascript:right_load('specimen_results');" title="Enter Test Results for a Single Specimen" class="menu_option" id="specimen_results_menu">
        <?php echo LangUtil::$pageTerms['MENU_SINGLESPECIMEN']; ?>
      </a>
      <a href="javascript:right_load('batch_results');" title="Enter Test Results for a Batch of Specimens" class="menu_option" id="batch_results_menu">
        <?php echo LangUtil::$pageTerms['MENU_BATCHRESULTS']; ?>
      </a>
    <?php } ?>
    
    <a href="javascript:right_load('verify_results');" title="Verify Test Results" class="menu_option" id="verify_results_menu">
      <?php echo LangUtil::$pageTerms['MENU_VERIFYRESULTS']; ?>
    </a>
    
    <?php if($SHOW_REPORT_RESULTS === true) { ?>
      <a href="javascript:right_load('report_results');" title="Mark Test Results as Reported to Patient/Doctor" class="menu_option" id="report_results_menu">
        <?php echo LangUtil::$pageTerms['MENU_REPORTRESULTS']; ?>
      </a>
    <?php } ?>

    <a href="javascript:right_load('worksheet_div');" title="Generate worksheet with a list of pending specimens" class="menu_option" id="worksheet_div_menu">
      <?php echo LangUtil::$pageTerms['MENU_WORKSHEET']; ?>
    </a>
    
    <a href="javascript:right_load('labsection_div');" title="Enter Results by Lab Sections" class="menu_option" id="labsection_div_menu">
      <?php echo LangUtil::$pageTerms['MENU_LABSECTION']; ?>
    </a>

    <div id="worksheet_link"></div>
  </div>

  <!-- Right Main Content Area -->
  <div class="results-main-content">
    
    <!-- Worksheet Results Pane -->
    <div id="worksheet_results" class="results_subdiv card-pane" style="display:none;">
      <h3>Worksheet Results</h3>
      <form name="fetch_worksheet" id="fetch_worksheet" class="form-grid-inline">
        <label for="worksheet_num">Worksheet#</label>
        <input type="text" name="worksheet_num" id="worksheet_num" />
        <button type="button" class="btn-primary" onclick="fetch_worksheets();">Fetch</button>
      </form>
      <div id="worksheet"></div>
    </div>

    <!-- Single Specimen Entry Pane -->
    <div id="specimen_results" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$pageTerms['MENU_SINGLESPECIMEN']; ?></h3>
      <form name="fetch_specimen_form" id="fetch_specimen_form">
        <div class="form-grid-inline" style="margin-bottom: 1rem;">
          <select name="resultfetch_attrib" id="resultfetch_attrib" onchange="javascript:hideCondition(this.value);">
            <?php
              $hide_patient_name = true;
              if($_SESSION['user_level'] == $LIS_TECH_SHOWPNAME) {
                $hide_patient_name = false;
              }
              $page_elems->getPatientSearchAttribSelect($hide_patient_name);
              if($_SESSION['s_addl'] != 0) {
            ?>
              <option value='5'><?php echo LangUtil::$generalTerms['SPECIMEN_ID']; ?></option>
            <?php } ?>
          </select>

          <select name="h_attrib" id="h_attrib">
            <?php $page_elems->getPatientSearchCondition(); ?>
          </select>

          <input type="text" name="specimen_id" id="specimen_id" placeholder="Enter ID or search value..." />
        </div>

        <!-- RESTORED: Lab Section selector expected by fetch_specimen() JS -->
        <div class="form-grid" style="margin-bottom: 1.25rem;">
          <label for="cat_code_labsection_specimen"><?php echo LangUtil::$generalTerms['LAB_SECTION']; ?></label>
          <select name="cat_code_labsection_specimen" id="cat_code_labsection_specimen">
            <option value="0">ALL</option>
            <?php $page_elems->getTestCategorySelect(); ?>
          </select>
        </div>

        <div class="form-grid-inline">
          <button type="button" id="fetch_specimen_button" class="btn-primary" onclick="fetch_specimen();">
            <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
          </button>
          <span id="fetch_progress_bar" class="spinner-wrapper" style="display:none;">
            <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SEARCHING']); ?>
          </span>
        </div>
      </form>

      <div id="fetched_patient_entry"></div>
      <div id="fetched_specimen">
        <?php if(isset($_REQUEST['ajax_response'])) echo $_REQUEST['ajax_response']; ?>
      </div>
    </div>

    <!-- Import Results Pane -->
    <div id="import_results" class="results_subdiv card-pane" style="display:none;">
      <h3>Import Results</h3>
      <form name="form_import" id="form_import" action="" method="POST" enctype="multipart/form-data" class="form-grid">
        <label for="mc_type">Machine Type</label>
        <input type="text" name="mc_type" id="mc_type" />

        <label for="file_path">File</label>
        <input type="file" name="file_path" id="file_path" />

        <div></div>
        <div>
          <button type="button" name="submit_import" class="btn-primary">Import Results</button>
        </div>
      </form>
    </div>

    <!-- Batch Results Pane -->
    <div id="batch_results" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$pageTerms['MENU_BATCHRESULTS']; ?></h3>
      
      <div class="form-grid" style="margin-bottom: 1.5rem;">
        <label for="batch_test_type"><?php echo LangUtil::$generalTerms['TEST_TYPE']; ?></label>
        <select id="batch_test_type">
          <option value=""><?php echo LangUtil::$generalTerms['SELECT_ONE']; ?>..</option>
          <?php $page_elems->getTestTypesSelect($_SESSION['lab_config_id']); ?>
        </select>

        <label><?php echo LangUtil::$generalTerms['FROM_DATE']; ?></label>
        <div>
          <?php
            $today = date("Y-m-d");
            $today_array = explode("-", $today);
            $monthago_date = date("Y-m-d", strtotime(date("Y-m-d", strtotime($today)) . " -270 days"));
            $monthago_array = explode("-", $monthago_date);
            $name_list = array("yyyy_from", "mm_from", "dd_from");
            $id_list = array("yyyy_from", "mm_from", "dd_from");
            $value_list = $monthago_array;
            $page_elems->getDatePicker($name_list, $id_list, $value_list);
          ?>
        </div>

        <label><?php echo LangUtil::$generalTerms['TO_DATE']; ?></label>
        <div>
          <?php
            $name_list = array("yyyy_to", "mm_to", "dd_to");
            $id_list = array("yyyy_to", "mm_to", "dd_to");
            $value_list = $today_array;
            $page_elems->getDatePicker($name_list, $id_list, $value_list);
          ?>
        </div>

        <div></div>
        <div class="form-grid-inline">
          <button type="button" class="btn-primary" onclick="javascript:get_batch_form();">
            <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
          </button>
          <span id="batch_progress_form" class="spinner-wrapper" style="display:none">
            <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_FETCHING']); ?>
          </span>
        </div>
      </div>

      <span id="batch_result_error" class="error_string" style="display:none;">
        <?php echo LangUtil::$generalTerms['MSG_SELECT_TTYPE']; ?>
      </span>

      <div id="batch_form_div"></div>
	  <p style="font-size: 0.8125rem; color: #6b7280; margin-bottom: 1rem;">
    <strong>Tip:</strong> If you only see Test Name, Results, and Skip Option, ask your admin to adjust Worksheet Configuration.
  </p>
    </div>
	

    <!-- Verify Results Pane -->
    <div id="verify_results" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$pageTerms['MENU_VERIFYRESULTS']; ?></h3>
      <form name="verify_results_form" id="verify_results_form" action="results_verify.php" method="post">
        <div class="form-grid-inline">
          <label for="verify_test_type" style="width: auto; font-weight: 500; min-width: 80px;">
            <?php echo LangUtil::$generalTerms['TEST_TYPE']; ?>
          </label>
          <select id="verify_test_type" name="t_type">
            <option value=""><?php echo LangUtil::$generalTerms['SELECT_ONE']; ?>..</option>
            <?php $page_elems->getTestTypesSelect($_SESSION['lab_config_id']); ?>
          </select>
          <button type="button" class="btn-primary" onclick="javascript:get_verification_form();">
            <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
          </button>
          <span id="verify_progress_form" class="spinner-wrapper" style="display:none">
            <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_FETCHING']); ?>
          </span>
        </div>

        <span id="verify_result_error" class="error_string" style="display:none;">
          <?php echo LangUtil::$generalTerms['MSG_SELECT_TTYPE']; ?>
        </span>
      </form>

      <div id="verify_form_div"></div>
    </div>

    <!-- Control Testing Pane -->
    <div id="control_testing" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$generalTerms['CONTROL_TESTING_RESULTS']; ?></h3>
      <form name="control_testing_form" id="control_testing_form" action="control_testing_entry.php" method="post" class="form-grid">
        <label for="verify_test_type_control"><?php echo LangUtil::$generalTerms['TEST_TYPE']; ?></label>
        <div>
          <select id="verify_test_type_control" name="t_type">
            <option value=""><?php echo LangUtil::$generalTerms['SELECT_ONE']; ?>..</option>
            <?php $page_elems->getTestTypesSelect($_SESSION['lab_config_id']); ?>
          </select>
          <span id="control_testing_error" class="error_string" style="display:none;">
            <?php echo LangUtil::$generalTerms['MSG_SELECT_TTYPE']; ?>
          </span>
        </div>

        <label>Result</label>
        <div>
          <label style="display:inline; width:auto; float:none;"><input type="radio" name="controlTesting" id="controlTesting" value="Pass" checked /> Pass</label>
          &nbsp;&nbsp;
          <label style="display:inline; width:auto; float:none;"><input type="radio" name="controlTesting" id="controlTesting" value="Fail" /> Fail</label>
        </div>

        <div></div>
        <div>
          <button type="button" class="btn-primary" onclick="javascript:verify_control_selection();">
            <?php echo LangUtil::$generalTerms['CMD_SUBMIT']; ?>
          </button>
        </div>
      </form>

      <div id="control_testing_div"></div>
      <div class="clean-orange" id="control_result_done" style="display:none;"></div>
    </div>

    <!-- Worksheet Generation Pane -->
    <div id="worksheet_div" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$pageTerms['MENU_WORKSHEET']; ?></h3>
      <form name="worksheet_form" id="worksheet_form" action="worksheet.php" method="post" target="_blank" class="form-grid">
        <label for="cat_code"><?php echo LangUtil::$generalTerms['LAB_SECTION']; ?></label>
        <select name="cat_code" id="cat_code">
          <?php $page_elems->getTestCategorySelect(); ?>
        </select>

        <label for="worksheet_test_type"><?php echo LangUtil::$generalTerms['TEST_TYPE']; ?><br><small>OR</small></label>
        <select id="worksheet_test_type" name="t_type">
          <?php $page_elems->getTestTypesSelect($_SESSION['lab_config_id']); ?>
        </select>

        <label for="worksheet_custom_type"><?php echo LangUtil::$pageTerms['CUSTOM_WORKSHEET']; ?></label>
        <select id="worksheet_custom_type" name="w_type">
          <option value=""><?php echo LangUtil::$generalTerms['SELECT_ONE']; ?></option>
          <?php 
            $lab_config = LabConfig::getById($_SESSION['lab_config_id']);
            $page_elems->getCustomWorksheetSelect($lab_config); 
          ?>
        </select>

        <label><?php echo LangUtil::$pageTerms['BLANK_WORKSHEET']; ?>?</label>
        <div>
          <label style="display:inline; width:auto; float:none;"><input type="radio" name="is_blank" value="Y" /> <?php echo LangUtil::$generalTerms['YES']; ?></label>
          &nbsp;&nbsp;
          <label style="display:inline; width:auto; float:none;"><input type="radio" name="is_blank" value="N" checked /> <?php echo LangUtil::$generalTerms['NO']; ?></label>
        </div>

        <label id="num_rows_row" style="display:none;" for="num_rows"><?php echo LangUtil::$pageTerms['NUM_ROWS']; ?></label>
        <input type="text" name="num_rows" id="num_rows" value="10" />

        <div></div>
        <div class="form-grid-inline">
          <button type="button" class="btn-primary" onclick="javascript:get_worksheet();">
            <?php echo LangUtil::$generalTerms['CMD_SUBMIT']; ?>
          </button>
          <span id="worksheet_progress_form" class="spinner-wrapper" style="display:none">
            <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_FETCHING']); ?>
          </span>
          <span id="worksheet_error" class="error_string" style="display:none;">
            <?php echo LangUtil::$generalTerms['MSG_SELECT_TTYPE']; ?>
          </span>
        </div>
      </form>
    </div>

    <!-- Lab Section Pane -->
    <div id="labsection_div" class="results_subdiv card-pane" style="display:none;">
      <h3><?php echo LangUtil::$pageTerms['MENU_LABSECTION']; ?></h3>
      <form name="labsection_form" id="labsection_form" action="" class="form-grid-inline">
        <label for="cat_code_labsection" style="width: auto; font-weight: 500;"><?php echo LangUtil::$generalTerms['LAB_SECTION']; ?></label>
        <select name="cat_code_labsection" id="cat_code_labsection">
          <?php $page_elems->getTestCategorySelect(); ?>
        </select>
        <button type="button" class="btn-primary" onclick="fetch_specimen_by_lab_section()">Submit</button>

        <span id="fetch_progress_bar_labsection" class="spinner-wrapper" style="display:none;">
          <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SEARCHING']); ?>
        </span>
      </form>

      <div id="labsection_results_div" style="margin-top: 1rem;"></div>
      <div id="fetched_specimen_labsetion">
        <?php if(isset($_REQUEST['ajax_response'])) echo $_REQUEST['ajax_response']; ?>
      </div>
    </div>

    <!-- Unreported Results Pane -->
    <?php if($SHOW_REPORT_RESULTS === true) { ?>
      <div id="report_results" class="results_subdiv card-pane" style="display:none;">
        <div class="form-grid-inline" style="justify-content: space-between;">
          <h3 style="margin: 0; border: none; padding: 0;"><?php echo LangUtil::$pageTerms['MENU_REPORTRESULTS']; ?></h3>
          <span id="report_results_load_progress" class="spinner-wrapper">
            <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_FETCHING']); ?>
          </span>
        </div>
        <div id="report_results_container" style="margin-top: 1.25rem;"></div>
      </div>
    <?php } ?>

  </div>
</div>

<form id='ajax_redirect' method='post' action='results_entry.php'>
  <input type='hidden' name='sid_redirect' id='sid_redirect' value='' />
  <input type='hidden' name='ajax_response' id='ajax_response' value='' />
</form>

<form id='ajax_redirect' method='post' action='results_entry.php'>
	<input type='hidden' name='sid_redirect' id='sid_redirect' value='' />
	<input type='hidden' name='ajax_response' id='ajax_response' value='' />
</form>

<?php
$script_elems->bindEntertoClick("#specimen_id", "#fetch_specimen_button");
?>
<?php include("includes/footer.php"); ?>