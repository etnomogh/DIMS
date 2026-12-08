<?php
#
# Main page for patient or specimen search
#
include("redirect.php");
include("includes/header.php");
LangUtil::setPageId("search");
putUILog('search', 'X', basename($_SERVER['REQUEST_URI'], ".php"), 'X', 'X', 'X');

$lab_config_id = $_SESSION['lab_config_id'];

?>
<style type='text/css'>
  /* Container & Page Layout */
  .search-page-container {
    width: 100%;
    max-width: 1000px;
    margin: 1rem 0;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  .search-header {
    display: flex;
    font-size: 1.125rem;
    font-weight: 500;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    
    
  }

  .search-header h2 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 600;
    color: #111827;
  }

   .help-link {
  font-size: 1.2 rem;
  font-weight: 600;
  padding: 0.5rem 1rem; /* Top/Bottom Left/Right spacing */
  background-color: #f3f4f6; /* Light gray background */
  color: #1f2937;
  border-radius: 6px;
  text-decoration: none;
  transition: background-color 0.2s ease;
}

.help-link:hover {
  background-color: #e5e7eb; /* Slightly darker on hover */
}

  /* Card Layouts */
  .search-card {
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    margin-bottom: 1.5rem;
  }

  .search-card-title {
    font-size: 1.6rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 1rem;
  }

  /* Inline Form Control Alignment */
  .form-inline-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.75rem;
  }

  /* Controls & Fields */
  select,
  input[type="text"] {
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

  .btn-primary {
    height: 38px;
    padding: 0 1.25rem;
    font-size: 0.900rem;
    font-weight: 600;
    color: #ffffff;
    background-color: #345aaa;
    border: 1px solid transparent;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .btn-primary:hover {
    background-color: #4a5a85;
  }

  /* Helper Status Strings */
  .error_string {
    color: #dc2626;
    font-size: 0.875rem;
    font-weight: 500;
  }

  .spinner-wrapper {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }

  .search-results-pane {
    margin-top: 1rem;
  }
</style>
<script type='text/javascript'>
$(document).ready(function(){
	$('#specimen_search_results').css({"display":"none", "position":"relative", "left":"20px"});
	$('#patient_search_results').css({"display":"none", "position":"relative", "left":"20px"});
	$('#specimen_search_error').hide();
	$('#specimen_notfound_error').hide();
	$('#patient_search_error').hide();
	$('#patient_id').focus();
	$('#specimen_id').focus(function() { $('#patient_search_error').hide(); $('#specimen_notfound_error').hide(); });
	$('#patient_id').focus(function() { $('#specimen_search_error').hide() });
	$('#p_attrib').change(function() {
		$('#patient_id').focus();
	});
	$('#s_attrib').change(function() {
		$('#specimen_id').focus();
	});
});

function specimen_search()
{
	$('#specimen_search_error').hide();
	var specimen_id = $('#specimen_id').val();
	var search_attrib = $('#s_attrib').attr("value");
	if(specimen_id == "")
	{
		$('#specimen_search_error').show();
		$('#specimen_search_results').hide();
		return;
	}
	$('#specimen_search_spinner').show();
	var url = 'ajax/search_s.php';
	$("#specimen_search_results").load(url,
		{q: specimen_id, a: search_attrib },
		function()
		{
			$('#specimen_search_spinner').hide();
			$('#specimen_search_results').show();
		}
	);
}



function patient_search()
{
	$('#patient_search_error').hide();
	var patient_id = $('#patient_id').val();
	var search_attrib = $('#p_attrib').attr("value");
	var condition_attrib = $('#h_attrib').attr("value");
	if(patient_id == "")
	{
		$('#patient_search_error').show();
		$('#patient_search_results').hide();
		return;
	}
	$('#patient_search_spinner').show();
	var url = 'ajax/search_p_dyn.php?lab_config_id=' + <?php echo $lab_config_id ?>;
	$("#patient_search_results").load(url,
		{q: patient_id, a: search_attrib, c: condition_attrib },
		function()
		{
			$('#patient_search_spinner').hide();
			$('#patient_search_results').show();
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
<div class="search-page-container">
    <!-- Header & Page Title -->
  <div class="search-header">
    <h2><?php echo LangUtil::getTitle(); ?></h2>
    
    <a rel='facebox' href='#Search' class="help-link">Page Help</a>
  </div>

  <!-- Patient Search Section -->
  <div class="search-card">
    <div class="search-card-title"><?php echo LangUtil::$generalTerms['PATIENT']; ?></div>
    
    <div class="form-inline-row">
      <select name='p_attrib' id='p_attrib' onchange="javascript:hideCondition(this.value);">
        <?php $page_elems->getPatientSearchAttribSelect(); ?>
      </select>

      <select name='h_attrib' id='h_attrib'>
        <?php $page_elems->getPatientSearchCondition(); ?>
      </select>

      <input type="text" name="patient_id" id="patient_id" value="" size="30" placeholder="Enter patient ID or term..." />

      <button type="button" id="patient_search_button" class="btn-primary" onclick="javascript:patient_search();">
        <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
      </button>

      <span id='patient_search_spinner' class="spinner-wrapper" style='display:none'>
        <?php echo $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SEARCHING']);?>
      </span>

      <span class='error_string' id='patient_search_error' style="display:none;">
        <?php echo LangUtil::$generalTerms['MSG_REQDFIELD']; ?>
      </span>
    </div>

    <div id='patient_search_results' class="search-results-pane"></div>

  <!-- Specimen Search Section -->
  <?php if($_SESSION['s_addl'] != 0) { ?>
    <div class="search-card" id="specimen_search_card">
      <div class="search-card-title"><?php echo LangUtil::$generalTerms['SPECIMEN']; ?></div>

      <div class="form-inline-row">
        <select name='s_attrib' id='s_attrib'>
          <option value='1'><?php echo LangUtil::$generalTerms['SPECIMEN_ID']; ?></option>
        </select>

        <input type="text" name="specimen_id" id="specimen_id" value="" size="30" placeholder="Enter specimen ID..." />

        <button type="button" id="specimen_search_button" class="btn-primary" onclick="javascript:specimen_search();">
          <?php echo LangUtil::$generalTerms['CMD_SEARCH']; ?>
        </button>

        <span id='specimen_search_spinner' class="spinner-wrapper" style='display:none'>
          <?php $page_elems->getProgressSpinner(LangUtil::$generalTerms['CMD_SEARCHING']);?>
        </span>

        <span class='error_string' id='specimen_search_error' style="display:none;">
          <?php echo LangUtil::$generalTerms['MSG_REQDFIELD']; ?>
        </span>

        <span class='error_string' id='specimen_notfound_error' style="display:none;">
          <?php echo LangUtil::$generalTerms['SPECIMEN']." ".LangUtil::$generalTerms['MSG_NOTFOUND']; ?>
        </span>
      </div>

      <div id='specimen_search_results' class="search-results-pane"></div>
    </div>
  <?php } ?>

</div>

<!-- Hidden Help Modal Target for Facebox -->
<div id='Search' style='display:none;'>
  <ul>
    <?php
    if(LangUtil::$pageTerms['TIPS_SEARCH_1']!="-") {
      echo "<li>".LangUtil::$pageTerms['TIPS_SEARCH_1']."</li>";
    }
    if(LangUtil::$pageTerms['TIPS_SEARCH_2']!="-") {
      echo "<li>".LangUtil::$pageTerms['TIPS_SEARCH_2']."</li>";
    }
    if(LangUtil::$pageTerms['TIPS_SEARCH']!="-") {
      echo "<li>".LangUtil::$pageTerms['TIPS_SEARCH']."</li>";
    }
    ?>
  </ul>
</div>

<?php
$script_elems->bindEnterToClick("#specimen_id", "#specimen_search_button");
$script_elems->bindEnterToClick("#patient_id", "#patient_search_button");
?>
<?php include("includes/footer.php"); ?>
