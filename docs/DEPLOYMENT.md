# Deployment

## Requirements

| | |
| --- | --- |
| Moodle | 5.2.2 (`2026042002.00`) or later in the 5.2 and 5.3 branches |
| PHP | 8.3 or later within the supported range for your Moodle release |
| PHP extensions | `curl`, `json`, `openssl`, `sodium` (for credential encryption), `intl` (recommended, for currency formatting) |
| Transport | HTTPS with a publicly resolvable domain name |
| Outbound | `https://api.mercadopago.com` and, for split payments, `https://auth.mercadopago.com` |
| Cron | Moodle cron running at least every minute |

`localhost` and bare IP addresses are rejected by Mercado Pago for
`notification_url` and `back_urls`.

## Install

Use the [installable release](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/releases/tag/v1.2.1) and its matching checksum. Back up code, database and Moodle data before replacing any files. Test the restore on a separate site. In a new installation, run these commands from the Moodle root with the downloaded files stored outside the public directory.

```bash
shasum -a 256 -c enrol_mercadopagocpro-1.2.1.zip.sha256 && unzip -q enrol_mercadopagocpro-1.2.1.zip -d public/enrol/
```

After a successful checksum and extraction, complete the installation under **Site administration → Notifications**. Keep **Allow new sales** unchecked. Enable the method through **Site administration → Plugins → Enrolments → Manage enrol plugins** without changing the other methods. Install the [optional block](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v1.0.1) after the enrolment plugin.

### The SDK

The official Mercado Pago PHP SDK ships inside `vendor/mercadopago`. Nothing else
is needed, and there is nothing to install: Moodle requires that a plugin be
installable without an administrator running Composer.

**Do not run Composer inside the plugin directory.** It installs a second copy of
the SDK next to the bundled one. The bundled PHP source is byte-identical to upstream
3.14.0 and `thirdpartylibs.xml` declares it unmodified, so a second copy makes
that declaration false — and the plugin will keep loading the bundle regardless,
leaving you with two versions on disk and no indication of which is in use.

The plugin settings page reports which SDK version was detected, and
`cli/diagnose.php` checks that version against `thirdpartylibs.xml` and reports
any Composer artefacts found in the plugin directory.

## Configure

### 1. Credentials

Preferred, for production: keep them out of the database.

```php
// config.php, before require_once(__DIR__.'/lib/setup.php');
$CFG->enrol_mercadopagocpro = [
    'accesstoken'   => getenv('MERCADOPAGOCPRO_ACCESS_TOKEN'),
    'publickey'     => getenv('MERCADOPAGOCPRO_PUBLIC_KEY'),
    'webhooksecret' => getenv('MERCADOPAGOCPRO_WEBHOOK_SECRET'),
];
```

The environment variables are read directly if `$CFG->enrol_mercadopagocpro` is
absent. Otherwise use the plugin settings page.

The **webhook secret is not the access token**: it is the separate secret
signature shown beside the webhook configuration in *Your integrations*, and it
differs between the test and production applications.

### 2. Webhook URL

Register in *Your integrations ▸ Webhooks*:

```
https://your-site.example/enrol/mercadopagocpro/webhook.php
```

Subscribe to the **Payments** topic. Merchant orders are also handled if you
subscribe to them.

New preferences include `enrolid` and `source_news=webhooks` in `notification_url`. Existing preferences keep their previous URL. Require signature verification and confirm delivery with a test payment on an isolated site.

### 3. Encryption key

Per-course credentials are encrypted with `\core\encryption`, which needs a key
in `$CFG->dataroot/secret/`. The plugin creates it on first use. **Back it up
with your dataroot**: without it, stored per-course credentials are unreadable.

Sites that only use site-wide credentials do not need this.

### 4. Scheduled tasks

Four tasks are installed. The defaults are sensible; the reconciliation one is
the important one.

| Task | Default | Purpose |
| --- | --- | --- |
| `reconcile_payments` | every 10 minutes | Re-queries every non-final transaction. This is what makes a lost webhook harmless |
| `retry_webhooks` | every 5 minutes | Re-processes deferred or failed notifications |
| `process_expirations` | every minute | Standard enrolment expiry and notifications |
| `cleanup_records` | daily at 03:25 | Deletes abandoned checkouts and old log rows |

Verify cron is actually running: **Site administration ▸ Server ▸ Tasks ▸ Task
logs**. A site whose cron is broken will take payments and never enrol anyone.

### 5. Web server

The webhook endpoint must be reachable by Mercado Pago:

- Do not put it behind HTTP basic auth, an IP allowlist, or a WAF rule that
  blocks unknown POST bodies.
- Do not force a login redirect on `/enrol/mercadopagocpro/webhook.php`.
- Allow a request body of at least 64 KB.
- Keep `mod_security` from stripping the `x-signature` and `x-request-id`
  headers.

Everything else in the plugin is a normal authenticated Moodle page.

## Hardening checklist

- [ ] HTTPS everywhere, with HSTS. The plugin refuses to be enabled otherwise.
- [ ] **Require a valid signature** left on. Turning it off means anyone who
      learns a payment id could try to trigger processing — the plugin still
      re-queries the API, so it cannot be tricked into a false enrolment, but
      it can be made to burn API calls.
- [ ] Credentials in `config.php`/environment rather than the database, and
      `config.php` not world-readable.
- [ ] **Verbose logging off**. It is redacted, but it is noisy and it records
      payment ids.
- [ ] Rate limits left at their defaults unless you have a reason.
- [ ] `enrol/mercadopagocpro:viewtransactions` and `:reconcile` granted only to
      the people who need them — the report shows who paid what.
- [ ] Per-course credentials disabled unless you actually run multiple sellers.
- [ ] The encryption key backed up if per-course credentials are on.
- [ ] Log rotation for the server error log.

## Monitoring

Watch these:

- **Task logs** for `reconcile_payments` failures.
- The transaction report filtered to `pending` / `in_process`: a growing pile
  that never resolves means notifications are not arriving *and* reconciliation
  is failing.
- `webhook_rejected` events in the site log. A few are normal (probes); a steady
  stream means a wrong webhook secret.
- `grep enrol_mercadopagocpro /var/log/php-fpm/error.log` for `[ERROR]` lines.

A useful early warning is a transaction with `status = approved` and
`enrolmentstate = none`: that is an approved payment that did not become an
enrolment. It should never happen; if it does, the `lasterror` column says why
(most often an amount mismatch or a full course).

## Upgrading

Pause new sales before updating. Existing provider links may still accept payment. Preserve the method and all existing records. After taking a backup, use a maintenance window to replace the plugin directories with verified releases. Run these commands from the Moodle root.

```bash
php admin/cli/upgrade.php --non-interactive
php admin/cli/purge_caches.php
```

Check both versions, sales settings, current enrolments, transactions, request histories and scheduled tasks before reopening the site. Restore code, data, configuration and database together if rollback is necessary.

## Uninstalling

Uninstalling through **Manage enrol plugins ▸ Uninstall** drops the three plugin
tables, including the payment history. Export the transaction report first if
you need it for accounting.
