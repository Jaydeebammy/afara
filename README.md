# Afara

[![CI](https://github.com/Jaydeebammy/afara/actions/workflows/ci.yml/badge.svg)](https://github.com/Jaydeebammy/afara/actions/workflows/ci.yml)
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.9%2B-21759b)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4)
![License](https://img.shields.io/badge/license-GPL--2.0--or--later-green)

Afara (Yoruba for "bridge") connects AI agents to a WordPress site over the
[Model Context Protocol](https://modelcontextprotocol.io). It is built on the
WordPress Abilities API and the official
[WordPress MCP Adapter](https://github.com/WordPress/mcp-adapter), and it is
permission-gated at every step: agents can inspect a site and make controlled
Elementor draft edits, and nothing else.

## Features

- **Six MCP tools:** site context, theme and plugin source reading, directory
  listing, Elementor document inspection, and guarded Elementor text and image edits.
- **Off by default.** Nothing is exposed until an administrator enables Afara and
  sets a domain lock that must match the site's hostname exactly.
- **Two ways to sign in:** WordPress Application Passwords, or optional OAuth 2.1
  with PKCE, a consent screen, revocable grants and device sign-in (RFC 8628).
- **Safe editing.** Elementor edits are draft-only, checksum-protected, locked per
  document and backed up as a WordPress revision before every save. Afara never
  publishes.
- **Activity log** of every request, including refused ones, with the account,
  connection and reason.
- **Connections screen** to see and revoke every Application Password and OAuth app.
- **Quiet mode** to hide Afara's menu from administrators you don't list.
- **No arbitrary PHP execution and no file writes,** by design.

## Requirements

- WordPress 6.9 or newer
- PHP 8.1 or newer
- [WordPress MCP Adapter](https://github.com/WordPress/mcp-adapter) 0.7.1 or newer, installed and active
- HTTPS
- Elementor 3.35+ (only for the Elementor tools)

## Installation

1. Download `afara.zip` from the [latest release](https://github.com/Jaydeebammy/afara/releases/latest).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, upload the ZIP and activate it.
3. Install and activate the official WordPress MCP Adapter if it isn't already.

## Quick start

1. Open **Afara → Settings**, confirm the domain lock matches your site's hostname,
   and turn on AI access.
2. Create a dedicated Application Password under **Users → Profile**, or turn on
   **OAuth sign-in** in Settings for apps that support it.
3. Open **Afara → Connect** and copy the MCP endpoint, usually
   `https://your-site.example/wp-json/afara/v1/mcp`.
4. Add the endpoint to your MCP client. For clients that use a local STDIO bridge:

   ```json
   {
     "mcpServers": {
       "afara": {
         "command": "npx",
         "args": ["-y", "@automattic/mcp-wordpress-remote@latest"],
         "env": {
           "WP_API_URL": "https://your-site.example/wp-json/afara/v1/mcp",
           "WP_API_USERNAME": "your-wordpress-username",
           "WP_API_PASSWORD": "<application-password>"
         }
       }
     }
   }
   ```

Full connection details are in [docs/MCP.md](docs/MCP.md).

## Tools

| MCP tool | What it does | Access |
| --- | --- | --- |
| `afara-site-context` | WordPress version, PHP version and active theme | Read |
| `afara-read-file` | Read a theme or plugin source file, with size and range limits | Read |
| `afara-list-directory` | List a theme or plugin directory | Read |
| `afara-elementor-document` | Read an Elementor post or page and its checksum | Read |
| `afara-elementor-update-text` | Edit a heading, text or button widget on a draft | Write |
| `afara-elementor-update-image` | Swap an image widget for a media library attachment on a draft | Write |

Read tools need an administrator account and a matching domain lock. Write tools
also need write mode on (Settings → Read-only mode off), safe mode off, and an
editable environment.

## Enabling edits on a production site

Elementor edits work out of the box when `WP_ENVIRONMENT_TYPE` is `local`,
`development` or `staging`. To allow them on a production site, add this to
`wp-config.php`:

```php
define('AFARA_ALLOW_PRODUCTION_EDITS', true);
```

Edits stay draft-only, so a person still reviews and publishes every change.
See [docs/ELEMENTOR.md](docs/ELEMENTOR.md).

## Security

Every request is checked for HTTPS, WordPress authentication, the
`manage_options` capability, the enabled switch and the domain lock, and each tool
runs its own permission check again. File reads reject traversal, symlinks, hidden
entries and sensitive filenames. OAuth tokens are stored only as hashes and are
read-only. Read the full model in [SECURITY.md](SECURITY.md).

## Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [Connecting an MCP client](docs/MCP.md)
- [Elementor editing](docs/ELEMENTOR.md)
- [Testing](docs/TESTING.md)
- [Changelog](CHANGELOG.md)

## Development

```bash
bash tests/run.sh             # syntax checks and unit tests
bash scripts/package.sh       # build an installable afara.zip
```

GitHub Actions runs the unit tests on PHP 8.1, 8.3 and 8.4, and runs integration
tests against real WordPress installs with the MCP Adapter and Elementor.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

Built by [Daniel Jesugoroye](https://daniel-ayobami.framer.website).
