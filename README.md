# LibreNMS CSR Alerts v0.3.4

[![Sponsor on GitHub](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=githubsponsors&logoColor=white)](https://github.com/sponsors/daryl-peterson) [![Buy Me a Coffee](https://img.shields.io/badge/Buy_Me_a_Coffee-FFDD00?logo=buymeacoffee&logoColor=black)](https://buymeacoffee.com/daryl.peterson)

CSR Alerts gives customer service teams a dashboard for answering two questions. Which areas have open alerts? What can we tell customers about a known outage?

[Project homepage](https://daryl-peterson.github.io/librenms-csr-alerts/) · [Setup guide](https://daryl-peterson.github.io/librenms-csr-alerts/guide.html)

| Dashboard widget | What it shows | Who can see it |
| --- | --- | --- |
| **Active Outage Bulletins** | Announcements published by plugin administrators | Everyone with alert access, regardless of device permissions |
| **Alert Totals by Location** | Open fault counts grouped by city and state | Users with alert access, limited to devices they can view |

[Install or upgrade](#install-or-upgrade) · [Set up a dashboard](#set-up-a-dashboard) · [Manage bulletins](#manage-bulletins) · [Configure dependencies](#device-dependencies) · [Troubleshooting](#troubleshooting) · [Screen Shots](#screen-shots)

## Install or upgrade

Version 0.3.4 defaults to `librenms_plugin_db`, the **existing shared plugin database** used by Device Backups. CSR Alerts owns two tables there, `csr_outages` and `csr_alerts_migrations`. Location totals still read LibreNMS data. Device Backups does not need to be installed.

### Requirements

- PHP 8.4 or later in the 8.x series, PDO MySQL and `librenms/plugin-interfaces` 1.x.
- LibreNMS with the `AlertFault` model and its `unreachable` filter. The plugin targets LibreNMS 26.11.
- An existing MySQL or MariaDB plugin database with a different name from the core LibreNMS database. Use the same host, port and database as Device Backups. The CSR Alerts account needs to read and write its own tables and create tables and indexes during setup. It does not need access to backup contents.
- Run commands as the LibreNMS service account. Adjust `/opt/librenms` for your installation.

### First install or upgrade from 0.2.x or 0.3.0

Back up both databases and pause bulletin edits during the upgrade. Confirm [Packagist](https://packagist.org/packages/daryl-peterson/librenms-csr-alerts) lists v0.3.4 or a later compatible release. Earlier versions do not have the new upgrade command.

```bash
cd /opt/librenms
./lnms plugin:add daryl-peterson/librenms-csr-alerts '^0.3.4' && ./lnms route:clear
```

Confirm `csr-alerts` is enabled under **Plugins → Plugin Admin**. Open **Plugins → CSR Alerts → Settings** as a plugin administrator. The Plugin tab shows the author and version. Settings contains database and device dependency controls.

1. Check **Database Settings**. If no saved login or `PLUGIN_DB_DATABASE` override is present, the database name defaults to `librenms_plugin_db`. CSR Alerts reads `PLUGIN_DB_HOST`, `PLUGIN_DB_PORT`, `PLUGIN_DB_DATABASE`, `PLUGIN_DB_USERNAME` and `PLUGIN_DB_PASSWORD` from the LibreNMS environment. It does not copy credentials saved in Device Backups.
2. To use a separate login, enter the shared host, port, database name, CSR Alerts username and password. Select **Test and Save Settings**. A failed connection leaves the previous login unchanged. Saved connection details are encrypted with the LibreNMS application key. Keep that key backed up. Use HTTPS when submitting credentials.
3. Select **Test Migrations**. This checks connectivity, migration history and table structure without changing the schema or copying records. It cannot prove the account has permission to create tables.
4. If prompted, select **Run Database Upgrade**. This applies only pending CSR Alerts migrations. Test again to confirm the database is up to date. The upgrade button disappears when the check passes.
5. Verify **Active Outages** and **History** before resuming edits. The first migration from 0.3.0 copies active and resolved records, preserving IDs and revisions. It retains the original LibreNMS table as a snapshot. Later edits are written only to the plugin database.

Do not use the old 0.3.0 `artisan migrate --path` instructions. For a configured installation, the CLI equivalents are below. The check returns a nonzero exit status unless the database is ready.

```bash
cd /opt/librenms
./lnms csr-alerts:migrate --check
./lnms csr-alerts:migrate
./lnms csr-alerts:migrate --check
```

### Future Packagist updates

From v0.3.1 onward, run this command from the LibreNMS directory.

```bash
./lnms csr-alerts:upgrade
```

It requests a compatible 0.3.x release, clears the route cache and runs CSR Alerts migrations in a fresh process. If the package update fails, the command stops. If only the migration fails, correct the connection or permissions and retry `./lnms csr-alerts:migrate`.

The standard LibreNMS daily update also checks pending CSR Alerts migrations after a successful, unscoped `migrate --force --no-interaction` while the plugin is enabled. A direct Composer update or `plugin:add` alone does not perform this step. Normal page views never run migrations.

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

Use a comma between city and state. For example, `Clifton, Texas` groups under `CLIFTON, TX`, while `Clifton Texas` keeps its original label.

The widget recognizes US state names and two-letter abbreviations, including DC. It ignores details after a recognized state and keeps unrecognized labels intact. Devices without a location are omitted.

Each open fault counts separately, including acknowledged faults. A single rule can contribute several faults. Recovered faults and faults on disabled devices or disabled rules are excluded.

### Device dependencies

Configure parent relationships under **Devices → Device Dependencies**. A child is unreachable when all its configured parents are down. If any parent is up, or the device has no parents, the dependency filter keeps its faults.

Under **Plugins → CSR Alerts → Settings**, both settings default to enabled.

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
| The widget requests an upgrade | Open **Settings → Test Migrations**. Confirm the selected database before using **Run Database Upgrade**. |
| Database connection fails | Check the shared database name, credentials and grants. A saved CSR login overrides environment defaults. Re-enter the password if the application key changed. |
| Migration history disagrees with the table, or import reports conflicting IDs | Stop and compare both databases with your backups. The upgrade will not overwrite conflicting records. Avoid deleting migration history or dropping tables. |
| Another upgrade is running | Wait for it to finish, then test migrations again. |
| A bulletin remains after service returns | Resolve it manually in **Active Outages**, then wait for the next widget refresh. |
| Child faults still appear | Check the parent relationships, each parent's current state and both dependency settings. |

## Remove

Remove both widgets from any dashboards that use them. Run the following commands to uninstall the package. Both CSR tables remain in the shared database. Keep them when reinstalling. Do not delete the shared database.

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
./lnms route:clear
./lnms csr-alerts:migrate
```

For later local updates, pull the checkout, clear the route cache and run `./lnms csr-alerts:migrate`. The Packagist upgrade command refuses a symlinked checkout. Composer normally symlinks the checkout into the LibreNMS vendor directory. The path repository applies to all Composer projects for this account. To switch back to Packagist, follow the removal steps above, then remove the local repository override before installing from Packagist again.

```bash
composer config --global --unset repositories.librenms-csr-alerts
```

## Tests and coverage

Run these commands in the plugin checkout with PHP 8.4 or 8.5, PDO SQLite and Composer development dependencies. The unit suite covers location parsing and dependency settings and can run without LibreNMS.

```bash
composer install
vendor/bin/phpunit --testsuite unit
```

The full suite loads classes from a LibreNMS checkout with its Composer dependencies installed. It defaults to `/opt/librenms`. Set `LIBRENMS_ROOT` if your checkout lives elsewhere. Feature tests use a separate Laravel application and two independent in-memory SQLite databases. They do not need a running web server or access to your live databases.

```bash
composer test
```

With PCOV enabled for CLI PHP, run `composer coverage`. With Xdebug, run `XDEBUG_MODE=coverage composer coverage`. The command writes `.coverage/clover.xml` and fails below **80% line coverage** across `src/`, `routes/` and `database/migrations/`. Blade templates are outside this metric. Check browser layout and dashboard interaction separately.

## Support

If CSR Alerts helps your team, you can support its development. [GitHub Sponsors](https://github.com/sponsors/daryl-peterson) · [Buy Me a Coffee](https://buymeacoffee.com/daryl.peterson)

## License

Copyright (c) 2026 Daryl Peterson. Licensed under the [MIT License](LICENSE).

## Screen Shots

### CSR dashboard

![Active Outage Bulletins above Alert Totals by Location, with no active bulletins and zero open faults at every displayed location](screenshots/dashboard.png)

### Create an outage

![Create Outage form with status, affected areas, customer message, start time and optional estimated restoration time](screenshots/create_outage.png)

### Plugin settings

![CSR Alerts v0.3.2 settings showing an up-to-date plugin database, the Test Migrations button and both dependency filters enabled](screenshots/settings.png)
