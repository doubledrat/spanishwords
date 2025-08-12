<?php
include_once 'classes.php';
include_once 'header.php';

if(isset($_POST["submit"])) {
    $w = new word();
    $lines=file($_FILES["fileToUpload"]["tmp_name"]);
    foreach($lines as $pair) {
        list($spanishW, $englishW) = explode(",", $pair);
        $spanishW=trim($spanishW);
        $englishW=trim($englishW);
        if ($spanishW != "" && $englishW != "") {
            echo "adding $spanishW = $englishW to DB<br/>\n";
            $w->add($spanishW, $englishW, "Spanish", "");
            $w->add($englishW, $spanishW, "English", "");
        }
    }
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <body>
    
    <form action="upload.php" method="post" enctype="multipart/form-data">
        Select file to upload:
        <input type="file" name="fileToUpload" id="fileToUpload">
        <input type="submit" value="Upload" name="submit">
    </form>
    
    <?php
}
include_once 'footer.php';
?>