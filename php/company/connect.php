<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Connect to CompanyDB</title>
	<link rel="stylesheet" href="../../css/style.css" />
</head>

<body>

	<?php
	require 'config.php';

	try {
		$conn = new PDO("mysql:host=$servername", $username, $password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		echo "<p style='color:green'>Connection to MySQL Server Was Successful</p>";
	} catch (PDOException $err) {
		echo "<p style='color:red'>Connection Failed: " . $err->getMessage() . "</p>\r\n";
	}

	unset($conn);

	echo "<br /><a href='../../companyIndex.html'>Back to the CompanyDB Homepage</a>";
	?>

</body>

</html>
