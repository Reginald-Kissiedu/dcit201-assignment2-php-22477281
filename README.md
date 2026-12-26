# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Reginald Kissiedu  
**Student ID:** 22477281  
**Repository:** https://github.com/Reginald-Kissiedu/dcit201-assignment2-php-22477281

## How to run

Requires PHP 8.1 or later. From the repository folder, go into a question folder and run `index.php`, for example:

```
cd q1-encapsulation
php index.php
```

Use `q2-inheritance`, `q3-polymorphism` or `q4-abstraction` for the other questions.

## Question 1: Encapsulation

### Output

```
ID: 22477281
Name: Reginald Kissiedu
DCIT 201 (85): added
MATH 223 (72.5): added
DCIT 203 (64): added
STAT 111 (101): rejected
DCIT 201 (90): rejected
dcit201 (50): rejected
Courses: 3
Average: 73.83
DCIT 201 score: 85
DCIT 201 grade: A
MATH 223 grade: B
DCIT 203 grade: C
UGRC 110 grade: N/A
Rejected: Name cannot be empty.
Rejected: Student ID must be exactly 8 digits.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it cannot change, even from inside the class.

`$studentId` is `public readonly` because other code needs to read it but must never change it. `$scores` is `private` because it changes as courses are added, and every change must go through the checks in `addScore()`.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,200.00, warranty 24 months, 128GB storage
FD-001 expired? No
FD-002 expired? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1,980.00, warranty 24 months, 128GB storage
Phone is a Product? Yes
SmartPhone extends ElectronicItem
ElectronicItem extends Product
```

### In your README

`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use it. `$sku` is `private`, so only code written in `Product` can use it. Subclasses read it through `getSku()`.

After adding a `getSku()` method to `FoodItem`, PHP stops with:

```
PHP Fatal error:  Cannot override final method Product::getSku() in products.php
```

This happens because `getSku()` is declared `final`, which forbids any subclass from replacing it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` only relies on the `PaymentMethod` interface. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the object that was passed in, so each object gives a different result.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

### Output

```
Student ID,Name,Score
22477281,Reginald Kissiedu,85
22000002,Ama Mensah,78
22000003,Kofi Boateng,66
Records: 3. Generated on 2026-12-26

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22477281 | Reginald Kissiedu | 85 |
| 22000002 | Ama Mensah | 78 |
| 22000003 | Kofi Boateng | 66 |

Records: 3. Generated on 2026-12-26

Saved: output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because the steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each subclass has to supply them.

The interface `Exportable` states what an exporter can do, so `saveReport()` accepts any of them. The abstract class `ReportExporter` holds the shared data and steps. The trait `Timestampable` supplies a reusable method that any class could use, without inheritance.

## Use of AI

N/A
