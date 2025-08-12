<?php
include_once 'classes.php';
include_once 'header.php';
//include_once 'db.php';

if (isset($_REQUEST["add"])) {
    $w = new word();
    // add the information to the database
    foreach ($_REQUEST as $param_name => $param_val) {
        ${$param_name}=$param_val;
        echo "$param_name = $param_val<br/>\n";
    };
    $w->add($wordS,$wordE,"Spanish",$noteS);
    $w->add($wordE,$wordS,"English",$noteE);
     
    // Close connection
    //mysqli_close($dbh);
} else {
?>

<div class="unanswered">
    <form>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="wordS">Palabra</label>
            <input type="text" class="form-control long-press" name="wordS" id="wordS" placeholder="Palabra espanol">
        </div>
        <div class="form-group col-md-8">
            <label for="noteS">Notas</label>
            <textarea class="form-control rounded-0 long-press" name="noteS" rows="4"></textarea>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="wordE">Word</label>
            <input type="text" class="form-control long-press" name="wordE" placeholder="English word">
        </div>
        <div class="form-group col-md-8">
            <label for="noteE">Notes</label>
            <textarea class="form-control rounded-0 long-press" name="noteE" rows="4"></textarea>
        </div>
    </div>
    <button type="submit" id= "add" name="add" class="btn btn-primary">Add</button>
    </form>
</div>
<script >$(function(){
	  $('.long-press').longPress();
      document.getElementById("wordS").focus();
  });</script>
<?php 
}
include_once 'footer.php';
?>