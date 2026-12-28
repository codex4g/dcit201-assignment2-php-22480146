**Name:** Ntremah Prince Obeng

**Student ID:** 22480146

**Repository:** https://github.com/codex4g/dcit201-assignment2-php-22480146.git

## How to run each question

Open the terminal in the main project folder and run:

php q1-encapsulation/index.php

php q2-inheritance/index.php

php q3-polymorphism/index.php

php q4-abstraction/index.php

## Question 1 – Encapsulation

The `StudentRecord` class stores a student's ID, name and course scores. It validates the student ID, trims and validates names, checks course-code format and score range, and prevents duplicate course entries.

### Output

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