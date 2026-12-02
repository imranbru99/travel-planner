# Tripcard

Tripcard is a trip with a start, an end, a base city, and the one booking you still need.

![List of Travel Planner records in Tripcard](docs/screenshots/list.svg)

![New Trips form in Tripcard](docs/screenshots/form.svg)

![Pocket view of Tripcard](docs/screenshots/pocket.svg)

Tripcard is the Travel Planner for a person in Valencia. The only working list in the admin is **Trips**. Records live in `trip_plans`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Tripcard when they need trip written down before the day moves on. Tripcard is a trip with a start, an end, a base city, and the one booking you still need. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Trips, and add a row. Each row is one travel planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Tripcard screens, not a shared mock. The list shows saved rows. The form shows a new trips entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Trip, Start, End, Base.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Trip | `trip` | string | free value |
| Start | `start_on` | date | free value |
| End | `end_on` | date | free value |
| Base | `base` | string | free value |
| Still need | `missing` | string | free value |

- **Trip** (`trip`) is the string a person fills when they are working in Tripcard. On the Trips screen it is not optional decoration. Example: Trip 1.
- **Start** (`start_on`) is the date a person fills when they are working in Tripcard. On the Trips screen it is not optional decoration. Example: 2026-12-02.
- **End** (`end_on`) is the date a person fills when they are working in Tripcard. On the Trips screen it is not optional decoration. Example: 2026-12-02.
- **Base** (`base`) is the string a person fills when they are working in Tripcard. On the Trips screen it is not optional decoration. Example: Base 1.
- **Still need** (`missing`) is the string a person fills when they are working in Tripcard. On the Trips screen it is not optional decoration. Example: Still need 1.

## Sample entries

| Trip | Start | End | Base | Still need |
| --- | --- | --- | --- | --- |
| Trip 1 | 2026-12-02 | 2026-12-02 | Base 1 | Still need 1 |
| Trip 2 | 2026-12-03 | 2026-12-03 | Base 2 | Still need 2 |
| Trip 3 | 2026-12-04 | 2026-12-04 | Base 3 | Still need 3 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many trips rows exist.
3. Open **Trips**.
4. Create a row. Start with **Trip**.
5. Fill Start, End, Base, Still need.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Tripcard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on travel planner.

## Later

- Export the `trip_plans` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Start** falls due.
- Let two people share one Tripcard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open trips rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

