<?php
	// Start the session
	session_start();

	// Initialize session entry for Date of Birth
	if (!isset($_SESSION['dob'])) {
		$_SESSION['dob'] = "";
	}

	// Load existing cookie value for Name if available
	$name_value = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "";

	// Handle form submission
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		if (isset($_POST['name'])) {
			$name_value = $_POST['name'];
			// Store Name in a cookie for 1 hour
			setcookie("user_name", $name_value, time() + 3600, "/");
		}

		if (isset($_POST['dob'])) {
			// Store Date of Birth in the session
			$_SESSION['dob'] = $_POST['dob'];
		}
	}
?>
<html>
	<head>
		<title>David Nelson Wk 5 Performance Assessment</title>
	</head>
	<body>
		<h2>Data Entry - Cookie &amp; Session Storage</h2>
		<form method="POST">
			<p>
				Name: <input type="text" name="name"
					value="<?php echo htmlspecialchars($name_value); ?>"/>
			</p>
			<p>
				Date of Birth: <input type="text" name="dob"
					value="<?php echo htmlspecialchars($_SESSION['dob']); ?>"/>
			</p>
			<input type="submit" value="Submit"/>
		</form>
		<br>
		<a href="data_display.php">Go to Data Display Page</a>
	</body>
</html>