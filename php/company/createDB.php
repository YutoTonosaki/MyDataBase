<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Create CompanyDB Database</title>
	<link rel="stylesheet" href="../../css/style.css" />
</head>

<body>
	<?php
	require 'config.php';

	try {
		// Connect to MySQL server
		$conn = new PDO("mysql:host=$servername", $username, $password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		echo "<p style='color:green'>Connection to MySQL Server Was Successful</p>";

		// Create database using the config variable
		$sql = "CREATE DATABASE `$dbname`;";
		$conn->exec($sql);
		echo "<p style='color:green'>Database '$dbname' Created Successfully</p>";

	} catch (PDOException $err) {
		echo "<p style='color:red'>Operation Failed: " . $err->getMessage() . "</p>";
	}

	// Close connection
	unset($conn);

	echo "<br /><a href='../../companyIndex.html'>Back to the CompanyDB Homepage</a>";
	?>
</body>

</html>
