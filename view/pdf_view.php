<!DOCTYPE html>
<html>
<head>
    <title>PDF Export</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body { background: #333; }
        .container { border: 2px solid #000; }
        h1 { color: #000; }
        th { background: #ccc; color: #000; }
    </style>
</head>
<body>
    <div class="actions no-print">
        <a href="?view=invoice&id=<?php echo $invoiceData ? $invoiceData->getId() : ''; ?>">Back to Invoice</a>
        <button onclick="window.print()">Save as PDF</button>
    </div>

    <div class="container">
        <table style="width: 100%; border: none; margin-bottom: 30px;">
            <tr>
                <td>
                    <h1>OFFICIAL INVOICE</h1>
                    <strong>Invoice #:</strong> <?php echo $invoiceData ? $invoiceData->getId() : ''; ?>
                </td>
                <td class="text-right">
                    <strong>Issued To:</strong><br>
                    <?php echo $invoiceData ? htmlspecialchars($invoiceData->getCustomer()) : ''; ?>
                </td>
            </tr>
        </table>

        <table style="border: 1px solid #000;">
            <thead>
                <tr style="background: #eee;">
                    <th>Item</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Unit Cost</th>
                    <th class="text-right">Line Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoiceData ? $invoiceData->getItems() : [] as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['desc']); ?></td>
                    <td class="text-right"><?php echo $item['qty']; ?></td>
                    <td class="text-right"><?php echo number_format($item['price'], 2); ?></td>
                    <td class="text-right"><?php echo number_format($item['total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-left: auto; width: 300px;">
            <table style="border: none;">
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">$<?php echo $invoiceData ? number_format($invoiceData->getSubtotal(), 2) : '0.00'; ?></td>
                </tr>
                <tr>
                    <td>Tax:</td>
                    <td class="text-right">$<?php echo $invoiceData ? number_format($invoiceData->getTaxAmount(), 2) : '0.00'; ?></td>
                </tr>
                <tr style="font-weight: bold; font-size: 1.2em;">
                    <td>Grand Total:</td>
                    <td class="text-right">$<?php echo $invoiceData ? number_format($invoiceData->getGrandTotal(), 2) : '0.00'; ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>