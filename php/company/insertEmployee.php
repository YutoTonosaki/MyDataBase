<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Register Employee</title>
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
		$sql = "INSERT INTO Employee (SSN, FName, Minit, LName, BDate, Address, Salary, Bonus, Email, Gender, DNumber) 
				VALUES (:ssn, :fname, :minit, :lname, :bdate, :address, :salary, :bonus, :email, :gender, :dnumber);";
		
		$stmnt = $conn->prepare($sql);

		// Handle optional fields gracefully as NULL if empty
		$minit = !empty($_POST['minit']) ? $_POST['minit'] : null;
		$bonus = (!empty($_POST['bonus']) || $_POST['bonus'] === '0') ? $_POST['bonus'] : null;
		$email = !empty($_POST['email']) ? $_POST['email'] : null;
		$gender = (isset($_POST['gender']) && $_POST['gender'] !== '') ? $_POST['gender'] : null;
		$dnumber = !empty($_POST['dnumber']) ? $_POST['dnumber'] : null;

		$stmnt->bindParam(':ssn', $_POST['ssn']);
		$stmnt->bindParam(':fname', $_POST['fname']);
		$stmnt->bindParam(':minit', $minit);
		$stmnt->bindParam(':lname', $_POST['lname']);
		$stmnt->bindParam(':bdate', $_POST['bdate']);
		$stmnt->bindParam(':address', $_POST['address']);
		$stmnt->bindParam(':salary', $_POST['salary']);
		$stmnt->bindParam(':bonus', $bonus);
		$stmnt->bindParam(':email', $email);
		$stmnt->bindParam(':gender', $gender);
		$stmnt->bindParam(':dnumber', $dnumber);

		$stmnt->execute();
		echo "<p style='color:green'>Employee Inserted Successfully</p>";
	} catch (PDOException $err) {
		echo "<p style='color:red'>Employee Insertion Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<a href='../../companyInsert.html'>Insert More Values</a> <br />";
	echo "<a href='../../companyIndex.html'>Back to CompanyDB Homepage</a>";
	?>

</body>

</html>
