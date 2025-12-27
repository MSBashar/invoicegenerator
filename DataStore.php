<?php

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
        $invoiceObj = [];
        
        foreach ($invoices as $data) {
            $invoiceObj[] = Invoice::fromArray($data);
        }
        
        // Sort by date desc
        usort($invoiceObj, function($a, $b) {
            return strtotime($b->getDate()) - strtotime($a->getDate());
        });
        return $invoiceObj;
    }

    public function deleteInvoice($id) {
        $invoices = $this->readJson();
        if (isset($invoices[$id])) {
            unset($invoices[$id]);
            $this->writeJson($invoices);
        }
    }
}