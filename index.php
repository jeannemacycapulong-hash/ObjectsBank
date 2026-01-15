<?php
include "Account.php";
include "Customer.php";

$accounts = [
    new Account("9042-101", "Savings", 18500.75),
    new Account("9042-102", "Checking", -3200.00),
    new Account("9042-103", "Payroll", 12450.50),
    new Account("9042-104", "Credit", -890.25)
];

$customer = new Customer("Angelli", "Alonzo", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Bank Accounts</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php include "header.php"; ?>

<section class="container">
    <h2>Customer Name: <strong><?php echo $customer->getFullName(); ?></strong></h2>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
            <tr>
                <td><?= $account->number ?></td>
                <td><?= $account->type ?></td>

                <?php if ($account->getBalance() >= 0): ?>
                    <td class="credit">₱<?= number_format($account->getBalance(), 2) ?></td>
                <?php else: ?>
                    <td class="overdrawn">₱<?= number_format($account->getBalance(), 2) ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</section>

<?php include "footer.php"; ?>

</body>
</html>
