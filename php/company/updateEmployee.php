<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Update Employee</title>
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
		$ssn = $_POST['ssn'];
		
		// Dynamically build the UPDATE query based on what the user filled out
		$updates = [];
		$params = [':ssn' => $ssn];

		if (!empty($_POST['salary'])) {
			$updates[] = "Salary = :salary";
			$params[':salary'] = $_POST['salary'];
		}
		if (isset($_POST['bonus']) && ($_POST['bonus'] !== '')) {
			$updates[] = "Bonus = :bonus";
			$params[':bonus'] = $_POST['bonus'];
		}
		if (!empty($_POST['dnumber'])) {
			$updates[] = "DNumber = :dnumber";
			$params[':dnumber'] = $_POST['dnumber'];
		}

		if (empty($updates)) {
			echo "<p style='color:orange'>Warning: No update values were provided.</p>";
		} else {
			$sql = "UPDATE Employee SET " . implode(", ", $updates) . " WHERE SSN = :ssn;";
			$stmnt = $conn->prepare($sql);
			
			// Execute with parameters
			$stmnt->execute($params);

			// Check if a row was actually matched and updated
			if ($stmnt->rowCount() > 0) {
				echo "<p style='color:green'>Employee record updated successfully.</p>";
			} else {
				echo "<p style='color:orange'>No record was updated. (Check if the SSN exists and if the values are different from current records).</p>";
			}
		}

	} catch (PDOException $err) {
		echo "<p style='color:red'>Update Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<a href='../../companyUpdate.html'>Update Another Record</a> <br />";
	echo "<a href='../../companyIndex.html'>Back to CompanyDB Homepage</a>";
	?>

</body>

</html>
