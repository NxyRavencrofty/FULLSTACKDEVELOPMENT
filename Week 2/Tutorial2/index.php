<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>

<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        foreach ($categories as $c) {
        echo $c . "<br>";
        }      

        $product = [
        "name" => "Wireless Mouse",
         "price" => 850,
         "stock" => 12];

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"]. "<br>";

        $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>8],
        ["id"=>104, "name"=>"Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>5],
        ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>30000, "stock"=>10]
        ];

        foreach ($products as $p) {
        echo "Name: " . $p["name"] . "<br> <br>";
        echo "Category: " . $p["category"] . "<br>";
        echo "Price: Rs. " . $p["price"] . "<br>";
        echo "Stock: " . $p["stock"]. "<br>";
        }
    ?>
</body>
</html>