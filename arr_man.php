<?php

/*

$groceryList = array('Milk', 'Bread', 'Eggs');

$groceryList[] = 'Oranges';

//array_push($groceryList, 'Oranges');

var_dump($groceryList);

//$grocer[] = 'Oranges';

//var_dump($grocer);

*/

$productCategories = array('electric', 'non-electric', 'newtoy', 'Sports', 'Home');

$productCategories[2] = 'Kitchenware';

//var_dump($productCategories);

unset($productCategories[3]); //removes the 4th item

$productCategories[6] = 'Auto'; //adds to array but disregards the order

//var_dump($productCategories);

?>

<pre>
    <?php 
      var_dump($productCategories);  
    ?>
</pre>

