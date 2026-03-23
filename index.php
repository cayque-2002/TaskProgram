
<div class="container mt-5">

	<?php 

		session_start();

		if (!isset($_SESSION['usuario'])) {
			header("Location: pages/login.php");
			exit;
		}

		header("Location: pages/dashboard.php");

	?>

</div>