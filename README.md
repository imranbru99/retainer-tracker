# Retainer

Retainer tracks hours used against a monthly retainer and the hours left.

![List of Retainer Tracker records in Retainer](docs/screenshots/list.svg)

![New Retainers form in Retainer](docs/screenshots/form.svg)

![Pocket view of Retainer](docs/screenshots/pocket.svg)

Retainer is the Retainer Tracker for a person in Taipei. The only working list in the admin is **Retainers**. Records live in `retainer_months`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Retainer when they need client written down before the day moves on. Retainer tracks hours used against a monthly retainer and the hours left. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Retainers, and add a row. Each row is one retainer tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Retainer screens, not a shared mock. The list shows saved rows. The form shows a new retainers entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, Month, Hours used, Hours left.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| Month | `month` | string | free value |
| Hours used | `used` | decimal | free value |
| Hours left | `left` | decimal | free value |

- **Client** (`client`) is the string a person fills when they are working in Retainer. On the Retainers screen it is not optional decoration. Example: Client 1.
- **Month** (`month`) is the string a person fills when they are working in Retainer. On the Retainers screen it is not optional decoration. Example: Month 1.
- **Hours used** (`used`) is the decimal a person fills when they are working in Retainer. On the Retainers screen it is not optional decoration. Example: 18.50.
- **Hours left** (`left`) is the decimal a person fills when they are working in Retainer. On the Retainers screen it is not optional decoration. Example: 18.50.

## A worked week

| Client | Month | Hours used | Hours left |
| --- | --- | --- | --- |
| Client 1 | Month 1 | 18.50 | 18.50 |
| Client 2 | Month 2 | 36.50 | 36.50 |
| Client 3 | Month 3 | 54.50 | 54.50 |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many retainers rows exist.
3. Open **Retainers**.
4. Create a row. Start with **Client**.
5. Fill Month, Hours used, Hours left.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Retainer does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on retainer tracker.

## Road ahead

- Export the `retainer_months` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **Month** falls due.
- Let two people share one Retainer login without overwriting each other's last edit.
- Add a quiet weekly email that lists open retainers rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

