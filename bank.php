<?php

include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [
    new Account("11382755", "Savings Account", 19999),
    new Account("22492163", "Checking Account", -6767),
    new Account("33503573", "Payroll Account", 9000),
    new Account("44612684", "Certificate of Deposits", 50000)
];

$customer = new Customer("Kurt John", "Cabrera", $accounts);

include 'includes/header.php';
?>

<h2><?php echo htmlspecialchars($customer->getFullName()); ?>'s Accounts</h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo htmlspecialchars($account->getAccountNumber()); ?></td>
            <td><?php echo htmlspecialchars($account->getAccountType()); ?></td>

            <?php if ($account->getBalance() >= 0): ?>
                <td class="credit">
                    ₱<?php echo number_format($account->getBalance(), 2); ?>
                </td>
            <?php else: ?>
                <td class="overdrawn">
                    ₱<?php echo number_format($account->getBalance(), 2); ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>