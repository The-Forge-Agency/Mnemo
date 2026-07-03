<p align="center">
  <img src="public/logo.svg" width="90" alt="Mnemo logo">
</p>

<h1 align="center">Mnemo</h1>

<p align="center">
  <b>La mémoire de ton IA. Un cerveau par projet, accessible partout.</b><br>
  <i>Persistent memory for your AI assistant, plugged in via MCP.</i>
</p>

<p align="center">
  <a href="#-quick-start-hosted">Quick start</a> ·
  <a href="#-self-hosting">Self-hosting</a> ·
  <a href="#-mcp-tools">MCP tools</a> ·
  <a href="#-stack">Stack</a>
</p>

---

Your AI assistant starts from scratch every session. You re-explain the same architecture decisions, the same code conventions, the same project context — ten times. And when you switch computers during the day, your local memory (`CLAUDE.md`, scattered notes) doesn't follow.

**Mnemo fixes that.** It gives your AI a persistent memory, plugged into your editor (Claude Code, Claude Desktop, Cursor, any MCP client) through a simple MCP server:

- 🧠 **One brain per project** — memory is isolated per git repo, zero context leaking between projects.
- 🔌 **One URL = one project** — the MCP URL carries the project token. Your `.mcp.json` lives in the repo, so every one of your machines points at the same brain.
- 🤖 **The AI manages it alone** — it saves decisions, conventions, preferences, facts, references and TODOs as they emerge, and reloads them at session start with `get_context`.
- 🖥 **A dashboard to stay in control** — read, edit, tag and delete everything the AI remembered. You decide what it retains.
- 💜 **Open source & 100% free** — hosted plug-and-play by us, or self-hosted from this repo. No paid plan, never a paywall on your memory. Funded by [donations](https://buymeacoffee.com/tfa.the.forge.agency).

```jsonc
// .mcp.json — paste it, you're plugged in
{
  "mcpServers": {
    "mnemo": {
      "type": "http",
      "url": "https://your-mnemo-instance.test/mcp/prj_xxxxxxxxxxxxxxxx"
    }
  }
}
```

## 🚀 Quick start (hosted)

1. **Sign in with GitHub** on the hosted instance.
2. **Create a project** — name it, optionally link the git repo.
3. **Copy the `.mcp.json` config** (one click) to the root of your repo.
4. Talk to your AI, normally. It saves and recalls the project context by itself.

That's it — under 30 seconds. Same URL on every machine = same memory.

### Connect your AI client

The onboarding shows a ready-to-copy setup for each client. In short:

| Client | Setup |
|---|---|
| **Claude Code** | `.mcp.json` at the repo root (snippet above), or `claude mcp add --transport http mnemo <your-url>` |
| **Cursor** | `.cursor/mcp.json` in the repo (or `~/.cursor/mcp.json` globally) with `{"mcpServers": {"mnemo": {"url": "<your-url>"}}}`, then enable it in Cursor Settings → MCP |
| **Claude Desktop** | Settings → Connectors → *Add custom connector* → name `mnemo`, paste the URL |
| **Any MCP agent** | Streamable HTTP transport — the URL is all you need, the project token is embedded in it (Windsurf, Zed, VS Code Copilot MCP, custom SDK agents…) |

## 🛠 Self-hosting

Same codebase as the hosted instance — everything is driven by environment variables, no hidden "enterprise" fork. Your server, your data.

### Requirements

- PHP **8.3+** with the `sqlite3` extension
- [Composer](https://getcomposer.org)
- Node.js **20+** (build only)

### Install

```bash
git clone https://github.com/the-forge-agency/mnemo.git
cd mnemo
composer run setup
```

`composer run setup` installs dependencies, creates `.env`, generates the app key, creates the SQLite database, runs migrations and builds the assets.

### Configure GitHub OAuth (dashboard login)

The dashboard authenticates through GitHub. [Create an OAuth app](https://github.com/settings/developers) with:

| Field | Value |
|---|---|
| Homepage URL | `http://localhost:8000` |
| Authorization callback URL | `http://localhost:8000/auth/github/callback` |

Then fill in your `.env`:

```dotenv
APP_URL=http://localhost:8000
GITHUB_CLIENT_ID=your-client-id
GITHUB_CLIENT_SECRET=your-client-secret
```

### Run

```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000), sign in with GitHub, create your first brain. For local development with hot reload, use `composer run dev` instead.

> [!NOTE]
> The MCP endpoint (`/mcp/{project-token}`) is authenticated by the per-project token in the URL — no extra setup needed. Point your editor's `.mcp.json` at your own instance and you're done.

### Production notes

- Works on any PHP host ([Laravel Forge](https://forge.laravel.com), [Laravel Cloud](https://cloud.laravel.com), a VPS…).
- SQLite is perfect for a solo instance; set the usual `DB_*` variables to use MySQL instead.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and point `APP_URL` at your domain (it's used to generate the MCP URLs).
- Optional UI links: `MNEMO_GITHUB_REPO_URL`, `MNEMO_COFFEE_URL`.

## 🧰 MCP tools

The server exposes six tools to the AI:

| Tool | What it does |
|---|---|
| `get_context` | Everything the project brain knows, in one call. Meant for session start. |
| `save_memory` | Save a typed memory (`decision`, `convention`, `preference`, `todo`, `reference`, `fact`) with tags. |
| `search_memory` | Full-text search across titles, contents and tags. |
| `list_memories` | List memories, filterable by type or tag. |
| `update_memory` | Fix or update an existing memory. |
| `delete_memory` | Forget a memory for good. |

Memories are Markdown, tagged, and scoped to one project. The dashboard lets you do all of the above by hand too, and can export a project's full memory as a portable Markdown file.

### Slash commands (MCP prompts)

The server also ships four prompts — in Claude Code they show up as slash commands (`/mnemo:*`), other clients expose them in their prompt picker:

| Prompt | What it does |
|---|---|
| `init` | Bootstrap a fresh brain: the AI explores the repo and seeds the memory (stack, conventions, decisions, references). |
| `load` | Start-of-session: load the whole context and apply conventions & preferences. |
| `remember <fact>` | Save one fact, properly typed, tagged and deduplicated. |
| `recap` | End-of-session: persist the durable decisions and facts that emerged in the conversation. |

**Signal, not noise** — the server instructs the AI to only save durable, reusable context (decisions + rationale, conventions, preferences…) and refuses duplicate titles, pointing the AI to `update_memory` instead.

## 🔒 Security

- **One brain per project, strictly isolated** — every MCP call is scoped by the project token; a token can never read or write another project's memories.
- **Encrypted at rest** — memory titles and contents are encrypted in the database with the instance's `APP_KEY` (Laravel `encrypted` cast). A leaked DB dump or backup exposes no memory content. Self-hosters: back up your `APP_KEY`, without it the memories are unreadable.
- **Revocable tokens** — 128-bit random tokens, regenerable in one click from the dashboard ("Régénérer le token") if a URL ever leaks.
- **Secrets are allowed, thoughtfully** — since memories are encrypted at rest with per-project keys, you can ask the AI to remember credentials (API keys, tokens). The server still nudges it to prefer a pointer ("the key lives in `.env` as `STRIPE_SECRET`") when that's enough, because anything saved gets loaded back into future AI context.

## 🧱 Stack

[Laravel 13](https://laravel.com) · [Livewire 4](https://livewire.laravel.com) · [laravel/mcp](https://laravel.com/docs/mcp) (streamable HTTP) · [Socialite](https://laravel.com/docs/socialite) (GitHub OAuth) · [Tailwind CSS 4](https://tailwindcss.com) · SQLite/MySQL

## ✅ Tests

```bash
php artisan test
```

## 🤝 Contributing & support

Issues and PRs welcome. If Mnemo saves you from re-explaining your architecture one more time, you can [buy us a coffee](https://buymeacoffee.com/tfa.the.forge.agency) ☕.

Project **#09/52** of the [52 apps challenge](https://github.com/the-forge-agency) by The Forge.

## 📄 License

Open-sourced under the [MIT license](LICENSE).
