<?php
	//exercise 9
	function formatPrice($price){
		$formattedString = "Rs {$price}";
		return($formattedString);
	}

	//exercise 10
	function getProductsUnderPrice($products, $maxPrice){
		return array_filter($products, fn($product)=>$product["price"]<=$maxPrice);
	}
?>