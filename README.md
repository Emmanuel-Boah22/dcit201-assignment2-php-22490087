# DCIT201 Assignment 2 – PHP Object-Oriented Programming

## Student Information

- Full Name: Emmanuel Boah
- Student ID:22490087
- Course: DCIT201 – Object-Oriented Programming
- Repository:(https://github.com/Emmanuel-Boah22/dcit201-assignment2-php-22490087.git)

## Project Description

This repository contains my solutions to the four questions in the DCIT201 PHP assignment. The solutions demonstrate the four major principles of Object-Oriented Programming: encapsulation, inheritance, polymorphism and abstraction.

## Question 1 – Encapsulation

Folder: `q1-encapsulation`

### How to run

Open the terminal in the question folder and run:

```bash
php index.php
```

### Output

STUDENT ACADEMIC RECORD

Student ID: 12345678
Student Name: Emmanuel Boah

ADDING VALID SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORE
bool(false)

TESTING DUPLICATE COURSE
bool(false)

TESTING INVALID COURSE CODE
bool(false)

ACADEMIC PERFORMANCE
Number of Courses: 3
Average Score: 77

COURSE GRADES
DCIT 201: A
STAT 111: B+
ECON 101: C+
UGRC 150: N/A

TESTING EMPTY NAME
Error: Student name cannot be empty.

TESTING PRIVATE PROPERTY
Error: Cannot access private scores property.

TESTING READONLY STUDENT ID
Error: Cannot change readonly student ID.

### Explanation

- **Private:** The `$scores` property is private to prevent direct access or modification from outside the class. Access is controlled through methods such as `addScore()` and `getScore()`.
- **Readonly:** The `studentId` property is public readonly so it can be accessed publicly but cannot be reassigned after it has been initialized.
- **Name validation:** The `setName()` method trims whitespace and rejects an empty name.
- **Score validation:** The `addScore()` method checks course code format, score range and duplicate course codes.

## Question 2 – Inheritance

**Folder:** `q2-inheritance`

### How to run

```bash
php index.php
```

### Output

CAMPUS SHOP PRODUCTS

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-06-30
Peak Milk (FD-002) - GHS 25.00 | Expiry Date: 2027-08-15
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 12 months
Samsung Galaxy (SP-001) - GHS 4000.00 | Warranty: 24 months | Storage: 256GB

FOOD EXPIRY CHECK
Jasmine Rice expired: bool(true)
Peak Milk expired: bool(false)

SMARTPHONE DISCOUNT
Original price: GHS 4,000.00
Price after 10% discount: GHS 3,600.00
Samsung Galaxy (SP-001) - GHS 3600.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE TEST
Is SmartPhone a Product? bool(true)
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product

### Explanation

- **Why SmartPhone can access `$this->name` but not `$this->sku`:** The `$name` property is protected, so it is accessible inside the parent class and its subclasses. The `$sku` property is private, so it can only be accessed directly inside the Product class. Subclasses can retrieve it through the public `getSku()` method.
- **Overriding getSku():** The `getSku()` method is declared final in Product. Therefore, attempting to override it in FoodItem causes a PHP fatal error because final methods cannot be overridden.
- **Inheritance:** FoodItem and ElectronicItem inherit from Product. SmartPhone inherits from ElectronicItem and therefore indirectly inherits from Product.

**Note about the assignment:** The instruction to make `getSummary()` final conflicts with the requirement that FoodItem, ElectronicItem and SmartPhone override it. A final method cannot be overridden. In this implementation, `getSummary()` is non-final to allow the required subclass summaries, while `getSku()` and `getPrice()` remain final.

## Question 3 – Polymorphism

Folder: `q3-polymorphism`

### How to run

```bash
php index.php
```

### Output

ONLINE CHECKOUT SYSTEM

PAYMENT DETAILS
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL TRANSACTION FEES
Total Fees: GHS 10.50

INVALID PHONE NUMBER TEST
Error: Phone number must be 10 digits starting with 0.

### Explanation

Polymorphism allows different classes to provide their own implementations of the same interface methods.

MobileMoney, CardPayment, CashPayment and BankTransfer all implement the PaymentMethod interface. The checkout() function accepts a PaymentMethod object and calls the same methods, but each payment class calculates its fee differently.

This means checkout() does not need if statements, switch statements or instanceof checks to identify the payment type.

### Adding GiftVoucher

A GiftVoucher class can implement PaymentMethod by providing its own `getName()` and `getFee()` methods. For example, it could return a zero fee. The existing checkout() function and payment classes would not need to change.

## Question 4 – Abstraction

Folder: `q4-abstraction`

### How to run

```bash
php index.php
```

### Output

STUDENT LAB REPORT EXPORTER

CSV REPORT

Student ID,Name,Course,Score
12345678,Emmanuel,DCIT 201,85
12345679,Kwame,DCIT 201,76
12345680,Ama,DCIT 201,92
Total records: 3
Generated on 2026-12-28

MARKDOWN REPORT

# Student Lab Scores

| Student ID | Name     | Course   | Score |
| ---------- | -------- | -------- | ----- |
| 12345678   | Emmanuel | DCIT 201 | 85    |
| 12345679   | Kwame    | DCIT 201 | 76    |
| 12345680   | Ama      | DCIT 201 | 92    |

Total records: 3
Generated on 2026-12-28

FILE EXTENSIONS
CSV Extension: csv
Markdown Extension: md

SAVING REPORTS
CSV saved to: output/student-scores.csv
Markdown saved to: output/student-scores.md

ABSTRACT CLASS TEST
Error: Cannot instantiate abstract class ReportExporter.

### Explanation

- **Why export() is final:** It ensures that every exporter follows the same process of generating a header, processing rows and generating a footer.
- **Why formatHeader() and formatRow() are abstract:** Different exporters need different formatting. CSV uses commas, while Markdown uses headings and tables. Each child class must implement these methods.
- **Interface:** Defines a contract that implementing classes must follow. `Exportable` requires `export()` and `getFileExtension()`.
- **Abstract class:** Provides shared properties and functionality while requiring subclasses to implement abstract methods. `ReportExporter` provides the common export process.
- **Trait:** Provides reusable methods without requiring inheritance. `Timestampable` provides the `stamp()` method.

## Use of Artificial Intelligence (AI)

I used ChatGPT as a learning and programming assistance tool while working on this assignment. It helped me understand PHP object-oriented programming concepts, interpret the assignment requirements, develop example implementations, explain errors and review my code.

I reviewed the explanations, worked with the code in VS Code, and tested the programs using PHP from the command line. I take responsibility for understanding and verifying the submitted work.

## Conclusion

This assignment helped me understand and apply encapsulation, inheritance, polymorphism and abstraction in PHP. I also gained practical experience creating classes, interfaces, traits, validating data, handling errors and generating files.
