=== LateTally Federal Tax Penalty Calculator ===
Contributors: smalltoolshop
Tags: irs, tax penalty, tax preparer, late filing, interest calculator
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

IRS late-filing penalty, late-payment penalty and interest on a Form 1040 balance due, for tax preparer and tax resolution websites.

== Description ==

Built for the websites of tax preparers, enrolled agents, CPAs and tax resolution firms. A visitor who filed or paid late (or
hasn't filed yet) enters the tax on the return, what was paid by the due date, the filing date and any later payments, and sees:

* The **failure-to-file penalty** (IRC 6651(a)(1)): 5% of the unpaid tax for each month or part of a month, up to 25%, with the
  minimum penalty for returns more than 60 days late.
* The **failure-to-pay penalty** (IRC 6651(a)(2)): 0.5% a month, up to 25%, on the balance left after each payment.
* **Interest** (IRC 6601 and 6621), compounded daily at each quarter's IRS underpayment rate, on the unpaid tax from the due
  date and on the failure-to-file penalty from the filing due date.
* **Total still owed** as of any date, a plain-English summary, what another month of waiting would add, and an optional
  month-by-month table.

It also handles a Form 4868 extension (including the rule that removes the late-payment penalty when 90% was paid on time and
the rest came with a return filed by the extended date), the 4.5% monthly offset when both penalties apply, payments made
after the due date, and an optional **clean record** box. Ticked, it estimates the total if First Time Abate removes the
penalties, or, for 2025 returns and later, the IRS's automatic exemption for taxpayers with 3 clean prior years.

Tax years 2021 to 2025 (returns due April 2022 to April 2026). Underpayment rates are in the plugin through the latest quarter
the IRS has announced; plugin updates add each new quarter and tax year.

Also:

* An optional button under the result, for example "Talk to us about your IRS balance" linking to your contact or booking page.
* Your own note under the result (a disclaimer, or that you request penalty relief for clients).
* A block and a shortcode: `[latetally]`, or `[latetally year="2024"]` to open on another tax year.

Private and light: the math runs in the visitor's browser. The plugin sends nothing anywhere, sets no cookies, adds no tracking,
and loads its small scripts and stylesheet only on pages that show a calculator.

This plugin is not made by or affiliated with the IRS.

= Sources =

* IRC 6651 (failure to file and failure to pay) and Treas. Reg. 301.6651-1 (how months are counted, the extension rule,
  payments during the period).
* IRC 6601, 6621 and 6622 (interest, the underpayment rate, daily compounding).
* IRS: [Failure to file penalty](https://www.irs.gov/payments/failure-to-file-penalty) (minimum penalty for each due date),
  [Failure to pay penalty](https://www.irs.gov/payments/failure-to-pay-penalty), [Interest](https://www.irs.gov/payments/interest),
  [Quarterly interest rates](https://www.irs.gov/payments/quarterly-interest-rates), and
  [Administrative penalty relief](https://www.irs.gov/payments/administrative-penalty-relief) (First Time Abate and the automatic exemption).

The math is the same engine as the free [IRS penalty and interest calculator](https://simpletoolshop.com/simple-money-sheets/irs-penalty-and-interest-calculator/)
at simpletoolshop.com, which shows worked examples. Its tests check the IRS's own example from Treas. Reg. 301.6651-1(f) and
hand-worked cases.

The code and this readme were written with an AI coding tool (Claude Code) and checked with automated tests.

= What it leaves out =

Interest on the failure-to-pay penalty (the IRS charges it only after a notice goes unpaid 21 days), the 0.25% monthly rate during
an installment agreement, the 1% rate after a notice of intent to levy, the estimated tax penalty (Form 2210), fraud penalties,
and state taxes. It's an estimate, not tax advice: the IRS notice is the final word.

== Installation ==

1. Install from Plugins > Add New, or upload the `latetally-federal-tax-penalty-calculator` folder to `/wp-content/plugins/`, then activate it.
2. Optional: go to Settings > LateTally to pick the tax year shown first, add a button to your contact page, and
   write your own note.
3. Add the LateTally Penalty and Interest Calculator block to a page, or paste `[latetally]`.

== Frequently Asked Questions ==

= Does it match what the IRS bills? =

For a return with a balance due, it follows the same rules the IRS uses, and its tests include the IRS's own worked example. Real
notices can differ: the IRS applies payments in its own order, adds interest on the late-payment penalty after a notice, and may
change the tax on the return. Treat the result as an estimate.

= Which returns does it cover? =

Individual income tax returns (Form 1040) for tax years 2021 to 2025. Not business returns, payroll tax deposits, or state taxes.

= When are the interest rates updated? =

The IRS announces each quarter's rate about a month before the quarter starts. A plugin update adds it. If someone figures a date
past the last known quarter, the calculator says so and assumes the last rate continues.

= Does it collect visitor data? =

No. Nothing the visitor types leaves their browser.

= Can you set it up for us? =

The plugin is free and complete. If you'd rather have a calculator built for your firm, with your name, colors and your own
questions, that is a paid service: email jssmccormick@gmail.com.

== Screenshots ==

1. A 2024 return with $5,000 due, not yet filed: the penalties, interest, total owed and the month-by-month table.
2. The clean-record box: the same balance if the penalties are removed.
3. Settings > LateTally: tax year shown first, month table, relief box, note and button.

== Changelog ==

= 0.1.0 =
* First release.
