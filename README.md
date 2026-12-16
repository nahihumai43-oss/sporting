# GitHub Sports JSON generator

This converts the supplied PHP mapping/filtering behavior to a GitHub Actions-generated static JSON.

## Setup
1. Upload `generate_sports.py`, `channels.json`, and `.github/workflows/sports.yml` into the root of your own GitHub repo, preserving folders.
2. Go to **Actions → Update Sports JSON → Run workflow** for the first run.
3. The workflow stores `api/sports.json` and checks the source every 30 minutes (17 and 47 UTC).
4. The raw JSON location in a public repo will be:
   `https://raw.githubusercontent.com/USERNAME/REPOSITORY/main/api/sports.json`

The workflow must be on the default branch to run on schedule. Configure repo Settings → Actions → General → Workflow permissions so `GITHUB_TOKEN` can write contents, if needed.

## Fields
Each channel has `id`, `title`, `stream_url`, `logo_url`, `format`, `category`, `is_live`, optional `headers.Cookie`, and optional `clear_keys`.

The logic filters unsupported IDs, non-HTTPS or non-MPD URLs, expired cookies, and unsafe cookie values. Missing or unreachable source data does not overwrite an existing JSON file with an empty array.

**Security / rights:** `headers.Cookie` and `clear_keys` are authentication/DRM-related values. A publicly accessible raw JSON makes those values public. Only export them if you have the rights to distribute them; a private repository should be preferred for sensitive values, and a client-facing authenticated backend is recommended for playback authorization.

Scheduled workflows may start late; 30 minutes is a requested cadence, not a real-time guarantee. Signed cookies can expire between updates.
