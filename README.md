# DCIT 201 Assignment 2 — OOP in PHP

- **Name:** Emmanuel Boakye Sarfo
- **Student ID:** 22487957
- **Repository:** https://github.com/drnuel015/dcit201-assignment2-php-22487957

## How to Run
- Q1: `cd q1-encapsulation && php index.php`
- Q2: `cd q2-inheritance && php index.php`
- Q3: `cd q3-polymorphism && php index.php`
- Q4: `cd q4-abstraction && php index.php`

## Outputs

### Q1 Output
```text
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Average: 78.75
DCIT 201 grade: A
DCIT 203 grade: B
MATH 999 grade: N/A
Empty name rejected: Name cannot be empty.
Private $scores rejected: Cannot access private property StudentRecord::$scores
Readonly $studentId rejected: Cannot modify readonly property StudentRecord::$studentId
```

### Q2 Output
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-01-01 | Expired: yes
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2027-06-01 | Expired: no
Desk Lamp (EL-010) - GHS 180.00 | Warranty: 12 months
Pixel 9 (PH-100) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Pixel 9 (PH-100) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB
instanceof Product: bool(true)
get_parent_class: string(14) "ElectronicItem"
```

### Q3 Output
```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0242513325) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 0366 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Invalid mobile money rejected: Phone number must be 10 digits starting with 0.
```

### Q4 Output
```text
student,score
Oliver Twist,88
Mya Myles,79
Franklyn Jackson,94
Records: 3 | Generated on 2026-12-23

# Lab 1 Scores
| student | score |
| --- | --- |
| Oliver Twist | 88 |
| Mya Myles | 79 |
| Franklyn Jackson | 94 |
Records: 3 | Generated on 2026-12-23

Saved CSV: /Users/nuelsmacbookairm4/dcit201-assignment2-php-22487957/q4-abstraction/output/scores.csv
Saved MD: /Users/nuelsmacbookairm4/dcit201-assignment2-php-22487957/q4-abstraction/output/scores.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

## In Your README Answers

### Q1: Encapsulation
`private` restricts visibility so only code inside the class can access the property, while `readonly` prevents reassignment after initialization (`public readonly` allows reading from outside without modifying it). `$studentId` is `public readonly` so callers can read the ID directly while keeping it immutable, whereas `$scores` is `private` so scores must pass `addScore()` validation.

### Q2: Inheritance
`SmartPhone` can use `$this->name` because `Product` declares `$name` as `protected`, so subclasses inherit it. It cannot use `$this->sku` directly because `$sku` is `private` to `Product` (use `getSku()`). Attempting to override `getSku()` fails with:

```text
Fatal error:  Cannot override final method Product::getSku() in Command line code on line 1
```

PHP blocks this because `Product::getSku()` is marked `final`, preventing child classes from replacing it.

### Q3: Polymorphism
`checkout()` calls `$method->getFee($amount)` and `$method->getName()` on `PaymentMethod $method`, so PHP dispatches to each class's implementation at runtime without `if`, `switch`, or `instanceof`. Adding a gift voucher only requires a new `GiftVoucher implements PaymentMethod` class—`checkout()` does not need to change.

### Q4: Abstraction
`export()` is `final` so the header/rows/footer order cannot be altered, while `formatHeader()` and `formatRow()` are `abstract` so each exporter defines its own format. `Exportable` defines the interface contract, `ReportExporter` holds shared fields/template logic, and `Timestampable` provides reusable timestamping via a trait.

## AI Usage Statement
Used an AI assistant for setup guidance, explaining PHP OOP concepts and error messages, and checking outputs; I ran, verified, and reviewed the code in VS Code and Terminal.