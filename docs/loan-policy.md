# Academy Bank Personal Loan Policy v1.0

> **Training document.** Academy Bank is a fictional bank. Every rule, rate and limit below is invented for training and does not describe any real bank's products.

This policy is the specification for the Loan Approval app. When you test the app, the policy decides what is correct: if the app and the policy disagree, the app is wrong.

## Product

**LP-01 Scope.** A personal loan for salary earners, captured and decided by Academy Bank branch staff in the Loan Approval app. All amounts are in naira (N). Inside the app, money is held in kobo (N1 = 100 kobo).

## Eligibility

An application is eligible only if it meets every rule from LP-02 to LP-06.

**LP-02 Age.** The applicant must be aged from 21 to 55 inclusive, in whole years, on the date the application is captured.

**LP-03 Minimum salary.** Monthly net salary must be at least N50,000. A salary of exactly N50,000 qualifies.

**LP-04 Amount.** The amount requested must be at least N50,000. It must not exceed the lower of:

- 6 times the monthly net salary; and
- N5,000,000.

Both limits are inclusive: a request of exactly 6 times salary, or exactly N5,000,000, is allowed.

**LP-05 Tenor.** The loan is repaid over 3 to 24 months inclusive, in whole months.

**LP-06 Affordability.** Existing monthly loan repayments plus the new monthly instalment must not exceed 40% of monthly net salary.

## Pricing

**LP-07 Interest and repayment.**

- Interest is 2.5% per month on the reducing balance.
- The customer pays a level monthly instalment, rounded to the nearest kobo.
- Each month's interest is rounded half up to the nearest kobo.
- The last instalment is adjusted so that the principal repaid adds up to exactly the amount borrowed, and the final balance is zero.
- Money values are never negative.

## Decisions and workflow

**LP-08 Maker-checker.** A Credit Approver must not approve or decline an application that they captured themselves.

**LP-09 Workflow.** An application moves only along these paths:

| From | Action | To | Who |
| --- | --- | --- | --- |
| Draft | Submit | Submitted | Loan Officer or Credit Approver |
| Submitted | Approve | Approved | Credit Approver |
| Submitted | Decline | Declined | Credit Approver |
| Approved | Disburse | Disbursed | Loan Officer or Credit Approver |

- Declined and Disbursed are final: nothing can change them.
- An application that fails any eligibility rule can be declined but never approved.
- Every decline must record a reason.

**LP-10 Audit trail.** Every change of state is recorded with who made it, when, the old state, the new state and any note or reason.

**LP-11 Branch access.** Loan Officers and Credit Approvers see and act on applications of their own branch only. The Administrator sees all branches but takes no loan decisions.

## Reporting

**LP-12 Daily report.** A reporting day runs from 00:00:00 to 23:59:59 Lagos time (West Africa Time). The daily report lists every application captured in that period, and no others.

**LP-13 Data integrity.**

- One submitted form creates exactly one application.
- Lists and reports show every application exactly once.

## Security

**LP-14 Security.**

- The app must follow the bank's secure coding standard, which is based on the OWASP Top 10.
- Passwords are stored only as strong one-way hashes designed for passwords.
- Database credentials and other secrets are never stored in source code.
- Error messages shown to users contain no technical details.
