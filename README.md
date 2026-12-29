# DCIT 201 Assignment 2 - PHP

**Full name:** Cyr Xornam Awayiga  
**Student ID:** 22453450

**Public repository:** https://github.com/kcyril615-eng/dcit201-assignment2-php-22453450

## Requirements

- PHP with CLI support
- PHP 8 or newer

## How to Run

Run each question from the repository root:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 Output

```text
Student: Cyr Xornam Awayiga (22453450)
DCIT 201: added
MATH 101: added
Above 100: rejected
Duplicate: rejected
Bad format: rejected
Average: 79.25
DCIT 201 grade: A
MATH 101 grade: B+
STAT 101 grade: N/A
Empty name rejected: Name cannot be empty.
Private scores rejected: Cannot access private property StudentRecord::$scores
Student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### In your README - Question 1

The `private` modifier prevents access outside the `StudentRecord` class. It controls visibility and can still be assigned within the class through methods such as `setName()` and `addScore()`.

The `readonly` modifier prevents a property from being changed after it has been initialized. It does not make a property private. `studentId` is public and readonly so callers can read it directly but cannot change it. `$scores` is private because external code should not bypass `addScore()` validation; it is not readonly because its array contents must change as valid scores are added.

## Question 2 Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2025-12-31
Fresh Bread (FD-002) - GHS 18.50 | Expiry: 2027-06-30
HP Laptop (EL-100) - GHS 3500.00 | Warranty: 24 months
Samsung Galaxy (EL-200) - GHS 2500.00 | Warranty: 12 months | Storage: 256GB
Expired rice check: yes
Fresh bread check: no
Phone after 10% discount: Samsung Galaxy (EL-200) - GHS 2250.00 | Warranty: 12 months | Storage: 256GB
SmartPhone is a Product: yes
Parent class: ElectronicItem
```

### In your README - Question 2

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, so it is accessible to `Product` and every subclass. It cannot use `$this->sku` because `sku` is `private` in `Product`; private properties belong only to `Product`, even though subclasses can obtain the SKU through the public `getSku()` method.

Trying to override `getSku()` in `FoodItem` produces:

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
```

The method is final because `getSku()` is intended to consistently return the private SKU that only `Product` should manage.

## Question 3 Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 9012 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Mobile money phone number must be 10 digits starting with 0.
```

### In your README - Question 3

`checkout()` calls `getName()` and `getFee()` through the `PaymentMethod` interface. PHP dispatches each call to the implementation used by the actual object, so the same unchanged checkout code produces a mobile-money fee, card fee, zero cash fee or bank-transfer fee.

To support a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. The `checkout()` function would not need to change because it already accepts every interface implementation. The voucher object could simply be added to the payment array or passed directly to `checkout()`.

## Question 4 Output

```text
--- CSV ---
Name,Student ID,Score
Simpson,22453451,88
Theo,22453452,76
Erica,22453453,69
3 records | Generated on 2026-12-29
--- Markdown ---
# Lab Scores

| Name | Student ID | Score |
| --- | --- | --- |
| Simpson | 22453451 | 88 |
| Theo | 22453452 | 76 |
| Erica | 22453453 | 69 |

3 records | Generated on 2026-12-29
Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Abstract ReportExporter rejected: Cannot instantiate abstract class ReportExporter
```

The generated CSV and Markdown files are committed in the [`output/`](output/) folder.

### In your README - Question 4

`export()` is final so the overall header/row/footer export sequence cannot be changed or bypassed by subclasses. `formatHeader()` and `formatRow()` are abstract because their formatting differs: CSV uses commas and Markdown uses headings and table separators.

The interface `Exportable` defines the public capabilities that every exporter must provide: exporting rows and reporting a file extension. `ReportExporter` provides the shared export algorithm, title/date state, timestamp behavior and footer structure. It requires subclasses to implement only the differing row and header formats. The `Timestampable` trait is reusable timestamp formatting behavior and does not define an exporter itself.
