# Servebench

Servebench assigns a person to a rota, the ministry they will cover, and the Sunday they have already said yes to.

![List in Servebench](docs/screenshots/list.svg)

![Form in Servebench](docs/screenshots/form.svg)

![Pocket view of Servebench](docs/screenshots/pocket.svg)

Servebench is a Christianity desk for **Church Volunteer Manager**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Rota** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Servebench, that week is not a banner. You open **Rota** and write **Person** while the date is still true. Servebench assigns a person to a rota, the ministry they will cover, and the Sunday they have already said yes to.

## How it looks

The three pictures are this product. The list shows saved rota rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `volunteer` | string | written by the steward |
| Sunday | `serves_on` | date | written by the steward |
| Ministry | `ministry` | select | welcome, reading, music, children, coffee |
| Said yes | `confirmed` | bool | written by the steward |
| Service time | `slot` | string | written by the steward |
| Backup | `backup` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Person.** On the Rota form this is the string a steward fills for Servebench. A saved example from the seeder looks like: Person 1.

**Sunday.** On the Rota form this is the date a steward fills for Servebench. A saved example from the seeder looks like: 2026-12-02.

**Ministry.** On the Rota form this is the select a steward fills for Servebench. A saved example from the seeder looks like: welcome.

**Said yes.** On the Rota form this is the bool a steward fills for Servebench. A saved example from the seeder looks like: yes.

**Service time.** On the Rota form this is the string a steward fills for Servebench. A saved example from the seeder looks like: Service time 1.

**Backup.** On the Rota form this is the string a steward fills for Servebench. A saved example from the seeder looks like: Backup 1.

**Note.** On the Rota form this is the text a steward fills for Servebench. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Person | Sunday | Ministry | Said yes | Service time | Backup | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Person 1 | 2026-12-02 | welcome | yes | Service time 1 | Backup 1 | Notes for note on record 1. |
| Person 2 | 2026-12-03 | reading | no | Service time 2 | Backup 2 | Notes for note on record 2. |
| Person 3 | 2026-12-04 | music | yes | Service time 3 | Backup 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Rota can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts rota rows and households.
3. Open **Rota**. Edit a seeded row or create one.
4. Fill Person, Sunday, Ministry, Said yes, Service time, Backup, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Servebench does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `serve_shifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Sunday** falls due.
- Let two people edit the same Servebench row without overwriting each other’s last note.
- Keep a weekly digest that lists open rota rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

