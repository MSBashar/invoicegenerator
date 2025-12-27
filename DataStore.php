<?php
// data.php

class DataStore {
    private $filePath = 'database/invoices.json';

    private function readJson() {
        if (!file_exists($this->filePath)) {
            return [];
        }
        $json = file_get_contents($this->filePath);
        return json_decode($json, true) ?? [];
    }

    private function writeJson($data) {
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function saveInvoice(Invoice $invoice) {
        $invoices = $this->readJson();
        // Add new invoice data
        $invoices[$invoice->getId()] = $invoice->toArray();
        $this->writeJson($invoices);
        return $invoice->getId();
    }

    public function getInvoice($id) {
        $invoices = $this->readJson();
        if (isset($invoices[$id])) {
            return Invoice::fromArray($invoices[$id]);
        }
        return null;
    }

    public function getAllInvoices() {
        $invoices = $this->readJson();
        $invoiceObjects = [];
        // Convert all arrays back to Objects
        foreach ($invoices as $data) {
            $invoiceObjects[] = Invoice::fromArray($data);
        }
        // Sort by date descending (newest first)
        usort($invoiceObjects, function($a, $b) {
            return strtotime($b->getDate()) - strtotime($a->getDate());
        });
        return $invoiceObjects;
    }

    public function deleteInvoice($id) {
        $invoices = $this->readJson();
        if (isset($invoices[$id])) {
            unset($invoices[$id]);
            $this->writeJson($invoices);
        }
    }
}