# Books

Books is a month pulse: cash, unpaid, and the question the accountant should answer.

![List of Accounting Dashboard records in Books](docs/screenshots/list.svg)

![New Books form in Books](docs/screenshots/form.svg)

![Pocket view of Books](docs/screenshots/pocket.svg)

Books is the Accounting Dashboard for a person in Helsinki. The only working list in the admin is **Books**. Records live in `books_pulses`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Books when they need month written down before the day moves on. Books is a month pulse: cash, unpaid, and the question the accountant should answer. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Books, and add a row. Each row is one accounting dashboard entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Books screens, not a shared mock. The list shows saved rows. The form shows a new books entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Month, Cash, Unpaid, Question.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Month | `month` | string | free value |
| Cash | `cash` | decimal | free value |
| Unpaid | `unpaid` | decimal | free value |
| Question | `question` | text | free value |

- **Month** (`month`) is the string a person fills when they are working in Books. On the Books screen it is not optional decoration. Example: Month 1.
- **Cash** (`cash`) is the decimal a person fills when they are working in Books. On the Books screen it is not optional decoration. Example: 18.50.
- **Unpaid** (`unpaid`) is the decimal a person fills when they are working in Books. On the Books screen it is not optional decoration. Example: 18.50.
- **Question** (`question`) is the text a person fills when they are working in Books. On the Books screen it is not optional decoration. Example: Notes for question on record 1..

## Sample entries

| Month | Cash | Unpaid | Question |
| --- | --- | --- | --- |
| Month 1 | 18.50 | 18.50 | Notes for question on record 1. |
| Month 2 | 36.50 | 36.50 | Notes for question on record 2. |
| Month 3 | 54.50 | 54.50 | Notes for question on record 3. |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many books rows exist.
3. Open **Books**.
4. Create a row. Start with **Month**.
5. Fill Cash, Unpaid, Question.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Books does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on accounting dashboard.

## Later

- Export the `books_pulses` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Cash** falls due.
- Let two people share one Books login without overwriting each other's last edit.
- Add a quiet weekly email that lists open books rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

