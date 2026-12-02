# Ummahbrief

Ummahbrief saves a report, the source, the region, and whether a scholar you trust has commented on it.

![List in Ummahbrief](docs/screenshots/list.svg)

![Form in Ummahbrief](docs/screenshots/form.svg)

![Pocket view of Ummahbrief](docs/screenshots/pocket.svg)

Ummahbrief is a Islam desk for **Islamic News Reader**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Brief** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Ummahbrief, that week is not a banner. You open **Brief** and write **Headline** while the date is still true. Ummahbrief saves a report, the source, the region, and whether a scholar you trust has commented on it.

## Screens

The three pictures are this product. The list shows saved brief rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Headline | `headline` | string | written by the steward |
| Source | `source_name` | string | written by the steward |
| Region | `region_name` | string | written by the steward |
| Filed | `filed_on` | date | written by the steward |
| Scholar commented | `scholar_note` | bool | written by the steward |
| Topic | `topic` | select | relief, worship, community, world |
| What you will remember | `clip` | text | written by the steward |

**Headline.** On the Brief form this is the string a steward fills for Ummahbrief. A saved example from the seeder looks like: Headline 1.

**Source.** On the Brief form this is the string a steward fills for Ummahbrief. A saved example from the seeder looks like: Source 1.

**Region.** On the Brief form this is the string a steward fills for Ummahbrief. A saved example from the seeder looks like: Region 1.

**Filed.** On the Brief form this is the date a steward fills for Ummahbrief. A saved example from the seeder looks like: 2026-12-02.

**Scholar commented.** On the Brief form this is the bool a steward fills for Ummahbrief. A saved example from the seeder looks like: yes.

**Topic.** On the Brief form this is the select a steward fills for Ummahbrief. A saved example from the seeder looks like: relief.

**What you will remember.** On the Brief form this is the text a steward fills for Ummahbrief. A saved example from the seeder looks like: Notes for what you will remember on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Headline | Source | Region | Filed | Scholar commented | Topic | What you will remember |
| --- | --- | --- | --- | --- | --- | --- |
| Headline 1 | Source 1 | Region 1 | 2026-12-02 | yes | relief | Notes for what you will remember on record 1. |
| Headline 2 | Source 2 | Region 2 | 2026-12-03 | no | worship | Notes for what you will remember on record 2. |
| Headline 3 | Source 3 | Region 3 | 2026-12-04 | yes | community | Notes for what you will remember on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Brief can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts brief rows and households.
3. Open **Brief**. Edit a seeded row or create one.
4. Fill Headline, Source, Region, Filed, Scholar commented, Topic, What you will remember.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Ummahbrief does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `news_clips` when a household asks for its own copy.
- Remind stewards the day before a dated **Source** falls due.
- Let two people edit the same Ummahbrief row without overwriting each other’s last note.
- Keep a weekly digest that lists open brief rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

