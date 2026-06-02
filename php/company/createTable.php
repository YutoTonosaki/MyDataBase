<!doctype html>
<!-- (C) Saeed Mirjalili / Adapted for CompanyDB -->
<html>

<head>
	<title>Create CompanyDB Tables</title>
	<link rel="stylesheet" href="../../css/style.css" />
</head>

<body>

	<?php
	require 'config.php';

	try {
		// Connect to the specific database
		$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		echo "<p style='color:green'>Connection to Database '$dbname' Was Successful</p>";

		// 1. Create Department Table
		$sqlDept = "CREATE TABLE IF NOT EXISTS Department (
			DNumber INT,
			DName VARCHAR(50),
			PRIMARY KEY (DNumber)
		);";
		$conn->exec($sqlDept);
		echo "<p style='color:green'>Table 'Department' created or already exists.</p>";

		// 2. Create Employee Table
		$sqlEmp = "CREATE TABLE IF NOT EXISTS Employee (
			SSN INT PRIMARY KEY,
			FName VARCHAR(15) NOT NULL,
			Minit CHAR(1) NULL,
			LName VARCHAR(20) NOT NULL,
			BDate DATE NOT NULL,
			Address VARCHAR(100) NOT NULL,
			Salary DECIMAL(10,2) NOT NULL CHECK(Salary > 0),
			Bonus DECIMAL(10,2),
			Email VARCHAR(50) UNIQUE,
			Gender SMALLINT NULL,
			DNumber INT NULL,
			FOREIGN KEY (DNumber) REFERENCES Department(DNumber)
		);";
		$conn->exec($sqlEmp);
		echo "<p style='color:green'>Table 'Employee' created or already exists.</p>";

		// 3. Create Department_Manager Table
		$sqlMgr = "CREATE TABLE IF NOT EXISTS Department_Manager (
			DNumber INT,
			ManagerSSN INT,
			Start_date DATE,
			PRIMARY KEY (DNumber),
			FOREIGN KEY (DNumber) REFERENCES Department(DNumber) ON DELETE CASCADE,
			FOREIGN KEY (ManagerSSN) REFERENCES Employee(SSN) ON DELETE CASCADE
		);";
		$conn->exec($sqlMgr);
		echo "<p style='color:green'>Table 'Department_Manager' created or already exists.</p>";

		echo "<p style='color:green; font-weight:bold;'>All tables created successfully!</p>";

	} catch (PDOException $err) {
		echo "<p style='color:red'>Table Creation Failed: " . $err->getMessage() . "</p>\r\n";
	}

	// Close connection
	unset($conn);

	echo "<br /><a href='../../companyIndex.html'>Back to the CompanyDB Homepage</a>";
	?>

</body>

</html>
