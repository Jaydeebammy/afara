# Changelog

All notable changes to Afara are listed here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow
[Semantic Versioning](https://semver.org/).

## [1.0.0] - 2026-12-11

First stable release.

### Added

- MCP server on the official WordPress MCP Adapter with six tools: site context,
  source file reading, directory listing, Elementor document inspection, and
  Elementor text and image draft edits.
- Off-by-default access with an exact hostname domain lock, checked on every
  request and every tool call.
- Application Password authentication and optional OAuth 2.1 sign-in with PKCE,
  dynamic client registration, a consent screen, refresh token rotation,
  revocation and device sign-in (RFC 8628).
- Guarded Elementor draft editing with checksum checks, per-document locks,
  respect for WordPress editor locks and a revision backup before every save.
- `AFARA_ALLOW_PRODUCTION_EDITS` constant to allow draft edits on production sites.
- Activity log of allowed and refused requests, with account, connection and reason.
- Connections screen to review and revoke Application Passwords and OAuth apps.
- Quiet mode to hide Afara from administrators who aren't on a chosen list.
- Safe mode, which turns on automatically if a save or verification fails.
- Settings, Connect, Abilities, Activity Log and Sandbox admin screens with shared
  navigation and accessible status panels.
- CI on PHP 8.1, 8.3 and 8.4, plus integration tests against real WordPress with
  the MCP Adapter and Elementor, and an installable plugin ZIP on every build.

[1.0.0]: https://github.com/Jaydeebammy/afara/releases/tag/v1.0.0
