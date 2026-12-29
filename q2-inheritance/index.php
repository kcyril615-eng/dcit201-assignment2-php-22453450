<?php
// Name: Cyr Xornam Awayiga
// Student ID: 22453450
// Question: Q2 - Inheritance
declare(strict_types=1);

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku)
    {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        $this->price *= (100 - $percent) / 100;
    }

    protected function getSummaryDetails(): string
    {
        return '';
    }

    final public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price)
            . $this->getSummaryDetails();
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getSummaryDetails(): string
    {
        return ' | Expiry: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    protected function getSummaryDetails(): string
    {
        return ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    protected function getSummaryDetails(): string
    {
        return parent::getSummaryDetails() . ' | Storage: ' . $this->storageGb . 'GB';
    }
}

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2025-12-31');
$freshFood = new FoodItem('Fresh Bread', 18.5, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('HP Laptop', 3500.0, 'EL-100', 24);
$phone = new SmartPhone('Samsung Galaxy', 2500.0, 'EL-200', 12, 256);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo 'Expired rice check: ' . ($expiredFood->isExpired('2026-12-29') ? 'yes' : 'no') . PHP_EOL;
echo 'Fresh bread check: ' . ($freshFood->isExpired('2026-12-29') ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Parent class: ' . get_parent_class($phone) . PHP_EOL;
