<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Search Employees by Last Name</title>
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
		$sql = "SELECT E.*, D.DName 
				FROM Employee E 
				LEFT JOIN Department D ON E.DNumber = D.DNumber
				WHERE E.LName LIKE :ln;";
		
		$stmnt = $conn->prepare($sql);
		
		// Add wildcard % at the end to match names starting with the input
		$likeTerm = $_POST['lname'] . '%';
		$stmnt->bindParam(':ln', $likeTerm);

		$stmnt->execute();

		if ($stmnt->rowCount() > 0) {
			echo "<table>";
			echo "<tr>
					<th>SSN</th>
					<th>Name</th>
					<th>Birth Date</th>
					<th>Address</th>
					<th>Salary</th>
					<th>Bonus</th>
					<th>Email</th>
					<th>Gender</th>
					<th>Dept No</th>
					<th>Dept Name</th>
				  </tr>";

			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)) {
				// Format gender
				$genderStr = "N/A";
				if ($row['Gender'] === 0 || $row['Gender'] === '0') $genderStr = "Female";
				else if ($row['Gender'] === 1 || $row['Gender'] === '1') $genderStr = "Male";
				else if ($row['Gender'] === 2 || $row['Gender'] === '2') $genderStr = "Other";

				// Format Name
				$fullName = htmlspecialchars($row['FName']) . " " . (!empty($row['Minit']) ? htmlspecialchars($row['Minit']) . ". " : "") . htmlspecialchars($row['LName']);

				echo "<tr>";
				echo "<td>" . htmlspecialchars($row['SSN']) . "</td>";
				echo "<td>" . $fullName . "</td>";
				echo "<td>" . htmlspecialchars($row['BDate']) . "</td>";
				echo "<td>" . htmlspecialchars($row['Address']) . "</td>";
				echo "<td>$" . number_format($row['Salary'], 2) . "</td>";
				echo "<td>" . (!empty($row['Bonus']) ? "$" . number_format($row['Bonus'], 2) : "-") . "</td>";
				echo "<td>" . (!empty($row['Email']) ? htmlspecialchars($row['Email']) : "-") . "</td>";
				echo "<td>" . $genderStr . "</td>";
				echo "<td>" . (!empty($row['DNumber']) ? htmlspecialchars($row['DNumber']) : "-") . "</td>";
				echo "<td>" . (!empty($row['DName']) ? htmlspecialchars($row['DName']) : "-") . "</td>";
				echo "</tr>";
			}
			echo "</table>";
		} else {
			echo "<p>No employee records found matching your search.</p>";
		}
	} catch (PDOException $err) {
		echo "<p style='color:red'>Query Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<br /><a href='../../companySelect.html'>Search Again</a> <br />";
	echo "<a href='../../companyIndex.html'>Back to CompanyDB Homepage</a>";
	?>

</body>

</html>
