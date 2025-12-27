<?php
// Invoice.php

class Invoice {
    private $id;
    private $date;
    private $customerName;
    private $items = [];
    private $taxRate = 0;
    
    public function __construct() {
        // Generate a unique ID and set current date
        $this->id = uniqid(); 
        $this->date = date('Y-m-d H:i:s');
    }

    public function getId() { return $this->id; }
    public function getDate() { return $this->date; }

    public function setCustomer($name) {
        $this->customerName = $name;
    }
    public function getCustomer() { return $this->customerName; }

    public function addItem($description, $quantity, $price) {
        $this->items[] = [
            'desc' => $description,
            'qty' => (int)$quantity,
            'price' => (float)$price,
            'total' => (int)$quantity * (float)$price
        ];
    }
    public function getItems() { return $this->items; }

    public function setTaxRate($rate) {
        $this->taxRate = (float)$rate;
    }
    public function getTaxRate() { return $this->taxRate; }

    public function getSubtotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item['total'];
        }
        return $sum;
    }

    public function getTaxAmount() {
        return $this->getSubtotal() * ($this->taxRate / 100);
    }

    public function getGrandTotal() {
        return $this->getSubtotal() + $this->getTaxAmount();
    }

    // Convert Object to Array for JSON storage
    public function toArray() {
        return [
            'id' => $this->id,
            'date' => $this->date,
            'customerName' => $this->customerName,
            'items' => $this->items,
            'taxRate' => $this->taxRate
        ];
    }

    // Re-create Object from Array (when reading JSON)
    public static function fromArray($data) {
        $invoice = new self();
        $invoice->id = $data['id'];
        $invoice->date = $data['date'];
        $invoice->customerName = $data['customerName'];
        $invoice->items = $data['items'];
        $invoice->taxRate = $data['taxRate'];
        return $invoice;
    }
}