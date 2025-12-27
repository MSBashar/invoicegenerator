<!DOCTYPE html>
<html>
<head>
    <title>Create Invoice</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="actions">
            <a href="?view=list">View All Invoices</a>
        </div>
        <h1>New Invoice Generator</h1>
        <form action="/" method="POST">
             <div class="form-group">
                <label>Customer Name:</label>
                <input type="text" name="customer_name" required>
            </div>
            
            <h3>Items</h3>
            <div id="items-container">
                <div class="item-row">
                    <input type="text" name="desc[]" placeholder="Description" required style="flex: 2;">
                    <input type="number" name="qty[]" placeholder="Qty" required style="flex: 0.5;">
                    <input type="number" name="price[]" placeholder="Price" step="0.01" required style="flex: 1;">
                </div>
                <div class="item-row">
                    <input type="text" name="desc[]" placeholder="Description" style="flex: 2;">
                    <input type="number" name="qty[]" placeholder="Qty" style="flex: 0.5;">
                    <input type="number" name="price[]" placeholder="Price" step="0.01" style="flex: 1;">
                </div>
                <div class="item-row">
                    <input type="text" name="desc[]" placeholder="Description" style="flex: 2;">
                    <input type="number" name="qty[]" placeholder="Qty" style="flex: 0.5;">
                    <input type="number" name="price[]" placeholder="Price" step="0.01" style="flex: 1;">
                </div>
            </div>

            <div class="form-group">
                <label>Tax Rate (%):</label>
                <input type="number" name="tax_rate" value="10" style="width: 100px;">
            </div>

            <button type="submit">Generate Invoice</button>
        </form>
    </div>
</body>
</html>