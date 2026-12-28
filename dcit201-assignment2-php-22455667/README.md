# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

**Full name:** [OBOUR BENEDICT YLEKU-ANO]  
**Student ID:** 22455667  
**Public repository:** [https://github.com/obourbenedict1-crypto/dcit201-assignment2-php-22455667.git]

> Replace the name, student ID and repository link before submission. Each PHP file also has a name/ID comment at the top.

## Requirements
- PHP 8.1 or later (PHP 8.2+ recommended).
- Run each question from the project root using the commands below.

## How to run and sample output

### Question 1 – Encapsulation
Run: `php q1-encapsulation/index.php`

Expected output (error wording may vary by PHP version):
```text
Student: Ama Mensah (12345678)
Add DCIT 201 (85): Accepted
Add DCIT 202 (76): Accepted
Score above 100: Rejected
Duplicate course: Rejected
Bad course code: Rejected
Average: 80.50
DCIT 201 grade: A
DCIT 202 grade: B+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores blocked: ...
Readonly student ID blocked: ...
```

**Private vs readonly:** `private` controls visibility: a private property can only be accessed inside its declaring class. `readonly` controls reassignment: after initialization, the property cannot be changed. The student ID is public so callers can read it, and readonly so it cannot be changed. Scores are private because they must only be changed through `addScore()`, which validates each score.

### Question 2 – Inheritance
Run: `php q2-inheritance/index.php`

The program prints summaries for two food products, an electronic product and a smartphone; checks expiry; applies a 10% discount; and prints the smartphone's parent information.

**Note about the assignment wording:** The question calls `Product::getSummary()` final, but also requires `FoodItem` and `ElectronicItem` to override `getSummary()`. PHP does not allow a final method to be overridden. This solution makes `getSummary()` non-final so the required subclass summaries work; `getSku()` and `getPrice()` remain final. Confirm this interpretation with your lecturer if necessary.

**Why SmartPhone can use `$this->name` but not `$this->sku`:** `name` is protected in `Product`, so subclasses can access it. `sku` is private, so it can only be accessed inside `Product`. A subclass can use the public `getSku()` method instead.

**Attempt to override `getSku()`:** `getSku()` is declared `final` in `Product`. If a `FoodItem` method with the same name is added, PHP reports a fatal error similar to: `Cannot override final method Product::getSku()`. It is final to prevent subclasses from changing the SKU accessor.

### Question 3 – Polymorphism
Run: `php q3-polymorphism/index.php`

For GHS 200, the expected fees are:
- Mobile money (1%): GHS 2.00; total GHS 202.00.
- Card (2.5%): GHS 5.00; total GHS 205.00.
- Cash (0%): GHS 0.00; total GHS 200.00.
- Bank transfer (flat fee): GHS 3.50; total GHS 203.50.
- Total fees: GHS 10.50.

**How checkout works:** `checkout()` accepts the `PaymentMethod` interface and calls `getName()` and `getFee()`. Each object supplies its own implementation, so the same checkout code produces the correct result for each payment type. To add a gift voucher, create a class that implements `PaymentMethod`. The existing checkout function does not need to change.

### Question 4 – Abstraction
Run: `php q4-abstraction/index.php`

The program prints both report formats and saves:
- `q4-abstraction/output/student-scores.csv`
- `q4-abstraction/output/student-scores.md`

**Why `export()` is final while the formatting methods are abstract:** `export()` contains the shared export sequence (header, rows and footer), so subclasses should not change that sequence. `formatHeader()` and `formatRow()` are abstract because each exporter must provide its own formatting.

**Interface vs abstract class vs trait:**
- The interface (`Exportable`) states which methods every exporter must provide.
- The abstract class (`ReportExporter`) shares the title, date, timestamp feature and export process, while requiring subclasses to format headers and rows.
- The trait (`Timestampable`) provides reusable timestamp functionality that can be added to a class.

## AI tool statement
AI tool used: ChatGPT. It was used to help explain the assignment requirements, develop and review example PHP code, and prepare the README explanations. I will review, run, understand and be able to explain the submitted code.

## GitHub submission checklist
1. Replace all placeholders with your own full name, student ID and repository URL.
2. Create a **public** repository named `dcit201-assignment2-php-[yourStudentID]`.
3. Add the four question folders and this README.
4. Run all four commands and check the output. Keep the generated Q4 output files in the repository.
5. Make at least five meaningful commits as you complete the work.
6. Push to GitHub, check the repository in a private/incognito browser window, download the repository ZIP, and upload that ZIP to Sakai.
