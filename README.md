# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

- **Full Name:** Safowaa Justina
- **Student ID:** 22482486
- **Public Repository:** https://github.com/justysafowaa/dcit201-assignment2-php-22482486

## Repository Structure

- `q1-encapsulation/` — `StudentRecord` and CLI test script (`index.php`)
- `q2-inheritance/` — `Product`, `FoodItem`, `ElectronicItem`, `SmartPhone`, and `index.php`
- `q3-polymorphism/` — `Network`, `PaymentMethod`, payment implementations, `checkout()`, and `index.php`
- `q4-abstraction/` — `Exportable`, `Timestampable`, `ReportExporter`, exporters, `saveReport()`, `index.php`, and `output/`
- `README.md`


## Outputs

### Question 1 Output

```text
ID: 22482486
Name: JUSTINA SAFOWAA
Scores: 84.5, 91, 78.5
Average: 84.67
Grade: A
Caught expected error: Invalid score 105: must be between 0 and 100.
Caught expected error: Student ID cannot be empty.
```

### Question 2 Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-10-01
Electric Kettle (EL-010) - GHS 250.00 | Warranty: 12 months
Pixel 9a (SP-101) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB
Rice expired? No
Milk expired? Yes
Phone after 10% discount: Pixel 9a (SP-101) - GHS 4320.00 | Warranty: 24 months | Storage: 256GB
phone instanceof SmartPhone: true
phone instanceof ElectronicItem: true
phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3 Output

```text
[Paste actual output from: php q3-polymorphism/index.php]
```

### Question 4 Output

```text
[Paste actual output from: php q4-abstraction/index.php]
```

## Questions & Reflections

### Question 1: Encapsulation

- **Difference between `private` and `readonly`:** `private` controls visibility so only the declaring class can access a property, whereas `readonly` prevents reassigning a property after it is initialized (a property can be `public readonly` to allow external reading while blocking reassignment).
- **Why `$studentId` is `public readonly` while `$scores` is `private`:** A student ID can be safely read from outside without mutating it once set, whereas `$scores` must remain encapsulated so scores can only be added or read through validation, grading, and averaging methods.

### Question 2: Inheritance

- **Why `SmartPhone` can use `$this->name` but not `$this->sku`:** `protected` properties are accessible within the class and its subclasses, while `private` properties are restricted strictly to the declaring class (`Product`), so subclasses must use `getSku()` instead.
- **Overriding `getSku()` in `FoodItem`:**

```text
git add q2-inheritance/ README.md
git commit -m "Complete Q2 inheritance, override test, and README documentation"
git push
```

  - **Explanation:** Marking `getSku()` as `final` on `Product` prevents subclasses from replacing that method so its contract and behavior stay consistent across the hierarchy.

### Question 3: Polymorphism

- **How `checkout()` varies without changing its code:** `checkout()` accepts the `PaymentMethod` interface and calls `getName()` and `getFee()` on whatever object is passed in; PHP dispatches each call to that object's own implementation at runtime.
- **Adding a new payment type (e.g., gift voucher):**
  - **What to add:** A new class implementing `PaymentMethod` (with its own `getName()` and `getFee()` logic) plus test cases in `index.php`.
  - **What does not need to change:** The `checkout()` function and the existing payment method classes.

### Question 4: Abstraction

- **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:** `final` locks the template-method workflow (header, rows, footer) so subclasses cannot alter the export sequence, while `abstract` forces each exporter to supply its own format-specific rendering rules.
- **Comparing interface, abstract class, and trait:** An interface defines the required method contract (`Exportable`), an abstract class (`ReportExporter`) holds shared state and template orchestration while deferring specific steps, and a trait (`Timestampable`) supplies reusable helper behavior across classes without forcing inheritance.

## AI Usage Disclosure
I Used AI tools to clarify PHP OOP concepts, troubleshoot Git/PowerShell commands, and organize this README
