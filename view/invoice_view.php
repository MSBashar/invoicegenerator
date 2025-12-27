<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="actions no-print">
            <a href="?view=list">Back to List</a>
            <a href="?view=form">Create New</a>
            <?php if ($invoiceData !== null): ?>
            <a href="?view=receipt&id=<?php echo $invoiceData->getId(); ?>">View Receipt</a>
            <a href="?view=pdf&id=<?php echo $invoiceData->getId(); ?>">View PDF Mode</a>
            <?php endif; ?>
            <button onclick="window.print()">Print</button>
        </div>

        <?php if ($invoiceData !== null): ?>
        <header>
            <h1>INVOICE</h1>
            <p><strong>ID:</strong> #<?php echo $invoiceData->getId(); ?></p>
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($invoiceData->getCustomer()); ?></p>
            <p><strong>Date:</strong> <?php echo $invoiceData->getDate(); ?></p>
        </header>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoiceData->getItems() as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['desc']); ?></td>
                    <td class="text-right"><?php echo $item['qty']; ?></td>
                    <td class="text-right">$<?php echo number_format($item['price'], 2); ?></td>
                    <td class="text-right">$<?php echo number_format($item['total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals-box">
            <p>Subtotal: $<?php echo number_format($invoiceData->getSubtotal(), 2); ?></p>
            <p>Tax: $<?php echo number_format($invoiceData->getTaxAmount(), 2); ?></p>
            <h2>Total: $<?php echo number_format($invoiceData->getGrandTotal(), 2); ?></h2>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>