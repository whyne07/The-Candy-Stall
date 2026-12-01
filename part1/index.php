<?php 
// 1.	The code starts by declaring a variable to hold the visitor's username. It is called $username because a 
// variable name should always start with a dollar symbol, followed by the name that describes the type of data it holds.
$username = "Bruce Whayne.";
// 2.	A variable called $pagbati is declared to hold a greeting for the visitor. This issues the string operator to join the string Hello, and the name of the visitor.
$pagbati = "Welcome! " . $username;
// 3.	A variable called $offer is created to hold the details of an item is on special offer. Its value is an array with four elements. 
// ●	The item of offer 
// ●	the quantity they must purchase 
// ●	The normal price per pack (without discount) 
// ●	The discounted price per pack 
// The first element, which describes the item on offer, uses a string data type. the other values are integers.  
$offer = [
    'Candy Cane', 6, 20, 15,
];
// 4.	A variable called $reg_price is created its value is the cost of the items without discount. This is calculated by multiplying two of the values stored in the array: the quantity and the price. 
$reg_price = $offer[1] * $offer[2];

// 5.	A variable called $offer_price is created. It's value is the cost of the items with the discount applied. This is calculated by multiplying the quantity and the discounted price that were stored in the array. 
$offer_price = $offer[1] * $offer[3];

// 6.	A variable called $saving is created to hold the total saving for the customer. This is calculated by subtracting the value stored in the $offer_price variable (created in Step 5) from the value stored in $usual_price (created in Step 4). 
$saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href="css/styles.css">
    <title>Home</title>
</head>
<body>
    <h1>The Candy Stall</h1>
    <?php require 'includes/header.php' ?>

    <p> <?= $pagbati ?> </p>  <!--The greeting, which is the word Hello followed by the visitor's name, is written out to the page using the shorthand for the echo command. -->
    <div class = "saving">
        <p> Saves: <?= $saving ?> Php</p>
    </div>

    <p>Buy <?= $offer[1] ?>  pack of Candy Cane to get a discount of <?= $offer_price ?> Php.</p>
    
    
    <P>Discount: <?= $offer_price ?> Php <br> Original: <?= $reg_price ?> Php </P>
</body>
</html>

<?php include 'includes/footer.php' ?>