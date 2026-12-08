<?php
#
# Main page for adding new patient into the system
#
/*
$load_time = microtime(); 
$load_time = explode(' ',$load_time); 
$load_time = $load_time[1] + $load_time[0]; 
$page_start = $load_time; 
*/

include("redirect.php");
include("includes/header.php");

include_once("generate_customize_field_order_patient.php");
include_once("field_htmlFactory.php");
include_once("includes/field_order_update.php");

LangUtil::setPageId("new_patient");
$script_elems->enableDatePicker();
$script_elems->enableJQueryForm();
$script_elems->enableFacebox();

$lab_config = get_lab_config_by_id($_SESSION['lab_config_id']);
//$daily_num = get_daily_number(); 
$session_num = get_session_number();
$uiinfo = "qr=".$_REQUEST['n'];
putUILog('new_patient', $uiinfo, basename($_SERVER['REQUEST_URI'], ".php"), 'X', 'X', 'X');
$field_odering = field_order_update::install_first_order($lab_config, 1, $_SESSION['lab_config_id']);
?>
<script type='text/javascript'>
$(document).ready(function(){
	$('#progress_spinner').hide();
	<?
	if(isset($_REQUEST['n']))
	{
		# Prefill patient name field
		?>
		$('#name').attr("value", "<?php echo $_REQUEST['n']; ?>");
		prefetch_pname();
		<?php
	}
	if(isset($_REQUEST['jmp']))
	{
		?>
		$('#new_patient_msg').html("<center>'<?php echo $_REQUEST['n']."' - ".LangUtil::$generalTerms['PATIENT_NAME']." ".LangUtil::$generalTerms['MSG_NOTFOUND'].". ".LangUtil::$pageTerms['MSG_ADDNEWENTRY']; ?></center>");
		$('#new_patient_msg').show();
		<?php
	}
	?>
	$('#name').keydown(function() {
		prefetch_pname();
	});
	
	/* $('#custom_field_form').submit(function() { 
		// submit the form 
		$(this).ajaxSubmit({async:false}); 
		// return false to prevent normal browser submit and page navigation 
		return false; 
	}); */
});

function prefetch_pname()
{
	var name = $('#name').attr("value");
	name = name.replace(" ", "%20");
	if(name == "" || name.length < 3)
	{
		$('#patient_prompt_div').html("");
		return;
	}
	var url_string = "ajax/patient_prompt_match.php?q="+name;
	$('#patient_prompt_div').load(url_string);
}

function add_patient()
{
	var card_num = $("#card_num").attr("value");
	$('#pid2').attr("value", card_num);
	var addl_id = $("#addl_id").attr("value");
	var name = $("#name").attr("value");
	//name = name.replace(/[^a-z ]/gi,'');
	var yyyy = $("#yyyy").attr("value");
	yyyy = yyyy.replace(/[^0-9]/gi,'');
	var mm = $("#mm").attr("value");
	mm = mm.replace(/[^0-9]/gi,'');
	var dd = $("#dd").attr("value");
	dd = dd.replace(/[^0-9]/gi,'');
	var receipt_yyyy = $("#receipt_yyyy").attr("value");
	
	receipt_yyyy = receipt_yyyy.replace(/[^0-9]/gi,'');
	var receipt_mm = $("#receipt_mm").attr("value");
	receipt_mm = receipt_mm.replace(/[^0-9]/gi,'');
	var receipt_dd = $("#receipt_dd").attr("value");
	receipt_dd = receipt_dd.replace(/[^0-9]/gi,'');
	var age = $("#age").attr("value");
	var nan_flag=0;
	if((/^([>][0-9]*)$/.test(age) === true))
	{
		//this branch is for age range inputs of form greater than some number
		age = age.replace(/[^0-9]/gi,'');
	}
	else if(/^([' ']*[0-9]+[' ']*[-][' ']*[0-9]+[' ']*)$/.test(age) === true)
	{
		//this branch is for age range inputs of form start age to end end separated by a hyphen
		age_split = age.split("-")
		start_age=parseInt(age_split[0].trim());
		end_age=parseInt(age_split[1].trim());
		if(start_age<=end_age)
		{
		    age=(Math.round((start_age+end_age)/2)).toString();
		}
		else
		{
		    age=0;
		}
	}
	else if((/^([-][0-9]+)$/.test(age) === false) && (/^([0-9]*)$/.test(age) === false))
	{
		nan_flag = 1;
		age = 0;
	}

	var age_param = $('#age_param').attr("value");
	age_param = age_param.replace(/[^0-9]/gi,'');
	var sex = "";
	var pid = $('#pid').attr("value");
	for(i = 0; i < document.new_record.sex.length; i++)
	{
		if(document.new_record.sex[i].checked)
			sex = document.new_record.sex[i].value;
	}
	var email = $("#email").attr("value");
	var phone = $("#phone").attr("value");
	var error_message = "";
	var error_flag = 0;
	var partial_dob_ym = 0;
	var partial_dob_y = 0; 
	for(i = 0; i < document.new_record.sex.length; i++)
	{
		if(document.new_record.sex[i].checked)
		{
			error_flag = 2;
			break;
		}
	}
	if(error_flag == 2)
	{
		error_flag = 0;
	}
	else
	{
		//sex not checked
		error_flag = 1;
		error_message += "<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['GENDER']; ?>\n";
	}
		
	<?php $_SESSION['pid']= $lab_config->pid; ?>	
	if(card_num == "" || !card_num)
	{
		error_message += "<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['PATIENT_ID']; ?>\n";
		error_flag = 1;
	}
	if(name.trim() == "" || !name)
	{
		alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['PATIENT_NAME']; ?>");
		return;
	}
	
	//Age not given
	if(age.trim() == "")
	{
		//Check partial DoB
		var currentTime = new Date();
		if(yyyy.trim() != "" && mm.trim() != "" && dd.trim() == "")
		{
			dd = currentTime.getDate();
			if(checkDate(yyyy, mm, dd) == false)
			{
				alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['DOB']; ?>");
				return;
			}
			partial_dob_ym =  1;
			
		}
		else if(yyyy.trim() != "" && mm.trim() == "" && dd.trim() == "")
		{
			dd = currentTime.getDate();
			mm = currentTime.getMonth();
			if(checkDate(yyyy, mm, dd) == false)
			{
				alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['DOB']; ?>");
				return;
			}
			partial_dob_y =  1;
		}
		else if(yyyy.trim() == "" && mm.trim() == "" && dd.trim() == "")
		{
			error_message += "Please enter either Age or Date of Birth\n";//<br>";
			error_flag = 1;
			alert("Error: Please enter either Age or Date of Birth");
			return;
		}
		else
		{
			//Full DoB - check
			if(checkDate(yyyy, mm, dd) == false)
			{
				alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['DOB']; ?>");
				return;
			}
		}
	}
	else if (nan_flag==1)
	{
		alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['AGE']; ?>");
		return;
	}	
	if(sex == "" || !sex)
	{
		alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['GENDER']; ?>");
		return;
	}
	<?php
	if($_SESSION['dnum'] != 0)
	{
	?>
		var dnum = $("#dnum").attr("value");
		if(dnum.trim() == "" || !dnum)
		{
			alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['PATIENT_DAILYNUM']; ?>");
			return;
		}
	<?php
	}
	?>
	
	var check_url = "ajax/patient_check_surr_id.php?sur_id="+pid;
	$.ajax({ url: check_url, success: function(response){	
		<?php
		if($_SESSION['pid'] == 3 || $_SESSION['pid'] == 4)
		{
		?>		
			if(response == "1")	
			{		
				alert("<?php echo LangUtil::$generalTerms['ERROR'].": ".LangUtil::$generalTerms['TIPS_PATIENTID_EXISTS']; ?>");	
				return;		
			}
	<?php }?>	
		var data_string = "card_num="+card_num+"&addl_id="+addl_id+"&name="+name+"&yyyy="+yyyy+"&mm="+mm+"&dd="+dd+"&age="+age+"&sex="+sex+"&pd_ym="+partial_dob_ym+"&pd_y="+partial_dob_y+"&agep="+age_param+"&pid="+pid+"&receipt_yyyy="+receipt_yyyy+"&receipt_mm="+receipt_mm+"&receipt_dd="+receipt_dd;
		// alert(sex);
		if(error_flag == 0)
		{
			$("#progress_spinner").show();
			//Submit form by ajax
			$.ajax({  
				type: "POST",  
				url: "ajax/patient_add.php", 
				data: data_string,
				success: function(data) { 
					//Add custom fields
					//$('#custom_field_form').ajaxSubmit();
						
					//$('#custom_field_form').submit();
					addCustomElements();
					$("#progress_spinner").hide();
					
					/* Retrieve actual DB Key used */
					var pidStart = data.indexOf("VALUES") + 8;
					var pidEnd = data.indexOf(",",pidStart);
					var new_card_num = data.substring(pidStart,pidEnd);
					
					/* If DB key used was different from one sent, increase daily num if set in session and card_num to new DB key 
					if ( new_card_num != card_num ) {
							<?php 
								if($_SESSION['dnum'] != 0) 
								{
							?>
									dnum = parseInt(dnum) + 1;
							<?php
								}
							?>
					*/
						card_num = new_card_num;
					<?php
					if( is_numeric($_SESSION['dnum']) && $_SESSION['dnum'] != 0 ) 
					{
					?>
						window.location = "new_specimen.php?pid="+card_num+"&dnum="+dnum+"&session_num=<?php echo $session_num ?>";
					<?php
					}
					else
					{
					?>
						window.location = "new_specimen.php?pid="+card_num+"&session_num=<?php echo $session_num ?>";
					<?php
					}
					?>
				}
			});
			//Patient added
		}
		else
		{
			alert(error_message);
		}
	
		}
	});
}


function fetchPatientAjax()
{
	var card_num = $("#card_num").attr("value");
	if(card_num == "")
	{
		document.getElementById("card_num_msg").innerHTML = "";
		return;
	}
	if(isNaN(card_num))
	{
		var msg_string = "<small><font color='red'>"+"Invalid ID. Only numbers allowed.</font></small>";
		document.getElementById("card_num_msg").innerHTML = msg_string;
		return;
	}
	var url = "ajax/patient_check_id.php?card_num="+card_num;
	var xmlHttp;
	try
	{
		// Firefox, Opera 8.0+, Safari
		xmlHttp=new XMLHttpRequest();
	}
	catch (e)
	{
		// Internet Explorer
		try
		{
			xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			try
			{
				xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch (e)
			{
				alert("Your browser does not support AJAX!");
				return false;
			}
		}
	}
	xmlHttp.onreadystatechange=function()
    {
		if(xmlHttp.readyState==4)
		{
			if(xmlHttp.responseText == "0")
			{
				var msg_string = "";
				document.getElementById("card_num_msg").innerHTML = msg_string;
			}
			else
			{
				var msg_string = "<small><font color='red'>"+"ID "+card_num+" already exists</font></small>";
				document.getElementById("card_num_msg").innerHTML = msg_string;
			}
		}
	}
	xmlHttp.open("GET", url, true);
	xmlHttp.send(null);
}

function reset_new_patient()
{
	$('#new_record').resetForm();
}

function addCustomElements(){
	var myCustomName = new Array();
	var myCustomVal = new Array();
	$(".custom").each(function(){
		myCustomName.push(this.name);
	});
	
	if(myCustomName.length > 0){
		var card_num = $("#card_num").attr("value");
		var params = "pid2="+card_num+"&";
		for (var i = 0; i < myCustomName.length; i++) {
			myCustomVal.push($('[name="'+myCustomName[i]+'"]').val());
			params = params+myCustomName[i]+"="+$('[name="'+myCustomName[i]+'"]').val()+"&";
		}
		params = params.match(/(.*).$/)[1];
			
		$.ajax({
			url : "ajax/patient_add_custom?"+params,
			async: false,
			success : function(data) {
			}	
		});
	}

	
}
</script>
<p style="text-align: right;"><a rel='facebox' href='#regn_sidetip'>Page Help</a></p>
<b><?php echo LangUtil::getTitle(); ?></b>
 | <a href='find_patient.php'>&laquo; <?php echo LangUtil::$pageTerms['MSG_BACKTOLOOKUP']; ?></a>
<br><br>
<div id='new_patient_msg' class='sidetip_nopos' style='display:none;width:510px;'>
</div>
<br>
<table cellspacing='0px'>
<tr valign='top'>
<td>
<div id='patient_new'>
<div class='pretty_box' style='width:500px'>
<style>
  /* Base Container Styling */
  .new_record {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem;
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  /* Core Form Grid Layout */
  .regn_form_table {
    width: 100%;
    border-collapse: collapse;
    display: flex;
    flex-direction: column;
  }

  .regn_form_table tbody {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem 1.5rem;
    width: 100%;
  }

  /* Two-column layout on medium screens and above */
  @media (min-width: 768px) {
    .regn_form_table tbody {
      grid-template-columns: repeat(2, 1fr);
    }

    /* Force wide/long fields (like addresses or textareas) to span full width */
    .regn_form_table tr.full-width,
    .regn_form_table tr:has(textarea) {
      grid-column: span 2;
    }
  }

  /* Form Row Structure: Stacks Label on Top of Input inside each Grid Cell */
  .regn_form_table tr {
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
    background-color: #f9fafb;
    padding: 0.875rem 1rem;
    border: 1px solid #f3f4f6;
    border-radius: 0.5rem;
  }

  .regn_form_table td {
    display: block;
    padding: 0;
    width: 100%;
  }

  /* Label Styling (First Cell) */
  .regn_form_table td:first-child {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
  }

  /* Control Inputs Styling (Second Cell) */
  .new_record input[type="text"],
  .new_record input[type="date"],
  .new_record input[type="number"],
  .new_record input[type="email"],
  .new_record select,
  .new_record textarea {
    width: 100%;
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

  .new_record textarea {
    height: auto;
    min-height: 70px;
    padding: 0.5rem 0.75rem;
  }

  /* Interactive States */
  .new_record input:focus,
  .new_record select:focus,
  .new_record textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
  }
  .btn-submit {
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
  }

  .btn-submit:hover {
    background-color: #1d4ed8;
  }

  .btn-submit:active {
    background-color: #1e40af;
  }
</style>

<form name="new_record" action="add_patient.php" method="post" id="new_record" class="new_record">
  <?php # Hidden field for db key ?>
  <input type="hidden" name="card_num" id="card_num" value="<?php echo get_max_patient_id()+1; ?>" />

  <table class="regn_form_table">
    <tbody>
      <?php 
        CustomFieldOrderGeneration_Patient::init(); 
        $HTMLFactory = new field_htmlFactory(); 
        
        $fieldOrder = $field_odering->form_field_inOrder;
        $fieldOrder = explode(',', $fieldOrder);
        
        foreach($fieldOrder as $fieldName){
            $HTMLFactory->generateHTML($fieldName);
        }
      ?>
      
      <?php CustomFieldOrderGeneration_Patient::generate_patient_rdate(); ?>
    </tbody>
  </table>

  <!-- Hidden field used by add_patient() JavaScript function to pass the patient ID to the server -->
   	<input type='hidden' name='pid2' id='pid2' value='' />

<!-- Modernized Form Action Buttons -->
	<div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 1rem;">
    <button 
      type="button" 
      id="submit_button" 
      class="btn-submit" 
      onclick="add_patient();"
    >
      <?php echo LangUtil::$generalTerms['CMD_SUBMIT']; ?>
    </button>
    &nbsp;&nbsp;
    <a href='find_patient.php'><?php echo LangUtil::$generalTerms['CMD_CANCEL']; ?></a>
    &nbsp;&nbsp;
    <span id='progress_spinner' style='display:none'>
      <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SUBMITTING']); ?>
    </span>
  </div>
</form>
	

	
	<!-- <tr>
		<td></td>
		<td>
			<input type="button" id='submit_button' onclick="add_patient();" value="<?php echo LangUtil::$generalTerms['CMD_SUBMIT']; ?>" />
			&nbsp;&nbsp;
			<a href='find_patient.php'><?php echo LangUtil::$generalTerms['CMD_CANCEL']; ?></a>
			&nbsp;&nbsp;
			<span id='progress_spinner' style='display:none'>
				<?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SUBMITTING']); ?>
			</span>
		</td>
	</tr>-->
</table>

<?php 
/*
$load_time = microtime(); 
$load_time = explode(' ',$load_time); 
$load_time = $load_time[1] + $load_time[0]; 
$page_end = $load_time; 
$final_time = ($page_end - $page_start); 
$page_load_time = number_format($final_time, 4, '.', ''); 
echo("Page generated in " . $page_load_time . " seconds"); 
*/
include("includes/footer.php"); ?>