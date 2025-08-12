<?php
include_once 'classes.php';
include_once 'header.php';
//include_once 'db.php';

if (isset($_REQUEST["search"])) {
	$editable=<<<EOS
<div class="editable">
    <form>
    <div class="form-row">
        <div class="form-group col-md-2">
            <label for="word">Word</label>
            <input type="hidden" name="id" id="id" value="%s">
            <input type="text" class="form-control long-press" name="word" id="word" value="%s">
        </div>
        <div class="form-group col-md-2">
            <label for="translation">Translation</label>
            <input type="text" class="form-control long-press" name="translation" id="translation" value="%s">
        </div>
        <div class="form-group col-md-6">
            <label for="noteS">Notes</label>
            <textarea class="form-control rounded-0 long-press" name="Notes" id="Notes" rows="4">%s</textarea>
        </div>
        <div class="form-group col-md-2">
    <button onclick="" id= "modify" name="modify" class="btn btn-primary">Modify</button>
    <button onclick="" id= "delete" name="delete" class="btn btn-primary">Delete</button>
        </div>
    </div>
    </form>
</div>
EOS;

    $w = new word();
    // add the information to the database
    foreach ($_REQUEST as $param_name => $param_val) {
        ${$param_name}=$param_val;
        //echo "$param_name = $param_val<br/>\n";
    };
    $results=$w->search($searchTerm);
    if (count($results) < 1 ) {
    	echo "<div class='error'> no results found for search string '$searchTerm'</div>\n";
    } else {
    	echo "<div class='information'>".count($results)." ".(count($results)==1 ? "result" : "results")."</div>";
	foreach ($results as $result) {
		echo sprintf($editable,$result->id, $result->word, $result->translation, $result->Notes);
	}
    }



} elseif (isset($_REQUEST["modify"])) {
    $w = new word();
    // get all the request vars
    foreach ($_REQUEST as $param_name => $param_val) {
        ${$param_name}=$param_val;
        echo "$param_name = $param_val<br/>\n";
    };
    $w->modify($id, $word, $translation, $Notes);
    echo "Modified $word<br/>\n";

    // Close connection
    //mysqli_close($dbh);

} elseif (isset($_REQUEST["delete"])) {
    $w = new word();
    // get all the request vars
    foreach ($_REQUEST as $param_name => $param_val) {
        ${$param_name}=$param_val;
        //echo "$param_name = $param_val<br/>\n";
    };
    $w->delete($id);
    echo "Deleted $word<br/>\n";

    // Close connection
    //mysqli_close($dbh);
} else {
?>

<div class="search">
    <form>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="search">Search for:</label>
            <input type="text" class="form-control long-press" name="searchTerm" id="searchTerm" placeholder="Search term" default>
        </div>
        <div class="form-group col-md-8">
        </div>
    <button type="submit" id= "search" name="search" class="btn btn-primary">search</button>
    </div>
    </form>
</div>
<script >$(function(){
	  $('.long-press').longPress();
      document.getElementById("searchTerm").focus();
  });</script>
<?php 
}
include_once 'footer.php';
?>
