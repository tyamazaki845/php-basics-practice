<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品価格</title>
</head>
<body>
    <?php
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.10;

$subtotal = $price * $quantity;
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount;
    echo "<div class='line'>商品名: {$product_name}</div>";
    echo "<div class='line'>単価: {$price}円</div>";
    echo "<div class='line'>数量:{$quantity}個</div>";
    echo "<div class='line'>小計:{$subtotal}円</div>";
    echo "<div class='line'>消費税（10％）:{$tax_amount}円</div>";
    echo "<div class='line'>合計金額:{$total}円</div>";
?>
    

</body>
</html>