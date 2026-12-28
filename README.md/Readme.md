// NAME AND ID 

CALVIN TETTEH QUARSHIE
ID ; 22451692

//LINK TO MY PUBLIC REPOSITORY

https://github.com/Calvinisactive/dcit201-assignment2-php-22451692


//HOW TO RUN EACH QUESTION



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



//ANSWERS TO THE README QUESTIONS

QUESTION 1 -Encapsulation

Difference between private and readonly

Private: A private property can only be accessed or changed inside its class. Other classes cannot access it directly.
Readonly: A readonly property can be viewed from outside the class, but it cannot be changed after it has been given a value.

Why is $studentId public and readonly while $scores is private?

The $studentId is public and readonly because other parts of the program need to see the student’s ID, but it should not be changed after it is set.

The $scores property is private because scores should not be accessed or changed directly from outside the class. They should only be managed through the class methods to make sure valid scores are entered.


//STATEMENTS ON WHETHER AI USED OR NOT AND HOW.

