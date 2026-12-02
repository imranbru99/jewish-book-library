# Sefarimshelf

Sefarimshelf shelves a sefer, the author, the subject, and who borrowed it from the shul library.

![List in Sefarimshelf](docs/screenshots/list.svg)

![Form in Sefarimshelf](docs/screenshots/form.svg)

![Pocket view of Sefarimshelf](docs/screenshots/pocket.svg)

Sefarimshelf is a Judaism desk for **Jewish Book Library**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Library** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Sefarimshelf, that week is not a banner. You open **Library** and write **Title** while the date is still true. Sefarimshelf shelves a sefer, the author, the subject, and who borrowed it from the shul library.

## Screens

The three pictures are this product. The list shows saved library rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `book_title` | string | written by the steward |
| Author | `author_name` | string | written by the steward |
| Subject | `subject_name` | select | tanakh, talmud, halakha, mussar, history, siddur |
| Borrowed | `borrowed_on` | date | written by the steward |
| Borrower | `borrower` | string | written by the steward |
| Returned | `returned` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Title.** On the Library form this is the string a steward fills for Sefarimshelf. A saved example from the seeder looks like: Title 1.

**Author.** On the Library form this is the string a steward fills for Sefarimshelf. A saved example from the seeder looks like: Author 1.

**Subject.** On the Library form this is the select a steward fills for Sefarimshelf. A saved example from the seeder looks like: tanakh.

**Borrowed.** On the Library form this is the date a steward fills for Sefarimshelf. A saved example from the seeder looks like: 2026-12-02.

**Borrower.** On the Library form this is the string a steward fills for Sefarimshelf. A saved example from the seeder looks like: Borrower 1.

**Returned.** On the Library form this is the bool a steward fills for Sefarimshelf. A saved example from the seeder looks like: yes.

**Note.** On the Library form this is the text a steward fills for Sefarimshelf. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Title | Author | Subject | Borrowed | Borrower | Returned | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | Author 1 | tanakh | 2026-12-02 | Borrower 1 | yes | Notes for note on record 1. |
| Title 2 | Author 2 | talmud | 2026-12-03 | Borrower 2 | no | Notes for note on record 2. |
| Title 3 | Author 3 | halakha | 2026-12-04 | Borrower 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Library can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts library rows and households.
3. Open **Library**. Edit a seeded row or create one.
4. Fill Title, Author, Subject, Borrowed, Borrower, Returned, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Sefarimshelf does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sefer_books` when a household asks for its own copy.
- Remind stewards the day before a dated **Author** falls due.
- Let two people edit the same Sefarimshelf row without overwriting each other’s last note.
- Keep a weekly digest that lists open library rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

