<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .card {
        border-radius: 15px;
        overflow: hidden;
        transition: 0.3s;
    }

    .card:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .card img {
        height: 200px;
        object-fit: cover;
    }

    .price {
        font-weight: bold;
        color: #888;
        text-decoration: line-through;
    }

    .final-price {
        color: green;
        font-size: 20px;
        font-weight: bold;
    }
</style>
<?php


class Product
{
    public $name;
    public $price;
    public $brand;
    public $image;
    public $description;
    public $tax = 0.1;
    public $discount;


    public function __construct($name, $price, $brand, $image, $description, $discount)
    {
        $this->name = $name;
        $this->price = $price;
        $this->brand = $brand;
        $this->image = $image;
        $this->description = $description;
        $this->discount = $discount;
    }

    public function getName()
    {
        return $this->name;
    }
    public function priceAfterDiscount()
    {
        return $this->price - ($this->price * $this->discount);
    }

    public function getFinalPrice()
    {
        $price = $this->priceAfterDiscount();
        return $price + ($price * $this->tax);
    }

    public function getProductData()
    {
        return [
            'name' => $this->name,
            'brand' => $this->brand,
            'image' => $this->image,
            'description' => $this->description,
            'price' => $this->price,
            'priceAfterDiscount' => $this->priceAfterDiscount(),
            'finalPrice' => $this->getFinalPrice()
        ];
    }
}

$p1 = new Product('laptop', 10000, 'dell', 'laptop.jpeg', 'gaming laptop', 0.3);
// echo 'Product Name : ' . $p1->getName();
// echo "</br>";
// echo 'Product Price with discount : ' . $p1->priceAfterDiscount();
// echo "</br>";
// echo 'Final Product Price : ' . $p1->getFinalPrice();
$p2 = new Product('Mouse', 500, 'Z-Dragon', 'mouse.jpeg', 'Gaming Mouse', 0.5);

$p3 = new Product('Keyboard', 700, 'hp', 'keyboard.jpeg', 'Gaming Keyboard', 0.2);

$products = [$p1->getProductData(), $p2->getProductData(), $p3->getProductData()];

// echo "
// <div class='card' style='width: 18rem;'>
// <img src='{$p1->image}' class='card-img-top'>
// <div class='card-body'>
//     <h5 class='card-title'>{$p1->name}</h5>
//     <p class='card-text'>{$p1->description}</p>
//     <p>Price: {$p1->price}</p>
//     <p>After Discount: {$p1->priceAfterDiscount()}</p>
//     <p>Final Price: {$p1->getFinalPrice()}</p>
// </div>
// </div>
// ";

echo "<div class='container mt-5'><div class='row'>";

foreach ($products as $product) {

    echo "
    <div class='col-md-4 mb-4'>
        <div class='card h-100'>
            <img src='{$product['image']}' class='card-img-top'>

            <div class='card-body'>
                <h5 class='card-title'>{$product['name']}</h5>
                <p class='card-text'>{$product['description']}</p>

                <p class='price'>Price: {$product['price']} \$</p>
                <p>After Discount: {$product['priceAfterDiscount']} \$</p>
                <p class='final-price'>Final Price: {$product['finalPrice']} \$</p>

                <button class='btn btn-primary w-100'>Buy Now</button>
            </div>
        </div>
    </div>
    ";
}

echo "</div></div>";
