<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Register Department</title>
	<link rel="stylesheet" href="../../css/style.css" />
</head>

<body>

	<?php
	require 'config.php';

	try {
		$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		echo "<p style='color:green'>Connection to Database '$dbname' Was Successful</p>";
	} catch (PDOException $err) {
		echo "<p style='color:red'>Connection Failed: " . $err->getMessage() . "</p>\r\n";
	}

	try {
		$sql = "INSERT INTO Department (DNumber, DName) VALUES (:dnum, :dnm);";
		$stmnt = $conn->prepare($sql);
		$stmnt->bindParam(':dnum', $_POST['dnumber']);
		$stmnt->bindParam(':dnm', $_POST['dname']);

		$stmnt->execute();
		echo "<p style='color:green'>Department Inserted Successfully</p>";
	} catch (PDOException $err) {
		echo "<p style='color:red'>Department Insertion Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<a href='../../companyInsert.html'>Insert More Values</a> <br />";
	echo "<a href='../../companyIndex.html'>Back to CompanyDB Homepage</a>";
	?>

</body>

</html>
