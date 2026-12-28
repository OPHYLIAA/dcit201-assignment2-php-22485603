# dcit201-assignment2-php-22485603
Name: Boabeng Ophelia
Student ID: 22485603
Repository link: https://github.com/OPHYLIAA/dcit201-assignment2-php-22485603
Question 1: Encapsulation
How to run: cd q1-encapsulation, then php index.php
Output:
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

Question 2:
Fatal error: Cannot override final method Product::getSku() in C:\Users\PC\Documents\GitHub\dcit201-assignment2-php-22485603\q2-inheritance\FoodItem.php on line 25
SmartPhone can use $this->name because it is protected, which means the class and its children can use it. $sku is private to Product, so children must call getSku(). And getSku() is final, so no child may override it.