# Doctemplate

Doctemplate is a reusable document: the name, the use, and the current version.

![List of Document Templates records in Doctemplate](docs/screenshots/list.svg)

![New Templates form in Doctemplate](docs/screenshots/form.svg)

![Pocket view of Doctemplate](docs/screenshots/pocket.svg)

Doctemplate is the Document Templates for a person in Porto. The only working list in the admin is **Templates**. Records live in `doc_templates`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Doctemplate when they need template written down before the day moves on. Doctemplate is a reusable document: the name, the use, and the current version. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Templates, and add a row. Each row is one document templates entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Doctemplate screens, not a shared mock. The list shows saved rows. The form shows a new templates entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Template, Use, Version, Current.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Template | `name` | string | free value |
| Use | `use` | string | free value |
| Version | `version` | string | free value |
| Current | `current` | bool | free value |

- **Template** (`name`) is the string a person fills when they are working in Doctemplate. On the Templates screen it is not optional decoration. Example: Template 1.
- **Use** (`use`) is the string a person fills when they are working in Doctemplate. On the Templates screen it is not optional decoration. Example: Use 1.
- **Version** (`version`) is the string a person fills when they are working in Doctemplate. On the Templates screen it is not optional decoration. Example: Version 1.
- **Current** (`current`) is the bool a person fills when they are working in Doctemplate. On the Templates screen it is not optional decoration. Example: yes.

## Sample entries

| Template | Use | Version | Current |
| --- | --- | --- | --- |
| Template 1 | Use 1 | Version 1 | yes |
| Template 2 | Use 2 | Version 2 | no |
| Template 3 | Use 3 | Version 3 | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many templates rows exist.
3. Open **Templates**.
4. Create a row. Start with **Template**.
5. Fill Use, Version, Current.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Doctemplate does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on document templates.

## Later

- Export the `doc_templates` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Use** falls due.
- Let two people share one Doctemplate login without overwriting each other's last edit.
- Add a quiet weekly email that lists open templates rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

