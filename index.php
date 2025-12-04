<?php
	$user = "Chleo"; // You can change this to any name
	$pagbati = "Hello, " . $user . "!";

	$offer = ["Marshmallow", 3, 12, 9]; // item, quantity, regular price, discounted price

	$reg_price = $offer[1] * $offer[2]; 
	$offer_price = $offer[1] * $offer[3];
	$saving = $reg_price - $offer_price;

	$cost = $offer[2];
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/styles.css">
	<title></title>
</head>
<body>
	<h1><?= $pagbati ?></h1>
  	<p>Buy <?= $offer[1] ?> packs of <strong><?= $offer[0] ?></strong> to get them for<br> only $<?= $offer_price ?> instead of $<?= $reg_price ?>!</p>


	<?php if($user !== '') {
		echo $pagbati.' '. $user;
	} ?>

	<?php 
		$total = array();
		for ($i = 1; $i <= 15; $i++) {
		$subtotal = $cost * $i;
		$discount = ($i * 4) * $cost / 100;
		$totals[$i] = $subtotal - $discount;
	}?>

	<table>
		<tr>
			<th>PACKS</th>
			<th>PRICE</th>
		</tr>
		<?php foreach ($offer as $item) { ?>

			<tr>
				<td></td>
			</tr>
		<?php }?>
	</table>
	
	<footer>
		<?php include 'footer.php'; ?>
	</footer>
</body>
</html>