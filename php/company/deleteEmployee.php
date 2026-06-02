<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Delete Employee</title>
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
		$sql = "DELETE FROM Employee WHERE SSN = :ssn;";
		$stmnt = $conn->prepare($sql);
		$stmnt->bindParam(':ssn', $_POST['ssn']);

		$stmnt->execute();

		if ($stmnt->rowCount() > 0) {
			echo "<p style='color:green'>Employee Record Deleted Successfully</p>";
		} else {
			echo "<p style='color:orange'>No employee record found with the given SSN.</p>";
		}
	} catch (PDOException $err) {
		echo "<p style='color:red'>Deletion Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<a href='../../companyDelete.html'>Delete Another Record</a> <br />";
	echo "<a href='../../companyIndex.html'>Back to CompanyDB Homepage</a>";
	?>

</body>

</html>
