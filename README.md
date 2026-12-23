# DCIT 201 Assignment 2 — OOP in PHP

- **Name:** Emmanuel Boakye Sarfo[span_4](start_span)[span_4](end_span)
- **Student ID:** 22487957[span_5](start_span)[span_5](end_span)
- **Repository:** https://github.com/drnuel015/dcit201-assignment2-php-22487957[span_6](start_span)[span_6](end_span)

## How to Run
- Q1: `cd q1-encapsulation && php index.php`[span_7](start_span)[span_7](end_span)[span_8](start_span)[span_8](end_span)
- Q2: `cd q2-inheritance && php index.php`[span_9](start_span)[span_9](end_span)[span_10](start_span)[span_10](end_span)
- Q3: `cd q3-polymorphism && php index.php`[span_11](start_span)[span_11](end_span)[span_12](start_span)[span_12](end_span)
- Q4: `cd q4-abstraction && php index.php`[span_13](start_span)[span_13](end_span)[span_14](start_span)[span_14](end_span)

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
`private` restricts visibility so only code inside the class can access the property, while `readonly` prevents reassignment after initialization (`public readonly` allows reading from outside without modifying it)[span_15](start_span)[span_15](end_span). `$studentId` is `public readonly` so callers can read the ID directly while keeping it immutable, whereas `$scores` is `private` so scores must pass `addScore()` validation[span_16](start_span)[span_16](end_span).

### Q2: Inheritance
`SmartPhone` can use `$this->name` because `Product` declares `$name` as `protected`, so subclasses inherit it[span_17](start_span)[span_17](end_span). It cannot use `$this->sku` directly because `$sku` is `private` to `Product` (use `getSku()`)[span_18](start_span)[span_18](end_span). Attempting to override `getSku()` fails with:

```text
Fatal error:  Cannot override final method Product::getSku() in Command line code on line 1
```[span_19](start_span)[span_19](end_span)

PHP blocks this because `Product::getSku()` is marked `final`, preventing child classes from replacing it[span_20](start_span)[span_20](end_span)[span_21](start_span)[span_21](end_span).

### Q3: Polymorphism
`checkout()` calls `$method->getFee($amount)` and `$method->getName()` on `PaymentMethod $method`, so PHP dispatches to each class's implementation at runtime without `if`, `switch`, or `instanceof`[span_22](start_span)[span_22](end_span). Adding a gift voucher only requires a new `GiftVoucher implements PaymentMethod` class—`checkout()` does not need to change[span_23](start_span)[span_23](end_span).

### Q4: Abstraction
`export()` is `final` so the header/rows/footer order cannot be altered, while `formatHeader()` and `formatRow()` are `abstract` so each exporter defines its own format[span_24](start_span)[span_24](end_span). `Exportable` defines the interface contract, `ReportExporter` holds shared fields/template logic, and `Timestampable` provides reusable timestamping via a trait[span_25](start_span)[span_25](end_span).

## AI Usage Statement
Used an AI assistant for setup guidance, explaining PHP OOP concepts and error messages, and checking outputs; I ran, verified, and reviewed the code in VS Code and Terminal[span_26](start_span)[span_26](end_span)[span_27](start_span)[span_27](end_span)[span_28](start_span)[span_28](end_span).