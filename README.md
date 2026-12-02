# Mandirnear

Mandirnear lists a temple, the deity of the sanctum, the city, and the darshan hours you last confirmed.

![List in Mandirnear](docs/screenshots/list.svg)

![Form in Mandirnear](docs/screenshots/form.svg)

![Pocket view of Mandirnear](docs/screenshots/pocket.svg)

Mandirnear is a Hinduism desk for **Temple Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Temples** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Mandirnear, that week is not a banner. You open **Temples** and write **Temple** while the date is still true. Mandirnear lists a temple, the deity of the sanctum, the city, and the darshan hours you last confirmed.

## Screens

The three pictures are this product. The list shows saved temples rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Temple | `temple_name` | string | written by the steward |
| Deity | `deity` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Darshan hours | `hours_text` | string | written by the steward |
| Checked | `checked_on` | date | written by the steward |
| Visited | `visited` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Temple.** On the Temples form this is the string a steward fills for Mandirnear. A saved example from the seeder looks like: Temple 1.

**Deity.** On the Temples form this is the string a steward fills for Mandirnear. A saved example from the seeder looks like: Deity 1.

**City.** On the Temples form this is the string a steward fills for Mandirnear. A saved example from the seeder looks like: City 1.

**Darshan hours.** On the Temples form this is the string a steward fills for Mandirnear. A saved example from the seeder looks like: Darshan hours 1.

**Checked.** On the Temples form this is the date a steward fills for Mandirnear. A saved example from the seeder looks like: 2026-12-02.

**Visited.** On the Temples form this is the bool a steward fills for Mandirnear. A saved example from the seeder looks like: yes.

**Note.** On the Temples form this is the text a steward fills for Mandirnear. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Temple | Deity | City | Darshan hours | Checked | Visited | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Temple 1 | Deity 1 | City 1 | Darshan hours 1 | 2026-12-02 | yes | Notes for note on record 1. |
| Temple 2 | Deity 2 | City 2 | Darshan hours 2 | 2026-12-03 | no | Notes for note on record 2. |
| Temple 3 | Deity 3 | City 3 | Darshan hours 3 | 2026-12-04 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Temples can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts temples rows and families.
3. Open **Temples**. Edit a seeded row or create one.
4. Fill Temple, Deity, City, Darshan hours, Checked, Visited, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Mandirnear does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `temple_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Deity** falls due.
- Let two people edit the same Mandirnear row without overwriting each other’s last note.
- Keep a weekly digest that lists open temples rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

