<?php $user = "Bruce Whayne.";

$greet = "Welcome back, " . $user;

if ($user == "") {
    $greet = $user;
}

$product = [
    'Candy Cane'
]

// $cost = 20;

//     for ($i = 1; $i <= 10; $i++) {
//         $subtotal = $cost * $i;

//         $discount = ($cost / 100) * ($i * 4);

//         $total[$i] = $subtotal - $discount; 
//     }
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
</head>
<body>
    <h1>The Candy Stall</h1>
<?php require 'includes/header.php' ?>

<p> <?= $greet ?> </p>

<h3> <?= $product[0] ?> </h3>
<table>
    <tr>
        <th>PACKS</th>
        <th>PRICES</th>
    </tr>
    <tr>
    </tr>
</table>
</body>
</html>

<?php include 'includes/footer.php' ?>