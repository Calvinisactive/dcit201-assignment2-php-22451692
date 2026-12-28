// NAME AND ID 

CALVIN TETTEH QUARSHIE
ID ; 22451692

//LINK TO MY PUBLIC REPOSITORY

https://github.com/Calvinisactive/dcit201-assignment2-php-22451692


//HOW TO RUN EACH QUESTION
Question 1 – Encapsulation

Open the Q1-Encapsulation folder in VS Code. Open the terminal and run the program using:

php index.php
Question 2 – Inheritance

Open the Q2-Inheritance folder in VS Code. Open the terminal and run the program using:

php index.php
Question 3 – Polymorphism

Open the Q3-Polymorphism folder in VS Code. Open the terminal and run the program using:

php index.php
Question 4 – Abstraction

Open the Q4-Abstraction folder in VS Code. Open the terminal and run the program using:

php index.php


//A COPY OF OUTPUT FOR EACH QUESTION;

QUESTION 1 -Encapsulation

STUDENT ACADEMIC RECORD
========================
Student ID: 12345678
Student Name: Kwame Mensah

ADDING SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

COURSE RESULTS
DCIT 201 Score: 85
DCIT 201 Grade: A
MATH 101 Grade: B+

TOTAL COURSES: 3
AVERAGE: 76.33

TESTING PRIVATE SCORES
Private scores cannot be accessed from outside.

TESTING READONLY STUDENT ID
Student ID cannot be changed.

TESTING EMPTY NAME
Empty name rejected successfully.

QUESTION 2- INHERITANCE

CAMPUS SHOP PRODUCTS
====================

FOOD ITEMS
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2026-12-20
Expired: Yes

Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2027-06-30
Expired: No

ELECTRONIC ITEM
Laptop (EL-001) - GHS 4,500.00 - Warranty: 12 months

SMARTPHONE
Samsung Galaxy (SP-001) - GHS 3,500.00 - Warranty: 24 months - Storage: 256GB

SMARTPHONE AFTER 10% DISCOUNT
Samsung Galaxy (SP-001) - GHS 3,150.00 - Warranty: 24 months - Storage: 256GB

INHERITANCE TEST
Is SmartPhone a Product? bool(true)
Parent class of SmartPhone: ElectronicItem

QUESTION 3-POLYMORPHISM

ONLINE CHECKOUT SYSTEM
======================

Payment Method: Mobile Money (MTN)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
----------------------
Payment Method: Card Payment (****3456)
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
----------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
----------------------
Payment Method: Bank Transfer (Ghana Commercial Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
----------------------

TOTAL FEES: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER
Error: Phone number must be 10 digits starting with 0.
 
 
QUESION 4-ABSTRACTION


STUDENT SCORE REPORTS
=====================

CSV REPORT
----------
"Student ID","Name","Course","Score"
"12345678","Kwame Mensah","DCIT 201","85"
"12345679","Ama Serwaa","DCIT 202","78"
"12345680","Kofi Asante","MATH 101","92"

Records: 3
Generated on 2026-12-28

MARKDOWN REPORT
---------------
# Student Score Report

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 12345678 | Kwame Mensah | DCIT 201 | 85 |
| 12345679 | Ama Serwaa | DCIT 202 | 78 |
| 12345680 | Kofi Asante | MATH 101 | 92 |

**Records: 3**

*Generated on 2026-12-28*

SAVING REPORTS
CSV saved to: C:\Users\HP\Documents\GitHub\dcit201-assignment2-php-22451692\Q4-Abstraction/output/student_scores.csv
Markdown saved to: C:\Users\HP\Documents\GitHub\dcit201-assignment2-php-22451692\Q4-Abstraction/output/student_scores.md

TESTING ABSTRACT CLASS
ReportExporter cannot be instantiated because it is abstract.


//ANSWERS TO THE README QUESTIONS

QUESTION 1 -Encapsulation

Difference between private and readonly

Private: A private property can only be accessed or changed inside its class. Other classes cannot access it directly.
Readonly: A readonly property can be viewed from outside the class, but it cannot be changed after it has been given a value.

Why is $studentId public and readonly while $scores is private?

The $studentId is public and readonly because other parts of the program need to see the student’s ID, but it should not be changed after it is set.

The $scores property is private because scores should not be accessed or changed directly from outside the class. They should only be managed through the class methods to make sure valid scores are entered.

QUESTION 2- INHERITANCE

Why can SmartPhone use $this->name but not $this->sku?

The $name property is protected, so it can be accessed by the Product class and its child classes, including SmartPhone.

The $sku property is private, so only the Product class can access it directly. SmartPhone cannot access it directly because it belongs to the parent class.

However, SmartPhone can get the SKU by calling the public getSku() method inherited from Product.

What happens when you try to override getSku() in FoodItem?

An error occurs because getSku() is declared as a final method in the Product class.

A final method cannot be overridden by a child class. This prevents child classes from changing the behaviour of that method.

QUESTION 3-POLYMORPHISM

How does checkout() give a different result for each object although its code never changes?

The checkout() function accepts any object that implements the PaymentMethod interface.
Each payment class has its own implementation of getName() and getFee(). When checkout() calls these methods, the correct version for that particular payment object is executed.
For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash Payment charges no fee, and Bank Transfer charges GHS 3.50.
This is called polymorphism because different objects respond differently to the same method calls.

What would you add to support a new payment type such as a gift voucher?

I would create a new GiftVoucher class that implements the PaymentMethod interface. I would then implement its getName() and getFee() methods according to the gift voucher rules.

What would you not need to change?

I would not need to change the PaymentMethod interface or the checkout() function, provided the new class implements the required methods. I would only add the new class and include its object when creating the payment methods array.

QUESION 4-ABSTRACTION

Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because the main export process should remain the same for every exporter. It builds the header, processes each row and adds the footer. Making it final prevents child classes from changing this process.
The formatHeader() and formatRow() methods are abstract because different exporters need different formatting. For example, CsvExporter separates values with commas, while MarkdownExporter arranges the data in a Markdown table. Each child class must provide its own implementation.

Compare the roles of the interface, abstract class and trait.

Interface: The Exportable interface defines the methods that every exporter must provide. It ensures that all exporters have export() and getFileExtension().

Abstract class: ReportExporter provides shared properties and methods for the exporter classes. It also defines abstract formatting methods that the child classes must implement.

Trait: Timestampable provides the reusable stamp() method. It allows classes to share functionality without needing to inherit from ano

//STATEMENTS ON WHETHER AI USED OR NOT AND HOW.

I used AI a little bit to assist me with this assignment. It helped me identify and correct some mistakes, understand certain concepts, and improve parts of my work. However, I completed and reviewed the assignment myself.
