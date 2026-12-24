# LibreNMS CSR Alerts v0.2.1

[![Sponsor on GitHub](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=githubsponsors&logoColor=white)](https://github.com/sponsors/daryl-peterson) [![Buy Me a Coffee](https://img.shields.io/badge/Buy_Me_a_Coffee-FFDD00?logo=buymeacoffee&logoColor=black)](https://buymeacoffee.com/daryl.peterson)

**Alert Totals by Location** shows an alphabetized button for each city and state with at least one device the viewer can access. Each label starts with the number of open alerts, followed by the location name. Green buttons indicate zero open alerts, and red buttons indicate one or more. Select a button to open the LibreNMS alerts page filtered to all accessible locations in that group. ZIP codes and site details after the state are ignored. Unrecognized locations keep their original labels. The widget refreshes every 60 seconds by default. Use the widget settings to change the interval.

Under **Plugins → CSR Alerts → Device dependencies**, both options default to on. The first excludes faults on unreachable children from widget totals. The second applies the same exclusion to the linked alert list. Keep both options aligned for consistent filtering. A child is unreachable when every configured parent is down. Configure parents under **Devices → Device Dependencies**. These settings affect all CSR widgets and do not change notifications.

It counts one per open fault, including acknowledged faults that are still open. Recovered faults and faults on disabled devices or rules are excluded. If a rule reports several affected entities, each open fault contributes to the total. Devices without an assigned location are omitted.

## Install in the local development checkout

This package targets the LibreNMS 26.11 development checkout with the `alert_faults` model. Run these commands as the account that owns and updates LibreNMS.

```bash
cd /opt/librenms
composer config --global --json repositories.librenms-csr-alerts \
  '{"type":"path","url":"/home/daryl/Dropbox/Websites/librenms-csr-alerts","only":["daryl-peterson/librenms-csr-alerts"],"options":{"symlink":true}}'
./lnms plugin:add daryl-peterson/librenms-csr-alerts dev-main
./lnms route:clear
```

The Composer path repository creates the live source symlink under `/opt/librenms/vendor/daryl-peterson/`. The global repository entry lets LibreNMS find this local package when it reinstalls plugins during updates. The LibreNMS PHP process needs read access to the project and traversal access to its parent directories.

## Use the widget

In LibreNMS, open **Plugins → Plugin Admin** to check that `csr-alerts` is enabled. The plugin is enabled by default. An existing widget stops showing totals while the plugin is disabled.

In LibreNMS, open the CSR dashboard and choose **Edit Dashboard → Add Widgets → Alert Totals by Location**. Resize it to fit the display. The screen should use a signed-in account with permission to view the relevant devices and alerts.

## Remove

Remove the widget from any dashboards that use it. Then run:

```bash
cd /opt/librenms
./lnms plugin:remove daryl-peterson/librenms-csr-alerts
composer config --global --unset repositories.librenms-csr-alerts
./lnms route:clear
```

## Support

If CSR Alerts helps your team, you can support its development. [GitHub Sponsors](https://github.com/sponsors/daryl-peterson) · [Buy Me a Coffee](https://buymeacoffee.com/daryl.peterson)

## License

Copyright (c) 2026 Daryl Peterson. Licensed under the [MIT License](LICENSE).
