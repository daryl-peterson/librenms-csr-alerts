# LibreNMS CSR Alerts v0.3.0

[![Sponsor on GitHub](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=githubsponsors&logoColor=white)](https://github.com/sponsors/daryl-peterson) [![Buy Me a Coffee](https://img.shields.io/badge/Buy_Me_a_Coffee-FFDD00?logo=buymeacoffee&logoColor=black)](https://buymeacoffee.com/daryl.peterson)

CSR Alerts gives customer service teams a dashboard for answering two questions. Which areas have open alerts? What can we tell customers about a known outage?

| Dashboard widget | What it shows | Who can see it |
| --- | --- | --- |
| **Active Outage Bulletins** | Announcements published by plugin administrators | Everyone with alert access, regardless of device permissions |
| **Alert Totals by Location** | Open fault counts grouped by city and state | Users with alert access, limited to devices they can view |

[Install or upgrade](#install-or-upgrade) · [Set up a dashboard](#set-up-a-dashboard) · [Manage bulletins](#manage-bulletins) · [Configure dependencies](#device-dependencies) · [Troubleshooting](#troubleshooting)

## Install or upgrade

Version 0.3.0 adds outage management, resolved history and the **Active Outage Bulletins** widget. It requires a new database table. Existing location widgets can stay on the dashboard.

### Requirements

- PHP 8.4 or later in the 8.x series and `librenms/plugin-interfaces` 1.x.
- A LibreNMS installation with the `AlertFault` model and its `unreachable` filter. The plugin targets LibreNMS 26.11.
- Access to the account that owns and updates LibreNMS. Run the commands as that account and adjust `/opt/librenms` if necessary.

### Packagist installation and upgrades from 0.2.x

Check that [Packagist](https://packagist.org/packages/daryl-peterson/librenms-csr-alerts) lists v0.3.0 or a later 0.3.x release. For a fresh install or an upgrade from 0.2.x, use the same commands. Specifying `^0.3.0` lets Composer select compatible 0.3.x releases even if the previous installation was pinned to 0.2.x.

```bash
cd /opt/librenms
./lnms plugin:add daryl-peterson/librenms-csr-alerts '^0.3.0'
composer show daryl-peterson/librenms-csr-alerts
```

Confirm that the installed version is 0.3.x before continuing. If Composer reports `dev-main` from a local path, see [Local development](#local-development).

```bash
cd /opt/librenms
php artisan migrate --path=vendor/daryl-peterson/librenms-csr-alerts/database/migrations --force
./lnms route:clear
```

The migration command runs only this plugin's pending migrations. It creates `csr_outages` on first use. If LibreNMS already applied it, “Nothing to migrate” is expected.

Open **Plugins → Plugin Admin** and confirm that `csr-alerts` is enabled. As a plugin administrator, open **Plugins → CSR Alerts → Active Outages** to verify the page loads.

## Set up a dashboard

1. Open a dashboard you can edit and select **Edit Dashboard → Add Widgets**.
2. Add **Active Outage Bulletins**. Place it above **Alert Totals by Location** so staff can read the latest announcements first.
3. Add **Alert Totals by Location** if it is not already on the dashboard. Resize both widgets to fit.

Both widgets refresh every 60 seconds by default. Change each interval in the widget's settings. An empty bulletin list means no announcements are active. Check the location totals separately for open faults.

## Manage bulletins

Open **Plugins → CSR Alerts** with the `plugin.admin` permission. Administrators can also select **Manage outages** in the widget.

> **Audience:** Everyone with alert access can read the affected areas and customer message, including users with limited device access. Keep internal troubleshooting notes, customer details and credentials out of bulletins.

### Publish an announcement

1. Select **Create Outage** and choose **Outage**, **Degraded service** or **Scheduled maintenance**.
2. Enter the affected areas and a customer message. Areas are free text, so you can cover multiple cities in one bulletin. They do not restrict who sees it.
3. Set the start time in the timezone shown on the form. Only scheduled maintenance can start in the future. Its announcement appears immediately.
4. If you have an estimated restoration time, enter a time after the start. Leave it blank to show **Restoration time unknown**.
5. Select **Publish bulletin**. The announcement appears on the next dashboard refresh.

**Example customer message for Carlton and Hamilton, TX**

> A damaged fiber line is affecting internet service in Carlton and Hamilton. Crews are repairing the line. We expect to provide another update by 2 PM Central.

### Update or resolve an outage

- Under **Active Outages**, choose **Edit**, revise the message or estimate and select **Publish update**. The most recently updated bulletin appears first.
- If another administrator changed the bulletin, review the latest version before submitting again. The plugin prevents stale edits from overwriting it.
- An expired estimate displays **Estimate passed**. The bulletin stays active until an administrator selects **Resolve → Confirm resolution**.
- **History** shows resolved bulletins with their final message, resolution time and last editor. It does not store every edit.

Bulletins are manual. Publishing or resolving one does not change device faults, send notifications or post to Slack. A device recovery does not close a bulletin.

## Alert Totals by Location

Each button shows the number of open faults followed by the location. Green means zero and red means one or more. Select a button to open the alert list for the accessible sites in that group.

| Device location | Dashboard group |
| --- | --- |
| Carlton, TX 76436 | CARLTON, TX |
| Carlton, Texas - Tower 2 | CARLTON, TX |
| Carlton, MN | CARLTON, MN |
| West warehouse | West warehouse |

The widget recognizes US state names and two-letter abbreviations, including DC. It ignores details after a recognized state and keeps unrecognized labels intact. Devices without a location are omitted.

Each open fault counts separately, including acknowledged faults. A single rule can contribute several faults. Recovered faults and faults on disabled devices or disabled rules are excluded.

### Device dependencies

Configure parent relationships under **Devices → Device Dependencies**. A child is unreachable when all its configured parents are down. If any parent is up, or the device has no parents, the dependency filter keeps its faults.

Under **Plugins → CSR Alerts → Plugin**, both settings default to enabled.

| Setting | Effect |
| --- | --- |
| Respect device dependencies in dashboard totals | Excludes faults on unreachable children from location counts. |
| Hide unreachable child devices in the linked alert list | Applies the same exclusion when opening a location button. |

Keep both settings aligned and select **Save settings**. These options affect location widgets and their links only. They leave bulletins and LibreNMS notification rules unchanged.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| CSR Alerts is missing from the Plugins menu | Confirm the plugin is enabled and your account has `plugin.admin`. Dashboard viewers do not need this permission. |
| Active Outage Bulletins is missing from Add Widgets | Check the installed version, clear the route cache using the installation command and reload the dashboard editor. |
| LibreNMS reports a missing `csr_outages` table | Run the plugin migration from the installation section. If the migration directory is missing, verify the installed package version first. |
| A bulletin remains after service returns | Resolve it manually in **Active Outages**, then wait for the next widget refresh. |
| Child faults still appear | Check the parent relationships, each parent's current state and both dependency settings. |

## Remove

Remove both widgets from any dashboards that use them. Run the following commands to uninstall the package. The `csr_outages` table and its history remain in the database.

```bash
cd /opt/librenms
./lnms plugin:remove daryl-peterson/librenms-csr-alerts
./lnms route:clear
```

## Local development

Use this alternative installation only when working on the plugin source. Run it from the root of a local CSR Alerts checkout on the `main` branch. The LibreNMS PHP process needs read access to the checkout and traversal access to its parent directories.

```bash
composer config --global repositories.librenms-csr-alerts path "$PWD"
cd /opt/librenms
./lnms plugin:add daryl-peterson/librenms-csr-alerts dev-main
php artisan migrate --path=vendor/daryl-peterson/librenms-csr-alerts/database/migrations --force
./lnms route:clear
```

Composer normally symlinks the checkout into the LibreNMS vendor directory. The path repository applies to all Composer projects for this account. To switch back to Packagist, follow the removal steps above, then remove the local repository override before installing from Packagist again.

```bash
composer config --global --unset repositories.librenms-csr-alerts
```

## Tests and coverage

Run these commands in the plugin checkout with PHP 8.4 or 8.5, PDO SQLite and Composer development dependencies. The unit suite covers location parsing and dependency settings and can run without LibreNMS.

```bash
composer install
vendor/bin/phpunit --testsuite unit
```

The full suite loads classes from a LibreNMS checkout with its Composer dependencies installed. It defaults to `/opt/librenms`. Set `LIBRENMS_ROOT` if your checkout lives elsewhere. Feature tests use a separate Laravel application and an in-memory SQLite database. They do not need a running web server or access to your LibreNMS database.

```bash
composer test
```

With PCOV enabled for CLI PHP, run `composer coverage`. With Xdebug, run `XDEBUG_MODE=coverage composer coverage`. The command writes `.coverage/clover.xml` and fails below **80% line coverage** across `src/`, `routes/` and `database/migrations/`. Blade templates are outside this metric. Check browser layout and dashboard interaction separately.

## Support

If CSR Alerts helps your team, you can support its development. [GitHub Sponsors](https://github.com/sponsors/daryl-peterson) · [Buy Me a Coffee](https://buymeacoffee.com/daryl.peterson)

## License

Copyright (c) 2026 Daryl Peterson. Licensed under the [MIT License](LICENSE).
