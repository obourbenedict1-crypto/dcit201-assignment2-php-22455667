<?php
// Name: [Your Full Name] | Student ID: 22455667 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be from 0 to 100.");
        }
        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);
        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGB} GB";
    }
}

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-01");
$food2 = new FoodItem("Milk 1L", 18.50, "FD-002", "2027-06-30");
$electronics = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);
$phone = new SmartPhone("Smartphone", 3200.00, "PH-001", 12, 256);

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronics->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-28";
echo "Rice expired? " . ($food1->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($food2->isExpired($today) ? "Yes" : "No") . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";
echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
