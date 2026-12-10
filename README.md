# Sign files

✔ Sign pdf files via [Documenso](https://documenso.com/).

This app is integrated into the files list (Files app).

Files can optionally be signed with Documenso.

## Settings

In the Connected apps personal settings section, you can add your Documenso credentials (Instance URL & API Token).
Once the credentials are added, the 'Sign Document' option will become available in the dropdown menu for files.

## Audit log

With the Auditing / Logging app (`admin_audit`) enabled, these actions are written to the audit log. On Nextcloud 36 and later each entry also carries its operation id.

| Operation | Logged when |
| --- | --- |
| `integration_documenso.account.connected` | A user saves a Documenso API token (user id and instance URL are logged, never the token) |
| `integration_documenso.account.disconnected` | A user removes their Documenso API token |
| `integration_documenso.file.sent_for_signature` | A file is sent to Documenso for signature (file id, number of recipients, recipient user ids) |
| `integration_documenso.document.distributed` | A Documenso document is distributed to its recipients |

## Screenshots

![1](https://github.com/nextcloud/integration_documenso/blob/main/img/screenshot_documenso_1.png?raw=true)
![2](https://github.com/nextcloud/integration_documenso/blob/main/img/screenshot_documenso_2.png?raw=true)
![3](https://github.com/nextcloud/integration_documenso/blob/main/img/screenshot_documenso_3.png?raw=true)
![4](https://github.com/nextcloud/integration_documenso/blob/main/img/screenshot_documenso_4.png?raw=true)
