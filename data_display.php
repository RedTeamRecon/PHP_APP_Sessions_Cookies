<?php
	// Start the session to access stored session data
	session_start();

	$stored_name = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "No Cookie Stored";
	$stored_dob = isset($_SESSION['dob']) && $_SESSION['dob'] !== "" ? $_SESSION['dob'] : "No Session Value Stored";
?>
<html>
	<head>
		<title>David Nelson Wk 5 Performance Assessment</title>
	</head>
	<body>
		<h2>Stored Data Display</h2>
		<p>
			<strong>Name (from Cookie):</strong>
			<?php echo htmlspecialchars($stored_name); ?>
		</p>
		<p>
			<strong>Date of Birth (from Session):</strong>
			<?php echo htmlspecialchars($stored_dob); ?>
		</p>
		<br>
		<a href="data_entry.php">Back to Data Entry Page</a>
	</body>
</html>