<?php
include("header.php");
session_start();
include("connection/connection.php");

// ADD TO CART
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['qty'] += 1;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            "id" => $id,
            "qty" => 1
        ];
    }

    header("Location: cart.php");
    exit();
}

// REMOVE ITEM
if (isset($_GET['remove'])) {
    $key = $_GET['remove'];
    unset($_SESSION['cart'][$key]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    header("Location: cart.php");
    exit();
}

// UPDATE QUANTITY
if (isset($_POST['update'])) {
    $key = $_POST['key'];
    $qty = max(1, intval($_POST['qty']));
    $_SESSION['cart'][$key]['qty'] = $qty;
    header("Location: cart.php");
    exit();
}
?>

<section id="page-header">
    <h2>Your Cart</h2>
    <p><b>Check your selected products and proceed to checkout.</b></p>
</section>

<section id="cart" class="section-p1">
    <table>
        <thead>
            <tr>
                <th>Remove</th>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $key => $value) {
                    $id = $value['id'];
                    $qty = $value['qty'];

                    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();

                    if($row){
                        $subtotal = $row['price'] * $qty;
                        $total += $subtotal;
            ?>
            <tr>
                <td class="text-center">
                    <a href="cart.php?remove=<?php echo $key; ?>" class="remove-btn">
                        <i class="far fa-times-circle"></i>
                    </a>
                </td>
                <td class="text-center">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                </td>
                <td><?php echo $row['name']; ?></td>
                <td>$<?php echo number_format($row['price'], 2); ?></td>
                <td>
                    <form method="POST" action="cart.php" class="qty-form">
                        <input type="hidden" name="key" value="<?php echo $key; ?>">
                        <input type="number" name="qty" value="<?php echo $qty; ?>" min="1">
                        <button name="update">Update</button>
                    </form>
                </td>
                <td>$<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php
                    }
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>Your cart is empty.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>

<section id="cart-add" class="section-p1">
<div id="subtotal">
    <h3>Cart Totals</h3>
    <table>
        <tr>
            <td>Cart Subtotal</td>
            <td>$<?php echo number_format($total, 2); ?></td>
        </tr>
        <tr>
            <td>Shipping</td>
            <td>Free</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
        </tr>
    </table>
    <button class="normal">Proceed to Checkout</button>
</div>
</section>

<?php include("footer.php"); ?>