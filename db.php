<?php
unset($dbfailed); // Check connection using this
// Connect with a hostname, user name, password and database name.
// Note: the database server may be configured not to need a user
// name or password.
$dbh = @mysqli_connect("localhost", "root", "bob", "worddb") or
    $dbfailed = "Cannot select database: " . mysqli_connect_error();
if(isset($dbfailed))
    die('<div class="alert alert-danger">Failed to connect to database: $dbfailed</div>\n');
?>