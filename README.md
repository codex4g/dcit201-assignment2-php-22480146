**Name:** Ntremah Prince Obeng

**Student ID:** 22480146

**Repository:** https://github.com/codex4g/dcit201-assignment2-php-22480146.git

## How to run each question

Open the terminal in the main project folder and run:

php q1-encapsulation/index.php

php q2-inheritance/index.php

php q3-polymorphism/index.php

php q4-abstraction/index.php

# Question 1 – Encapsulation

The StudentRecord class stores a student's ID, name and course scores. It validates the student ID, trims and validates names, checks course-code format and score range, and prevents duplicate course entries.

## Output

QUESTION 1: ENCAPSULATION

Student: Ama Mensah

Add DCIT 201 (82): Accepted

Add MATH 121 (76): Accepted

Add score 105: Rejected

Add duplicate DCIT 201: Rejected

Add badly formatted course: Rejected

Course count: 2

Average: 79.00

DCIT 201 grade: A

MATH 121 grade: B+

Unknown course grade: N/A

Empty name rejected: Name cannot be empty.

Outside access to private scores rejected: Cannot access private property StudentRecord::$scores

Changing readonly student ID rejected: Cannot modify readonly property StudentRecord::$studentId

### Private vs readonly

**private controls visibility:** a private property can only be accessed from within the class that declares it. This protects the scores array from direct outside changes.

**readonly controls reassignment:** after the student ID is initialised, it cannot be changed. The ID is public so outside code can read it, while readonly prevents it from being reassigned.

The student ID is public readonly because it should be visible but fixed. The scores array is private because scores should only be added through the validation method.

# Question 2 – Inheritance

Product contains the common product information. FoodItem and ElectronicItem extend Product. SmartPhone extends ElectronicItem, so it indirectly inherits from Product.

## Output

QUESTION 2: INHERITANCE

Yoghurt (FD-001) - GHS 18.50 | Expires: 2025-01-10

Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-12-31

Laptop (EL-001) - GHS 6500.00 | Warranty: 24 months

Samsung Galaxy (EL-002) - GHS 5200.00 | Warranty: 12 months | Storage: 256 GB

Yoghurt expired? Yes

Rice expired? No

Phone after 10% discount: Samsung Galaxy (EL-002) - GHS 4680.00 | Warranty: 12 months | Storage: 256 GB

SmartPhone is a Product? Yes

SmartPhone parent class: ElectronicItem

### Why SmartPhone can use $this->name but not $this->sku

name is protected in Product. Protected properties are accessible inside the class and its subclasses. sku is private, so it can only be accessed directly inside Product. A subclass can obtain the SKU through the public getSku() method.

### Why getSku() cannot be overridden

getSku() is declared final in Product. PHP does not allow a child class to override a final method. Attempting to declare the same method in FoodItem causes a fatal error similar to:

Cannot override final method Product::getSku()

# Question 3 – Polymorphism

`PaymentMethod` defines the methods that every payment class must provide. `MobileMoney`, `CardPayment`, `CashPayment` and `BankTransfer` implement that interface.

## Output

QUESTION 3: POLYMORPHISM

Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00

Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00

Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.

**The checkout() function accepts a PaymentMethod parameter**. It calls getName() and getFee() without checking the concrete class. Each object supplies its own implementation, so the same checkout function produces different results. This is polymorphism.

**To add a gift voucher**, create a GiftVoucher class that implements PaymentMethod and supplies getName() and getFee(). The existing checkout() function does not need to change.

# Question 4 – Abstraction

Exportable is an interface that specifies the export operations. ReportExporter is an abstract class that shares the common export process and uses the Timestampable trait. CsvExporter and MarkdownExporter provide their own formatting.

## Output

QUESTION 4: ABSTRACTION

CSV REPORT

Student,"Student ID",Score

"Ama Mensah",12345678,82

"Kojo Asare",23456789,76

"Esi Boateng",34567890,91

Records: 3

Generated on 2026-12-28

MARKDOWN REPORT

## DCIT 201 Lab Scores

| Student | Student ID | Score |
| --- | --- | --- |
| Ama Mensah | 12345678 | 82 |
| Kojo Asare | 23456789 | 76 |
| Esi Boateng | 34567890 | 91 |

Records: 3

Generated on 2026-12-28

Saved CSV: q4-abstraction/output/lab-scores.csv

Saved Markdown: q4-abstraction/output/lab-scores.md

Cannot instantiate abstract ReportExporter: Cannot instantiate abstract class ReportExporter

### Why export() is final while formatHeader() and formatRow() are abstract

export() is final because the overall export sequence should remain the same: create the header, process each row and add the footer. The formatting methods are abstract because CSV and Markdown need different formatting rules. Each concrete exporter must implement those methods.

### Interface vs abstract class vs trait

- **Interface:** Defines the methods a class promises to provide.
- **Abstract class:** Provides shared properties and common method implementations while requiring subclasses to implement abstract methods.
- **Trait:** Reuses methods in multiple classes without requiring inheritance. Timestampable provides the stamp() method.

## AI Tool Declaration

I used ChatGPT to help me to no know and understand some new php concepts and develop my understanding of the assignment and identify errors while working on the program.