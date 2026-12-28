# DCIT 201 Assignment 2

Name: Addy Maame Ama Boakyewaa

ID: 22453702

Repo: https://github.com/addymaameama-stack/dcit201-assignment2-php-22453702

## Question 1

### How to run

1. Open the project in PhpStorm
2. Open `q1-encapsulation/Index.php`
3. Click Run at the top
4. See the output in the Run window at the bottom

### Output

```
Name: Addy Maame Ama Boakyewaa
Student ID: 22453702
Average: 0

Adding valid scores
bool(true)
bool(true)
bool(true)

Adding invalid scores
105: bool(false)
Duplicate: bool(false)
Bad code: bool(false)

Results
DCIT 201 score: 85
Courses: 3
Average: 73.83
DCIT 201 grade: A
MATH 126 grade: B
UGRC 110 grade: C
DCIT 205 grade: N/A

Testing errors
Student ID must be exactly 8 digits
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

### In your README

private means you cannot touch the property from outside the class. You have to use a method.

readonly means you can see , but you cannot change it after you create the object.

studentId is public readonly because we need to see it, but we should not change it. If we change it, the record will be
for another person.

scores is private because if it was public, anybody can just put any score. So we keep it private and use addScore to
check everything first.

### AI statement

I used Claude to help me understand the errors in my code.

## Question 2

### How to run

1. Open the project in PhpStorm
2. Open `q2-inheritance/Index.php`
3. Click Run at the top
4. See the output in the Run window at the bottom

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires: 2026-12-31
Fresh Milk 1L (FD-002) - GHS 25.00, expires: 2025-01-10
HP Laptop (EL-001) - GHS 8,500.00, warranty: 12 months
Samsung Galaxy A55 (EL-002) - GHS 4,500.00, warranty: 24 months, storage: 256GB

Expired check for 2026-08-10
bool(false)
bool(true)

After 10% discount on phone
Samsung Galaxy A55 (EL-002) - GHS 4,050.00, warranty: 24 months, storage: 256GB

Phone is a Product? bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In my README

SmartPhone can use $this->name because name is protected. Protected means the child class can use it.

It cannot use $this->sku because sku is private in Product. Private means only Product itself can use it, even the child
cannot.

I tried to override getSku() in FoodItem and I got this error:

Fatal error: Cannot override final method Product::getSku()

This happened because getSku() is final in Product. Final means no child class can change that method.

### AI statement

I used Meta AI to help me understand the questions,the errors in my code and how arrange the README.

## Question 3

### How to run

1. Open the project in PhpStorm
2. Open `q3-polymorphism/Index.php`
3. Click Run at the top
4. See the output in the Run window at the bottom

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0551234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees collected: GHS 10.50
Invalid phone number rejected: Phone number must be 10 digits starting with 0
```

### In your README

`checkout()` gives a different result for each object although its code never changes because it only calls `getName()`
and `getFee()` from the `PaymentMethod` interface.

PHP runs the version that belongs to the actual object passed in. This is polymorphism.

- MobileMoney: 1% fee
- CardPayment: 2.5% fee, shows only last 4 digits
- CashPayment: 0 fee
- BankTransfer: flat GHS 3.50 fee

So the same `checkout()` code produces different results without `if`, `switch` or `instanceof`.

To add a gift voucher, I would only add a new class `GiftVoucher implements PaymentMethod` with its own `getName()` and
`getFee()`, and add it to the array in `index.php`.

I would not change `checkout()`, the `PaymentMethod` interface, or any existing payment class.

### AI statement
I used Meta AI to help me understand how enum and interface works, also explain the errors in my code.

## Question 4

### How to run

1. Open the project in PhpStorm
2. Open `q4-abstraction/Index.php`
3. Click Run at the top
4. See the output in the Run window at the bottom

### Output

```
--- CSV (csv) ---
Name,Index,Score
Ama,101,85
Kojo,102,72
Esi,103,90
3 records. Generated on 2026-12-28

Saved to: output/scores.csv

--- Markdown (md) ---
 Lab Scores

| Name | Index | Score |
|------|-------|-------|
| Ama  |  101  |  85   |
| Kojo |  102  |  72   |
| Esi  |  103  |  90   |

3 records. Generated on 2026-12-28

Saved to: output/scores.md

Cannot instantiate abstract class ReportExporter
```

### In your README

export() is final because the steps are the same for all exporters: header, rows, footer. I don't want a child class to
change the order.

formatHeader() and formatRow() are abstract because CSV and Markdown format them in a different way. Each child class
must write its own way.

The interface Exportable is a contract. It says what methods a class must have, but it has no code.

The abstract class ReportExporter has shared code and shared properties like title and date. Child classes inherit from
it.

The trait Timestampable is for reuse. I can use the stamp() method in any class without inheritance.

## AI statement

I used Meta AI to help me understand what trait is and how it works,and also explained the errors in my code.

