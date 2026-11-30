<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Week 2 - Advanced PHP</title>
</head>
<body>
	<h1>Week 2 - Advanced PHP</h1>
	<p>Full Stack Web Development - Week 2 Tutorial</p>
	<?php
		require_once 'functions.php';

		echo "<br><br>Exercise 1<br><br>";
		$categories = ["Laptops","Phones","Accessories","Audio"];
		// echo implode(",", $categories);
		// echo "<br><br>";
		foreach ($categories as $category) {
			echo $category . "<br>";
		};

		echo "<br><br><br>Exercise 2<br><br>";
		$product =[
			"name" => "Wireless Mouse",
			"price" => 850,
			"stock" => 12
		];
		// echo $product["name"];
		// echo "<br><br>";
		foreach ($product as $productKey => $productValue) {
			// echo $productKey . ":" . $productValue;
			echo "{$productKey}: {$productValue} 
			<br>";
		}

		echo "<br><br><br>Exercise 3<br><br>";
		$products = [
			["id"=>101, "name"=>"Wireless Mouse", "Category"=>"Accessories", "price"=>850, "stock"=>12],
			["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
			["id"=>103, "name"=>"keyboard", "category"=>"Accessories", "price"=>3500, "stock"=>20],
			["id"=>104, "name"=>"pendrive", "category"=>"Accessories", "price"=>400, "stock"=>55],
			["id"=>105, "name"=>"Wireless headphone", "category"=>"Accessories", "price"=>1200, "stock"=>9]
		];
		// print_r($products[1]["name"]);
		foreach($products as $product){
			//print_r($product);
			foreach ($product as $productKey => $productValue) {
				echo "{$productKey}: {$productValue} <br>";
			};
			echo "<br>";
		};

		echo "<br><br>Exercise 4<br><br>";
		$filteredProducts = array_filter($products,fn($value)=>$value["price"]>500);
		//print_r($filteredProducts);
		foreach($filteredProducts as $product){
			//print_r($product);
			foreach ($product as $productKey => $productValue) {
				echo "{$productKey}: {$productValue} <br>";
			};
			echo "<br>";
		};
		// $filteredProducts = array_filter($products, fn($value)=>$value["stock"]<10);
		// print_r($filteredProducts);

		echo "<br><br>Exercise 5<br><br>";
		$mappedProducts = array_map(fn($value)=>$value["name"], $products);
		//print_r($mappedProduct);
		foreach($mappedProducts as $product){
			echo "{$product}<br>";
		};

		echo "<br><br><br>Exercise 6<br><br>";
		$reducedProduct = array_reduce($products, fn($total, $value)=> $total+$value["price"]*$value["stock"], 0);
		echo $reducedProduct;

		echo "<br><br><br><br>Exercise 8<br><br>";
		$reversedProducts = array_reverse($products);
		foreach($reversedProducts as $product){
			//print_r($product);
			foreach ($product as $productKey => $productValue) {
				echo "{$productKey}: {$productValue} <br>";
			}
			echo "<br>";
		}

		echo "<br><br>Exercise 9<br><br>";
		// function formatPrice($price){
		// 	$formattedString = "Rs {$price}";
		// 	return($formattedString);
		// }

		foreach($products as $product){
			//print_r($product);
			foreach ($product as $productKey => $productValue) {
				if($productKey == "price"){
					echo "{$productKey}: ".formatPrice($productValue)."<br>";
				}
				else{
					echo "{$productKey}: {$productValue} <br>";
				}
			};
			echo "<br><br>";
		}

		echo "<br><br>Exercise 10<br><br>";
		// function getProductsUnderPrice($products, $maxPrice){
		// 	return array_filter($products, fn($product)=>$product["price"]<=$maxPrice);
		// }
		$under1000 = getProductsUnderPrice($products, 1000);
		foreach($under1000 as $product){
			//print_r($product);
			foreach ($product as $productKey => $productValue) {
				if($productKey == "price"){
					echo "{$productKey}: ".formatPrice($productValue)."<br>";
				}
				else{
					echo "{$productKey}: {$productValue} <br>";
				}
			};
			echo "<br><br>";
		}
	?>
</body>
</html>