# FLG PayPal Information

A single PHP page that shows Florida Garrison members what goes in and out of the club's PayPal account.

It reads live data from the [PayPal Transaction Search API](https://developer.paypal.com/api/transaction-search/v1/search-get). It has no database and stores nothing.

## What the page shows

- **Money in:** date, amount and transaction ID. The payer's name is left out.
- **Money out:** date, amount and the name of who was paid.
- **Balance:** the account balance PayPal reported on the last transaction listed for the chosen dates.

Visitors can choose any period of up to 31 days. Without a choice, the page loads the last 31 days.

## Set it up

You need PHP with the `curl` extension, and a PayPal REST app with access to **Transaction Search**.

1. Put `index.php` in a folder on the web server.
2. In the same folder, create a file named `cred.php`:

   ```php
   <?php

   // From your app in the PayPal developer dashboard
   $clientId = 'CLIENT_ID_HERE';
   $clientSecret = 'CLIENT_SECRET_HERE';

   $authUrl = 'https://api-m.paypal.com/v1/oauth2/token';
   $transactionsUrl = 'https://api-m.paypal.com/v1/reporting/transactions';
   ```

3. Open the page in a browser.

`cred.php` holds the keys to the club's PayPal data. Git ignores it and the deploy skips it, so create it by hand on each machine. Never commit it.

## Run it on your computer

Use PayPal's sandbox so you don't touch the real account. In `cred.php`, use your sandbox app's ID and secret, and change both addresses from `api-m.paypal.com` to `api-m.sandbox.paypal.com`. Then run:

```sh
php -S localhost:8000
```

Open <http://localhost:8000>.

## How it looks

The page loads its styles, logo and phone menu from the main site, `www.fl501st.com`, so it follows changes made in the [flg-website](https://github.com/obsidianslicers/flg-website) repo. Two things to know:

- The menu links and footer text are copied into `index.php`. If they change on the main site, change them here too.
- Styles for this page only, such as the transaction list, are in the `<style>` block in `index.php`.

## Known limits

- **31 days at a time.** This is PayPal's limit.
- **100 transactions at a time.** The page only asks PayPal for the first page of results, which holds 100. For a busy month, choose shorter periods.
- **Up to three hours behind.** PayPal can take that long to list a new transaction.
- **Some transactions are hidden.** Any transaction that PayPal returns without a payer name is not listed.
- **The date boxes reset.** After loading a report they go back to the last 31 days. The "Report Period" line shows the dates you are looking at.
- **No login.** The page doesn't check who is viewing it. If it should be members only, restrict it on the web server.

## If something goes wrong

| What you see | What to check |
| --- | --- |
| A blank page or a server error | `cred.php` is missing or has a typo, or PHP's `curl` extension is off. |
| `Error: No response.` | The server couldn't reach PayPal. Check its internet access and the two addresses in `cred.php`. |
| The page loads with no transactions and a $0.00 balance | There were none in that period, or PayPal refused the request. Check the ID and secret, and that the app has Transaction Search access. |

## Make a change

`main` is protected, so every change goes through a pull request:

1. Create a branch and make your change.
2. Open a pull request. Start its title with a prefix such as `feat:`, `fix:`, `docs:` or `chore:`.
3. Get one approval from someone else, then squash and merge.

## Deployment

Merging to `main` runs [the deploy workflow](.github/workflows/deploy.yml), which checks the PHP for syntax errors and copies the repo to the web server.

It needs these under **Settings > Secrets and variables > Actions**:

| Name | Type | Value |
| --- | --- | --- |
| `LIGHTSAIL_HOST` | Secret | The web server's address |
| `LIGHTSAIL_USER` | Secret | The SSH user |
| `LIGHTSAIL_SSH_KEY` | Secret | That user's private key |
| `DEPLOY_PATH` | **Variable** | Full path of this page's folder on the server |

If `DEPLOY_PATH` is missing, or was saved as a secret, the deploy is skipped.

- **To preview a deploy,** open **Actions > Deploy to FLG site > Run workflow** and leave the dry run box ticked. It lists what would change without changing anything.
- **To undo a deploy,** revert the pull request. The replaced files are also kept in `~/deploy-backups` on the server.
- **To remove a file from the site,** delete it on the server as well. The deploy never deletes anything.
- **New files become public.** The deploy copies everything except this README, `cred.php` and Git's own files, so don't add private notes to the repo.
