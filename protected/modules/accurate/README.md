# Accurate Online journal import

Pulls journal vouchers ("Jurnal Umum") from the Accurate Online API into the
`sinarputra` MySQL database.

## Setup

1. Create the tables (once):

       mysql -u root -p sinarputra < protected/data/accurate_journal.mysql.sql

   or `protected/yiic migrate`.

2. Copy `protected/config/accurate.sample.php` to `protected/config/accurate.php`
   (git-ignored) and fill in your keys.

   **OAuth mode** (`'authMode' => 'oauth'`)
   - Register an app at https://account.accurate.id/developer
   - Set its OAuth Callback URL to
     `https://<your-server>/index.php?r=accurate/default/callback`
     (and put the same URL in `redirectUri`)
   - Copy the Client ID and OAuth Secret into `clientId` / `clientSecret`
   - Scope needed: `journal_voucher_view` (already the default)

   **API Token mode** (`'authMode' => 'apitoken'`)
   - Create an API Token in Accurate and copy the token and signature secret
     into `apiToken` / `signatureSecret`.

3. Open **Finance/Accounting > Import Jurnal Accurate**
   (`index.php?r=accurate/default/index`). In OAuth mode click
   **Connect to Accurate**, approve, then pick the database (company).

## Importing

- From the web page: choose an optional date range and click
  **Tarik jurnal dari Accurate**.
- From the server (recommended for the first full import):

      php protected/yiic.php accuratejournal import
      php protected/yiic.php accuratejournal import --from=2024-01-01 --to=2024-12-31

Running the import again is safe. Journals are matched on the Accurate database
id + journal id; unchanged journals are skipped, changed ones are updated and
their lines replaced. Each run is listed on the page (`tblsp_accurate_import_log`).

## Tables

| Table | Contents |
| --- | --- |
| `tblsp_accurate_journal_header` | one row per journal: number, date, description, totals, raw JSON |
| `tblsp_accurate_journal_detail` | debit/credit lines: account no/name, debit, credit, memo, department, project |
| `tblsp_accurate_import_log` | one row per import run |
| `tblsp_accurate_token` | OAuth token, database session and host |

## Notes

- Accurate allows 8 API calls per second; the client stays at `maxRequestsPerSecond` (default 5).
  One call is made per journal, so ~10,000 journals take roughly 35 minutes.
- Journals deleted in Accurate are not removed here.
