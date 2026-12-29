# dcit201-assignment2-php-22485603
Name: Boabeng Ophelia
Student ID: 22485603
Repository link: https://github.com/OPHYLIAA/dcit201-assignment2-php-22485603
Question 1: Encapsulation
- How to run: cd q1-encapsulation, then php index.php
- Output:
```
Name (trimmed): [Boabeng Ophelia]
Student ID: 22485603

Add DCIT 201 = 85-> true
Add MATH 122 = 72.5-> true
Add STAT 111 = 61-> true
Add DCIT 102 = 47-> true
Add DCIT 103 = 105 (above 100)-> false
Add DCIT 103 = -5 (below 0)-> false
Add DCIT 201 again (duplicate)-> false
Add dcit201 (bad format)-> false

Courses: 4
Average: 66.38

DCIT 201 grade: A
MATH 122 grade: B
STAT 111 grade: C
DCIT 102 grade: E
PHYS 101 grade: N/A

Empty name rejected: Name cannot be empty
Bad ID rejected: Student ID must be exactly 8 digits
Cannot access scores: Cannot access private property StudentRecord::$scores
Cannot change studentId: Cannot modify readonly property StudentRecord::$studentId
``` 
Answer:
- private controls who can access a property
- readonly controls whether it can change after it's first set
- $studentId is safe to show but it must never change so public readonly fits
- $scores must be validated so outside code must go through addScore(). That's why it is private

Question 2:Inheriance
- Fatal error: Cannot override final method Product::getSku() in C:\Users\PC\Documents\GitHub\dcit201-assignment2-php-22485603\q2-inheritance\FoodItem.php on line 25
- SmartPhone can use $this->name because it is protected, which means the class and its children can use it. $sku is private to Product, so children must call getSku(). And getSku() is final, so no child may override it.
- How to run: cd q2-inheritance, then php index.php
- Output:
```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00- Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 15.50- Expires: 2026-11-01
Bluetooth Speaker (EL-001) - GHS 250.00 - Warranty: 12 months
Galaxy A15 (EL-002) - GHS 2,200.00 - Warranty: 24 months - Storage: 128 GB

---Expiry check (today is 2026-12-28)---
Rice expired? no
Milk expired? yes

--- Discount of 10 percent on the phone ---
Galaxy A15 (EL-002) - GHS 1,980.00 - Warranty: 24 months - Storage: 128 GB

--- Inheritance checks ---
Phone instanceof SmartPhone:yes
Phone instanceof ElectronicItem:yes
Phone instanceof Product:yes
Parent of SmartPhone:ElectronicItem
Parent of ElectronicItem:Product
```

Question 3:Polymorphism
- checkout() calls getName() and getFee() on whatever object it receives, and each class has its own version, so the same code gives a different result for each object. For a gift voucher, you would only add one new class, GiftVoucher implements PaymentMethod. You would not change checkout() or any of the other four classes.
- How to run: cd q3-polymorphism, then php index.php
- Output:
```
Amount: GHS 200.00 - Method: Mobile Money (MTN) - Fee: GHS 2.00 - Total: GHS 202.00
Amount: GHS 200.00 - Method: Card ending1234 - Fee: GHS 5.00 - Total: GHS 205.00
Amount: GHS 200.00 - Method: Cash - Fee: GHS 0.00 - Total: GHS 200.00
Amount: GHS 200.00 - Method: Bank Transfer (GCB Bank) - Fee: GHS 3.50 - Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money number rejected: Phone number must be 10 digits starting with 0
```
Question 4: Abstraction
- How to run: cd q4-abstraction, the php index.php
- Output
```
  --- CSV ---
name,id,score
Ama Mensah,22485601,85
Kofi Boateng,22485602,72
Boabeng Ophelia,22485603,91
Total records: 3 - Generated on 2026-12-29

--- Markdown ---
# Lab Scores

| name | id | score |
| --- | --- | --- |
| Ama Mensah | 22485601 | 85 |
| Kofi Boateng | 22485602 | 72 |
| Boabeng Ophelia | 22485603 | 91 |
Total records: 3 - Generated on 2026-12-29

Saved: output/lab-scores.csv
Saved: output/lab-scores.md

Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```
Answer:
- export() is final because the order of the steps (header, then rows,then footer) must be the same for every supporter so no child class is allowed to change it
- ## Question 4: Abstraction

How to run: cd q4-abstraction, then php index.php

The exported files are saved in the q4-abstraction/output folder (lab-scores.csv and lab-scores.md).

Output:
```
(paste the contents of q4-abstraction/output.txt here)
```

Answer:

- export() is final because the order of the steps (header, then rows, then footer) must be the same for every exporter, so no child class is allowed to change it.
- formatHeader() and formatRow() are abstract because CSV and Markdown format these parts differently, so each child class must write its own version.
- The interface (Exportable) lists what every exporter must be able to do: export() and getFileExtension(). It only gives the promise, with no code.
- The abstract class (ReportExporter) holds the shared steps and data, such as the title, the date and the export() recipe, and leaves gaps (the abstract methods) for the child classes to fill in. It cannot be instantiated.
- The trait (Timestampable) is a reusable piece of code, the stamp() method, that is copied into the class that uses it. It shares behaviour without inheritance.
