<?php

$donationdate=$_GET['date'];
$quantity=$_GET['quantity'];
$groupid=$_GET['groupId'];
$donorId=$_GET['donorId'];




?>
<html>
<head>
	<title>ADD BLOOD INVENTORY</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="login-container">
		
		<h1> BLOOD INVENTORY</h1>
		
		<form action="add_blood_inv_ops.php">
			 <label>Whole Blood (In Mililitre)</label>
			 <input type="number" id="wholeblood" name="wholeblood" value="<?php echo $quantity;?>">	
			 <label for="plasma">Plasma (In Mililitre)</label>
			 <input type="number" id="plasma" name="plasma" value="0">			
			 <label for="RBC">RBC (In Mililitre)</label>
			 <input type="number" id="RBC" name="RBC" value="0">
			 <label for="platelets">Platelets (In Mililitre)</label>
			 <input type="number" id="platelets" name="platelets" value="0">
			 <label for="wbc">WBC (In Mililitre)</label>
			 <input type="number" id="wbc" name="wbc" value="0">
			 <input type="hidden" name="date" value=<?php echo $_GET['date']; ?>>
			 <input type="hidden" name="groupid" value=<?php echo $_GET['groupId']; ?>>
			 <input type="hidden" name="donorId" value=<?php echo $donorId; ?>>

			 <br><br>
			 <button type="submit">SUBMIT</button>
		</form></div>

  <script>

   const wholeblood = document.getElementById('wholeblood');
   const plasma = document.getElementById('plasma');
   const RBC = document.getElementById('RBC');
   const platelets = document.getElementById('platelets');
   const wbc = document.getElementById('wbc');

   wholeblood.addEventListener('input',() =>
   {

   		if(wholeblood.value !== ""){
   		plasma.value = 0;
   		RBC.value = 0;
   		platelets.value = 0;
   		wbc.value = 0;
   			
   		}

   });

   plasma.addEventListener('input',() =>
   {
   		if(plasma.value !== ""){
   			wholeblood.value = 0;
   		}

   });

   RBC.addEventListener('input',() =>
   {
   		if(RBC.value !== ""){
   			wholeblood.value = 0;
   		}

   });

   platelets.addEventListener('input',() =>
   {
   		if(platelets.value !== ""){
   			wholeblood.value = 0;
   		}

   });

   wbc.addEventListener('input',() =>
   {
   		if(wbc.value !== ""){
   			wholeblood.value = 0;
   		}

   });

  </script>




	</body></html>

