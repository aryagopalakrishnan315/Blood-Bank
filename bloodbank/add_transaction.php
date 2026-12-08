<html>
<head>
	<title>Transaction Form</title>
	<link rel='stylesheet' href='style.css'>
</head>
 
<body>
	<div class='login-container'>
		<h1> Transaction Form for recipient id<?php echo htmlspecialchars($_GET['recipient_id']); ?></h1>
		
		<form method="get" action="">
			<label for='date'>Transaction Date</label>
			<input type='date' id='date' name='date' required>			
			<label for='quantity'>Quantity (In Millilitres)</label>
			<input type='number' id='quantity' name='quantity' required>
			
			<input type="hidden" name="recipient_id" value="<?php echo htmlspecialchars($_GET['recipient_id']); ?>">
			<input type="hidden" name="reci_request_id" value="<?php echo htmlspecialchars($_GET['reci_request_id']); ?>">
			<input type="hidden" name="group_id" value="<?php echo htmlspecialchars($_GET['group_id']); ?>">
			<input type="hidden" name="blood_type_id" value="<?php echo htmlspecialchars($_GET['blood_type_id']); ?>">

			<br><br>
			<button type='submit'>SUBMIT</button>
		</form>
	</div>
</body>
</html>

<?php
if(isset($_GET['date']) && isset($_GET['quantity'])) {
	include 'db_connect.php';

	$date = mysqli_real_escape_string($conn, $_GET['date']);
	$quantity = mysqli_real_escape_string($conn, $_GET['quantity']);
	$reci_request_id = mysqli_real_escape_string($conn, $_GET['reci_request_id']);
	$recipient_id = mysqli_real_escape_string($conn, $_GET['recipient_id']);
	$group_id = mysqli_real_escape_string($conn, $_GET['group_id']);
	$blood_type_id = mysqli_real_escape_string($conn, $_GET['blood_type_id']);

	// Insert query
	$sql = "INSERT INTO transaction (recipient_id, reci_request_id, date, blood_type_id, quantity, group_id) 
	        VALUES ($recipient_id, $reci_request_id, '$date', $blood_type_id, $quantity, $group_id)";

	// Execute the query
	$db = mysqli_query($conn, $sql);
	if(!$db) {
		echo "Error occurred: " . mysqli_error($conn);   
	} else {
		header("Location: transaction.php?group_id=" . urlencode($group_id) . "&date=" . urlencode($date) . "&quantity=" . urlencode($quantity) . "&recipient_id=" . urlencode($recipient_id) . "&reci_request_id=" . urlencode($reci_request_id));
		exit();
	}

	mysqli_close($conn);
}
?>