# LibreNMS CSR Alerts v0.2.2

[![Sponsor on GitHub](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=githubsponsors&logoColor=white)](https://github.com/sponsors/daryl-peterson) [![Buy Me a Coffee](https://img.shields.io/badge/Buy_Me_a_Coffee-FFDD00?logo=buymeacoffee&logoColor=black)](https://buymeacoffee.com/daryl.peterson)

**Alert Totals by Location** shows an alphabetized button for each city and state with at least one device the viewer can access. Each label starts with the number of open alerts, followed by the location name. Green buttons indicate zero open alerts, and red buttons indicate one or more. Select a button to open the LibreNMS alerts page filtered to all accessible locations in that group. ZIP codes and site details after the state are ignored. Unrecognized locations keep their original labels. The widget refreshes every 60 seconds by default. Use the widget settings to change the interval.

Under **Plugins → CSR Alerts → Device dependencies**, both options default to on. The first excludes faults on unreachable children from widget totals. The second applies the same exclusion to the linked alert list. Keep both options aligned for consistent filtering. A child is unreachable when every configured parent is down. Configure parents under **Devices → Device Dependencies**. These settings affect all CSR widgets and do not change notifications.

It counts one per open fault, including acknowledged faults that are still open. Recovered faults and faults on disabled devices or rules are excluded. If a rule reports several affected entities, each open fault contributes to the total. Devices without an assigned location are omitted.

## Install from Packagist

[CSR Alerts on Packagist](https://packagist.org/packages/daryl-peterson/librenms-csr-alerts) requires PHP 8.4 or later in the 8.x series and LibreNMS plugin interfaces 1.x. The widget targets LibreNMS 26.11 with the AlertFault model and its unreachable filter.

Run these commands as the account that owns and updates LibreNMS. Adjust the installation directory if needed.

```bash
cd /opt/librenms
./lnms plugin:add daryl-peterson/librenms-csr-alerts
./lnms route:clear
```

LibreNMS uses Composer to select a compatible release. No Git checkout or custom Composer repository is needed. To pin version 0.2.2, append `0.2.2` to the `plugin:add` command.

## Use the widget

In LibreNMS, open **Plugins → Plugin Admin** to check that `csr-alerts` is enabled. The plugin is enabled by default. An existing widget stops showing totals while the plugin is disabled.

In LibreNMS, open the CSR dashboard and choose **Edit Dashboard → Add Widgets → Alert Totals by Location**. Resize it to fit the display. The screen should use a signed-in account with permission to view the relevant devices and alerts.

## Remove

Remove the widget from any dashboards that use it. Then run:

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
```

Composer normally symlinks the checkout into the LibreNMS vendor directory. The path repository applies to all Composer projects for this account. To switch back to Packagist, follow the removal steps above, then remove the local repository override before installing from Packagist again.

```bash
composer config --global --unset repositories.librenms-csr-alerts
```

## Support

If CSR Alerts helps your team, you can support its development. [GitHub Sponsors](https://github.com/sponsors/daryl-peterson) · [Buy Me a Coffee](https://buymeacoffee.com/daryl.peterson)

## License

Copyright (c) 2026 Daryl Peterson. Licensed under the [MIT License](LICENSE).
