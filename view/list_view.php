<!DOCTYPE html>
<html>
<head>
    <title>Invoice History</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="actions">
            <a href="?view=form" class="btn-primary">+ Create New Invoice</a>
        </div>
        
        <h1>Invoice History</h1>
        
        <?php if (empty($allInvoices)): ?>
            <p>No invoices found.</p>
        <?php else: ?>
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allInvoices as $inv): ?>
                    <tr>
                        <td><?php echo date('M d, Y H:i', strtotime($inv->getDate())); ?></td>
                        <td><?php echo htmlspecialchars($inv->getCustomer()); ?></td>
                        <td>$<?php echo number_format($inv->getGrandTotal(), 2); ?></td>
                        <td>
                            <a href="?view=invoice&id=<?php echo $inv->getId(); ?>">View</a> | 
                            <a href="?view=receipt&id=<?php echo $inv->getId(); ?>">Receipt</a> | 
                            <a href="?action=delete&id=<?php echo $inv->getId(); ?>" 
                               onclick="return confirm('Are you sure?');" style="color:red;">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>