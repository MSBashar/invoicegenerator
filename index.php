<?php
// index.php

require_once 'Invoice.php';
require_once 'DataStore.php';

$store = new DataStore();
$view = $_GET['view'] ?? 'form';
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

// Handle Delete Action
if ($action === 'delete' && $id) {
    $store->deleteInvoice($id);
    header("Location: ?view=list");
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoice = new Invoice();
    $invoice->setCustomer($_POST['customer_name']);
    $invoice->setTaxRate($_POST['tax_rate']);

    if (isset($_POST['desc'])) {
        for ($i = 0; $i < count($_POST['desc']); $i++) {
            if (!empty($_POST['desc'][$i])) {
                $invoice->addItem(
                    $_POST['desc'][$i],
                    $_POST['qty'][$i],
                    $_POST['price'][$i]
                );
            }
        }
    }

    $newId = $store->saveInvoice($invoice);
    header("Location: ?view=invoice&id=" . $newId);
    exit;
}

// Prepare Data for specific views
$invoiceData = null;
if (in_array($view, ['invoice', 'receipt', 'pdf']) && $id) {
    $invoiceData = $store->getInvoice($id);
    if (!$invoiceData) {
        echo "Invoice not found.";
        exit;
    }
}

// Routing
switch ($view) {
    case 'list':
        $allInvoices = $store->getAllInvoices();
        include 'view/list_view.php';
        break;
    case 'invoice':
        include 'view/invoice_view.php';
        break;
    case 'receipt':
        include 'view/receipt_view.php';
        break;
    case 'pdf':
        include 'view/pdf_view.php';
        break;
    default:
        include 'view/form_view.php';
        break;
}