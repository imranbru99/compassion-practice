# Tenderhour

Tenderhour logs a compassion practice, the person or group you held in mind, and the minutes you stayed with them.

![List in Tenderhour](docs/screenshots/list.svg)

![Form in Tenderhour](docs/screenshots/form.svg)

![Pocket view of Tenderhour](docs/screenshots/pocket.svg)

Tenderhour is a Buddhism desk for **Compassion Practice**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Practice** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Tenderhour, that week is not a banner. You open **Practice** and write **Practice** while the date is still true. Tenderhour logs a compassion practice, the person or group you held in mind, and the minutes you stayed with them.

## Screens

The three pictures are this product. The list shows saved practice rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Practice | `practice_name` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Held in mind | `held_who` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Included yourself | `metta` | bool | written by the steward |
| Place | `place_name` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Practice.** On the Practice form this is the string a steward fills for Tenderhour. A saved example from the seeder looks like: Practice 1.

**Date.** On the Practice form this is the date a steward fills for Tenderhour. A saved example from the seeder looks like: 2026-12-02.

**Held in mind.** On the Practice form this is the string a steward fills for Tenderhour. A saved example from the seeder looks like: Held in mind 1.

**Minutes.** On the Practice form this is the int a steward fills for Tenderhour. A saved example from the seeder looks like: 3.

**Included yourself.** On the Practice form this is the bool a steward fills for Tenderhour. A saved example from the seeder looks like: yes.

**Place.** On the Practice form this is the string a steward fills for Tenderhour. A saved example from the seeder looks like: Place 1.

**Note.** On the Practice form this is the text a steward fills for Tenderhour. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Practice | Date | Held in mind | Minutes | Included yourself | Place | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Practice 1 | 2026-12-02 | Held in mind 1 | 3 | yes | Place 1 | Notes for note on record 1. |
| Practice 2 | 2026-12-03 | Held in mind 2 | 7 | no | Place 2 | Notes for note on record 2. |
| Practice 3 | 2026-12-04 | Held in mind 3 | 11 | yes | Place 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Practice can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts practice rows and circle.
3. Open **Practice**. Edit a seeded row or create one.
4. Fill Practice, Date, Held in mind, Minutes, Included yourself, Place, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Tenderhour does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `karuna_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Tenderhour row without overwriting each other’s last note.
- Keep a weekly digest that lists open practice rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

