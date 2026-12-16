# DataCart - Test Cases

**How these were verified:** automated HTTP + SQL test script run against the real application on PHP 8.3 + MariaDB 10.11 (40 checks, all passed). **Not verified:** actual XAMPP on Windows, real browser rendering, JavaScript behaviour (confirm dialog, jQuery live search, Bootstrap client-side validation, responsive layout) - those need the manual run below.

| # | Module | Test | Expected | Server-side result |
|---|---|---|---|---|
| 1 | Product | Add valid product | Success message, row in DB | Pass |
| 2 | Product | Empty name | Error, nothing saved | Pass |
| 3 | Product | Price -5 | Rejected | Pass |
| 4 | Product | Stock -1 | Rejected | Pass |
| 5 | Product | Non-existent category | Rejected | Pass |
| 6 | Product | Edit price | Updated in DB | Pass |
| 7 | Product | Delete | Row removed | Pass |
| 8 | Product | Search "fastrack" | Only matching rows | Pass |
| 9 | Product | Filter Headphones | Only that category | Pass |
| 10 | Product | `<script>` in name | Shown escaped | Pass |
| 11 | Security | Wrong CSRF token (add / delete) | Rejected, DB unchanged | Pass |
| 12 | Customer | Add valid | Saved | Pass |
| 13 | Customer | Invalid email | Rejected | Pass |
| 14 | Customer | Duplicate email (add and edit) | Rejected | Pass |
| 15 | Customer | Edit, delete | Works | Pass |
| 16 | Customer | Search by name / by email | Matches | Pass |
| 17 | Category | Add, edit | Works | Pass |
| 18 | Category | Duplicate name | Rejected | Pass |
| 19 | Category | Delete unused | Deleted | Pass |
| 20 | Category | Delete category with products | Blocked with message | Pass |
| 21 | Database | DELETE category in use (SQL) | FK error | Pass |
| 22 | Database | Negative price (SQL) | CHECK error | Pass |
| 23 | Database | Dashboard counts (16/8/8) match tables | Equal | Pass |
| 24 | Database | New session shows saved data | Persists | Pass |

## Manual browser checks (do these once on XAMPP)
- Click every sidebar link; open Add/Edit pages from each list.
- Click a delete button -> confirm dialog appears; Cancel keeps the row.
- Type in the top search box -> table updates without reload; change category filter.
- Submit empty forms -> red field messages appear before submit.
- Narrow the window / open on phone -> sidebar becomes a hamburger menu; tables scroll horizontally.
