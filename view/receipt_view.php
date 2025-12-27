<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="receipt-mode">
    <div class="actions no-print">
        <a href="?view=invoice&id=<?php echo $invoiceData?->getId(); ?>">Back to Invoice</a>
        <button onclick="window.print()">Print Receipt</button>
    </div>

    <div class="container receipt-mode">
        <h2 style="text-align:center;">STORE RECEIPT</h2>
        <p style="text-align:center;">
            Invoice #: <?php echo $invoiceData ? $invoiceData->getId() : ''; ?><br>
            Customer: <?php echo htmlspecialchars($invoiceData?->getCustomer() ?? ''); ?><br>
            <?php echo date("Y-m-d H:i"); ?>
        </p>
        <hr style="border: 0; border-top: 1px dashed #000;">

        <table>
            <?php foreach ($invoiceData?->getItems() ?? [] as $item): ?>
            <tr>
                <td colspan="2"><?php echo htmlspecialchars($item['desc']); ?></td>
            </tr>
            <tr>
                <td class="text-right"><?php echo $item['qty']; ?> x <?php echo number_format($item['price'], 2); ?></td>
                <td class="text-right"><?php echo number_format($item['total'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <div class="totals-box">
            <strong>TOTAL: $<?php echo number_format($invoiceData?->getGrandTotal() ?? 0, 2); ?></strong>
        </div>
        
        <p style="text-align:center; margin-top: 20px;">Thank you for your business!</p>
    </div>
</body>
</html>