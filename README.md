<p align="center"><img src="docs/logo.webp" alt="Mentari Waste" width="320"></p>

<p align="center"><strong>See rubbish? Snap it. We'll clear it.</strong></p>

<p align="center">A community waste-management app for Desa Mentari: residents, cleaners and community management work from one shared record.</p>

<p align="center">
  <a href="#why-this-exists">The problem</a> ·
  <a href="#one-report-three-perspectives">See the flow</a> ·
  <a href="#run-locally">Run locally</a> ·
  <a href="#the-two-minute-demo">Two-minute demo</a> ·
  <a href="#how-it-works">How it works</a> ·
  <a href="#privacy-and-data-boundaries">Privacy</a> ·
  <a href="#deploy-to-vercel">Deploy</a> ·
  <a href="#contributors">Contributors</a>
</p>

<p align="center">Built for the <strong>WasteWise Management Hackathon 2026</strong> · Laravel 13 · PHP 8.4 · Blade · Tailwind CSS 4 · SQLite / Postgres · Vercel</p>

---

A resident sees an overflowing bin or a pile of dumped renovation debris. Today they post it in a WhatsApp group, someone forwards it to the cleaning contractor, and nobody can say for sure whether it was handled. The household next door brings sorted recyclables to the collection point every week, and there's no record of it either.

Mentari Waste gives both problems one place. A **waste report** goes from _Pending_ to _In progress_ to _Resolved_, and every step stays visible to the resident who filed it. A **recycling drop-off** is logged in kilograms, management confirms the weight at the collection point, and the household's **proposed reward** is calculated from the verified weight. A public **impact board** adds it all up without showing a single name.

> **Demo environment.** The demo starts empty apart from three demo accounts and the recycling guide list, so every report and drop-off is created live. Reward rates are **sample rates** until the arrangement with the recycling partner is agreed, and the accepted-materials list is a **sample list** until the partner confirms it. Each of these is labelled in the interface.

| The resident's home                                    | Reporting a problem (phone)                               | The impact board                               |
| ------------------------------------------------------ | --------------------------------------------------------- | ---------------------------------------------- |
| ![Resident dashboard](docs/screenshots/dashboard.png) | ![New waste report on a phone](docs/screenshots/m-new-report.png) | ![Public impact board](docs/screenshots/impact.png) |

## Why this exists

Waste problems in a residential community are small, frequent and very visible: a missed collection, an overflowing bin centre, garden waste dumped on an empty lot. The fix is usually simple. **The hard part is coordination.** Who reported it, who is handling it, and is it done?

Recycling has the opposite problem. The work happens, but it's invisible. Without a record of what each household brings in, there's no way to reward participation, and no way to show the community it's making a difference.

Our Desa Mentari project plan tracks two outcomes: **recycling weight** and **household participation**. Every screen in this app exists to record one of those, or to close the loop on a waste report.

## One report, three perspectives

### A resident spots a problem

1. **Report it in under a minute.** The form is built for one hand on a phone: take a photo first, tap what the problem is (overflowing bin, illegal dumping, missed collection, bulky waste), confirm the block (pre-filled from the household), add a landmark and a few words. The **Send report** button stays pinned to the bottom of the screen. Photos are resized on the phone before upload, so it stays quick on mobile data.
2. **Confirm the photo is safe to share.** When photos are attached, the resident confirms that they show no faces, car plates or other personal details.
3. **Follow it.** Every report gets a reference (`WR-0001`) and a status timeline showing who updated it, when, and the cleaner's note.
4. **Withdraw it** if it was a mistake, while it's still pending.

### A cleaner resolves it

The cleaner's dashboard puts the **oldest open reports first**. They open a report, see the photos and the household's block and house number, then move it to _In progress_ or _Resolved_ with a note for the resident. The resident's page updates the next time it's opened.

### Management confirms recycling

Residents log each drop-off with the material and their estimated weight. At the collection point management weighs it, enters the **measured weight** (which can differ from the resident's estimate) and verifies it. The reward is calculated as `verified kg × sample rate for that material`. A drop-off can also be rejected, for example when it is contaminated with food waste. A rejection needs a note, which the resident sees. Nobody can verify their own drop-off.

| Resident follows progress                                     | Cleaner updates status (phone)                                       | Management confirms weights                               |
| ------------------------------------------------------------- | -------------------------------------------------------------------- | --------------------------------------------------------- |
| ![Report detail and timeline](docs/screenshots/report-detail.png) | ![Cleaner updating a report on a phone](docs/screenshots/m-cleaner-update.png) | ![Verification queue](docs/screenshots/verification.png) |

### "Can I recycle this?"

A resident types _"empty drink can"_ and gets the answer from the **agreed accepted-materials list**: whether it's collected, which bin it goes in, and how to prepare it.

- **Clear match:** shows the saved bin and preparation instructions. The AI only chooses an item from the list; it never writes the instructions itself.
- **Ambiguous** (e.g. _"bottle"_): offers the closest two or three items to choose from.
- **Not on the list** (e.g. _"car tyre"_): asks the resident to check with the recycling contact.
- **AI unavailable:** falls back to built-in keyword matching and says so. The full list can always be browsed.

Only the item description is sent to the AI model: never account details, household information or photos. Management can edit the list in the app.

#### What the guide AI runs on

The guide uses **Google Gemini's free tier** (`gemini-3.5-flash-lite`) through Gemini's OpenAI-compatible API. Without a key, **no AI API is called** and the guide uses built-in keyword and phrase matching against the list, which handles everyday descriptions well. If Gemini is slow, rate-limited or down, the guide falls back to the same keyword matching and says so.

| Setting                 | Default                                                    |
| ----------------------- | ---------------------------------------------------------- |
| `WASTEWISE_AI_BASE_URL` | `https://generativelanguage.googleapis.com/v1beta/openai`  |
| `WASTEWISE_AI_MODEL`    | `gemini-3.5-flash-lite`                                    |
| `WASTEWISE_AI_API_KEY`  | _empty_ (get a free key at [Google AI Studio](https://aistudio.google.com/apikey)) |

Any other OpenAI-compatible provider works by changing these three values.

**Keeping the key secret.** The key lives only in the host's environment (a _Sensitive_ variable on Vercel), never in the repository or the Docker image. The app sends it only in the `Authorization` header, only over HTTPS, and refuses to use the AI over plain HTTP. Errors from the provider are logged as an error type and status code only, never the message, and debug mode is forced off in production so error pages can't show configuration. `tests/Feature/AiKeySecurityTest.php` checks each of these.

The model only ever chooses an id from the saved list. The answer the resident sees (bin and preparation) always comes from the database.

| Guide result                                   | Guide on a phone                                      | Management dashboard                                         |
| ---------------------------------------------- | ----------------------------------------------------- | ------------------------------------------------------------ |
| ![Recycling guide match](docs/screenshots/guide.png) | ![Recycling guide on a phone](docs/screenshots/m-guide.png) | ![Management dashboard](docs/screenshots/admin-dashboard.png) |

### The impact board

`/impact` is public and needs no sign-in, so it can go on the Demo Day screen or poster. It shows:

| Figure                        | How it's counted                                                                                     |
| ----------------------------- | ---------------------------------------------------------------------------------------------------- |
| **Verified recycling (kg)**   | Sum of _verified_ weights only. Pending weight is shown separately; rejected weight is never counted. |
| **Households taking part**    | Households with at least one verified drop-off, out of registered resident households. A household is a block + house number, so two residents of the same home count **once**. |
| **Reports resolved**          | Resolved reports out of reports submitted in the period, with average time to resolve.              |
| **By material**               | Verified kg per material.                                                                            |
| **Proposed rewards**          | Sum of rewards on verified drop-offs, at sample rates.                                               |

A date range can be applied, and the period is always shown. The board shows totals only, with **no names, addresses or photos**.

## Roles

| Role           | Demo account            | Demo name      | Can do                                                                                                   |
| -------------- | ----------------------- | -------------- | -------------------------------------------------------------------------------------------------------- |
| **Resident**   | `resident@demo.test`    | Douglas Sibert | File and withdraw their own reports, log drop-offs, see their own history and reward.                   |
| **Cleaner**    | `cleaner@demo.test`     | Aman Basheer   | See every report, update status with notes, view report photos.                                          |
| **Management** | `management@demo.test`  | Chu Zheng Yao  | Everything a cleaner can do, plus verify or reject drop-offs, edit the guide list and reset the demo.    |

The password for every demo account is `password`. While `WASTEWISE_DEMO_MODE=true`, the sign-in screen lists **one-tap buttons** for each role, so the demo works on a phone without typing. Turn demo mode off and they disappear. New registrations are always residents; staff roles can't be self-assigned.

## Run locally

Requires **PHP 8.3+** (8.4 recommended) with `pdo_sqlite` and `fileinfo`, **Composer**, and **Node.js 20+**. [Laravel Herd](https://herd.laravel.com) provides all of these on Windows and macOS.

```bash
git clone https://github.com/Demonetised1812/CommunityWasteManagementProject.git
cd CommunityWasteManagementProject

composer install
cp .env.example .env            # Windows PowerShell: copy .env.example .env
php artisan key:generate

php artisan migrate --seed      # creates database/database.sqlite and loads the demo dataset
npm install
npm run build

php artisan serve
```

Open **http://127.0.0.1:8000** and tap a demo account on the sign-in screen.

For live reload while editing, run `composer run dev` instead of `npm run build` + `php artisan serve`. It starts the server and Vite together.

> **Already ran an older version?** Run `php artisan migrate` and then `php artisan demo:reset`. The migrations work on older local databases too.

### Resetting the demo

The demo starts empty: three demo accounts, the recycling guide list, and nothing else. To clear everything you entered and start again, either:

- sign in as **Management** and press **Reset demo** at the bottom of the home screen (only shown while demo mode is on), or
- run `php artisan demo:reset` (add `--force` when `APP_ENV=production`).

Both delete every report, drop-off, photo and account (including ones registered during the demo), restore the three demo accounts and the guide list, and sign everyone out.

### English or Bahasa Melayu

The **EN / BM** switch in the top bar (on desktop, the sidebar; on public pages, the header) changes the whole interface, including form errors and the recycling guide. The choice is remembered on that device and survives signing out. The guide also understands questions in Malay, such as _"tin minuman"_.

Translations live in `lang/ms.json` (English text is the key) and `lang/ms/validation.php`. To translate a new piece of text, wrap it in `__('...')` and add the Malay line to `lang/ms.json`.

### Light and dark mode

The app follows the device's light or dark setting by default. The switch in the top bar (on desktop, the sidebar) picks **System**, **Light** or **Dark**, and the choice is remembered on that device.

### Taking photos

**Take photo** opens the phone's camera straight away (on a laptop, the webcam). **Upload** picks existing photos. Photos are resized to at most 1600 px before upload, so reports send quickly on mobile data.

### Configuration

| Setting                     | Default                     | Effect                                                                                     |
| --------------------------- | --------------------------- | ------------------------------------------------------------------------------------------ |
| `APP_NAME`                  | `Mentari Waste`             | Product name shown across the interface.                                                   |
| `WASTEWISE_COMMUNITY`       | `Desa Mentari`              | Community name.                                                                            |
| `WASTEWISE_DEMO_MODE`       | `true`                      | Shows demo labels and one-tap demo accounts. Set `false` for a real pilot.                  |
| `WASTEWISE_AI_API_KEY`      | _empty_                     | Key for any **OpenAI-compatible** chat completions API. Leave empty to use keyword matching only. |
| `WASTEWISE_AI_BASE_URL`     | Gemini (see below)          | Endpoint base URL. Works with any OpenAI-compatible provider over HTTPS.                   |
| `WASTEWISE_AI_MODEL`        | `gemini-3.5-flash-lite`     | Model name sent to the endpoint.                                                           |
| `WASTEWISE_AI_TIMEOUT`      | `8`                         | Seconds before the guide gives up and falls back.                                          |

Materials, **sample reward rates**, report categories, blocks and upload limits live in [`config/wastewise.php`](config/wastewise.php).

| Material           | Sample rate (RM / verified kg) |
| ------------------ | ------------------------------ |
| Paper & cardboard  | 0.20                           |
| Plastic            | 0.30                           |
| Aluminium & metal  | 1.50                           |
| Glass              | 0.10                           |
| E-waste            | 0.80                           |
| Used cooking oil   | 1.00                           |

## Deploy to Vercel

The app ships as a container: Vercel builds the [`Dockerfile`](Dockerfile) (PHP 8.4 on [FrankenPHP](https://frankenphp.dev), following Vercel's _Laravel with Docker_ guide) and routes every request to it via [`vercel.json`](vercel.json). Front-end assets are built inside the image, so there is nothing to commit from `public/build`.

Vercel containers have no shared, persistent disk, so the app keeps everything in the database: records, sessions, cache and photos. You need a hosted **Postgres** database. [Neon](https://neon.tech) works well and can be added from the Vercel Marketplace.

1. **Create the database** and copy its connection string (`postgresql://...`).
2. **Generate an app key** locally: `php artisan key:generate --show`.
3. **Import the repository** in Vercel. It detects the Dockerfile; no framework preset is needed.
4. **Set environment variables** in the Vercel project:

   | Variable              | Value                                              |
   | --------------------- | -------------------------------------------------- |
   | `APP_KEY`             | The key from step 2                                |
   | `APP_URL`             | Your Vercel URL, e.g. `https://mentari-waste.vercel.app` |
   | `DB_CONNECTION`       | `pgsql`                                            |
   | `DATABASE_URL`        | Added automatically when Neon is connected from the Storage tab (or set `DB_URL`) |
   | `SESSION_DRIVER`      | `database`                                         |
   | `CACHE_STORE`         | `database`                                         |
   | `WASTEWISE_DEMO_MODE` | `true` for Demo Day, `false` for a real pilot      |
   | `WASTEWISE_AI_API_KEY` | Your Gemini key. Mark it **Sensitive**. See [the guide AI](#what-the-guide-ai-runs-on) |

5. **Nothing to run for the database.** When the container starts, [`docker/start.sh`](docker/start.sh) applies any missing migrations, and in demo mode it loads the demo data into an empty database. A database that already has accounts is never wiped.

6. **Deploy.** Laravel's health check is at `/up`.

The app trusts the platform's proxy (`bootstrap/app.php`), so links and cookies use HTTPS. Logs go to Vercel's runtime logs via `LOG_CHANNEL=stderr`.

The same image runs on any container host (Fly.io, Railway, Render, Cloud Run) with the same environment variables.

## The two-minute demo

Start from a clean slate: press **Reset demo** as Management (or run `php artisan demo:reset`). Use a phone, or a desktop browser at phone width. Open the impact board in a second tab: **/impact**.

| Time     | Who          | Do this                                                                                                                                               | Point out                                                  |
| -------- | ------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------- |
| 0:00     | —            | Show the impact board. Everything is at zero.                                                                                                         | Public and anonymous.                                      |
| 0:10     | Resident     | Tap **Resident** (Douglas Sibert). Tap **Report** → **Take photo**, _Illegal dumping_, Block 3, _"Beside the surau car park"_, tick the privacy box, **Send report**. | Camera opens straight away, reference number, timeline. |
| 0:40     | Resident     | **Recycle** → **Log drop-off**: Plastic, 2.0 kg.                                                                                                      | Estimated reward shown before sending.                     |
| 0:55     | Cleaner      | Sign out, tap **Cleaner** (Aman Basheer). Open the new report → **In progress** with _"Crew on the way"_, then **Resolved** with _"Cleared"_.       | Oldest-first queue, notes go to the resident.              |
| 1:20     | Management   | Sign out, tap **Management** (Chu Zheng Yao) → **Verify drop-offs**. Enter the measured **1.8** kg and **Verify**.                                   | Measured weight wins, reward calculated instantly.         |
| 1:40     | Resident     | Optional: **Guide** tab → _"crushed soda thing"_.                                                                                                     | Matched with AI against the saved list.                    |
| 1:50     | —            | Refresh the impact board: **1 / 1 resolved**, **1.8 kg verified**.                                                                                   | Totals update from real records.                           |

To show the AI fallback, set `WASTEWISE_AI_API_KEY` to an invalid value, ask the guide again, and point out the _"AI service is unavailable"_ notice next to a working answer.

## How it works

```mermaid
flowchart LR
    R[Resident] -->|report + photos| RC[ReportController]
    R -->|log drop-off| YC[RecyclingController]
    R -->|"Can I recycle this?"| GC[RecyclingGuideController]
    C[Cleaner] -->|update status| RC
    V[Management] -->|verify weight| YC
    GC --> M[RecyclingGuideMatcher]
    M -->|description only| AI[(Gemini API)]
    M -.->|unavailable| KW[Keyword fallback]
    RC & YC --> DB[(SQLite / Postgres)]
    DB --> IS[ImpactSummary] --> IB[/impact board/]
```

- **Server-rendered.** Laravel 13 with Blade components and Tailwind CSS 4. JavaScript (one small, commented file: [`resources/js/app.js`](resources/js/app.js)) only adds enhancements: photo previews and resizing, the weight stepper, the live reward estimate and one-tap demo sign-in. Every form works without it.
- **Authorization** is handled by policies (`ReportPolicy`, `RecyclingRecordPolicy`, `GuideItemPolicy`) and a `role:` middleware. Residents can only query their own records.
- **Photos** are resized in the browser (max 1600px JPEG), stored in the database and served by `PhotoController` only to the uploader and staff. There are no public URLs, and nothing depends on a writable disk, which suits serverless hosting.
- **The guide** (`App\Services\RecyclingGuideMatcher`) asks the model to return an item id from the list, validates that id against the database, and falls back to token and phrase scoring if the call fails or returns something invalid.
- **Impact figures** (`App\Services\ImpactSummary`) are calculated from the records each time the page loads. Nothing is cached or entered by hand.

### Data model

```mermaid
erDiagram
    users ||--o{ reports : files
    users ||--o{ recycling_records : logs
    reports ||--o{ report_photos : has
    reports ||--o{ report_status_updates : "timeline"
    recycling_records ||--o{ recycling_photos : has
    users ||--o{ report_status_updates : writes
    users {
        string name
        int block_number
        string house_number
        string role "resident | cleaner | admin (management)"
    }
    reports {
        string category
        int block_number
        string location_detail
        text description
        string status "pending | in_progress | resolved"
        timestamp resolved_at
    }
    recycling_records {
        string material_type
        decimal weight_kg "resident estimate"
        decimal verified_weight_kg "measured"
        decimal money_earned "proposed reward"
        string status "pending | verified | rejected"
    }
    guide_items {
        string name
        string material
        bool accepted
        string bin
        text preparation
        string keywords
    }
```

### Routes

| Route                                | Who            | Purpose                                         |
| ------------------------------------ | -------------- | ----------------------------------------------- |
| `/`                                  | Public         | Landing page with live community figures        |
| `/impact`                            | Public         | Anonymous impact board with a date range        |
| `/login`, `/register`                | Guests         | Sign in (with demo accounts), register a household |
| `/dashboard`                         | Signed in      | Role-aware home                                 |
| `/report`, `/report/create`, `/report/{id}` | Signed in | List, file and follow waste reports             |
| `PATCH /report/{id}/status`          | Cleaner, Management | Update status with a note                  |
| `/recycling`, `/recycling/create`    | Signed in      | History and reward, or the verification queue   |
| `PATCH /recycling/{id}/verify`       | Management     | Verify or reject a drop-off                     |
| `/recycling/guide`                   | Signed in      | "Can I recycle this?"                           |
| `/admin/guide-items`                 | Management     | Edit the accepted-materials list                |
| `POST /admin/demo/reset`             | Management     | Clear all demo entries (demo mode only)         |

### Project structure

```
app/
├── Console/Commands/ResetDemoData.php   php artisan demo:reset
├── Enums/                               UserRole, ReportStatus, RecyclingStatus
├── Http/Controllers/                    Report, Recycling, Guide, Impact, Photo, Dashboard, Auth, Admin/*
├── Http/Requests/                       Validation for every form
├── Models/                              User, Report, ReportStatusUpdate, RecyclingRecord, GuideItem, photos
├── Policies/                            Who can see and change what
├── Services/                            RecyclingGuideMatcher, ImpactSummary
├── Support/DemoDataset.php              Demo accounts and the clean starting point
└── Support/PhotoUpload.php              Turns an uploaded photo into database attributes
config/wastewise.php                     Materials, sample rates, categories, AI settings
resources/views/                         Blade pages and components (components/ holds the design system)
resources/css/app.css                    Tailwind theme and component classes
tests/Feature/                           51 feature tests
Dockerfile, Caddyfile, vercel.json       Container deployment for Vercel
```

## Privacy and data boundaries

| Data                    | Where it goes                                                                                              |
| ----------------------- | ---------------------------------------------------------------------------------------------------------- |
| Name, block, house no.  | Visible to the resident and staff only. Needed to route reports and credit drop-offs. Nothing else is collected. |
| Report photos           | Stored in the database, served only to the reporter and staff. Residents confirm that photos contain no faces or personal details. |
| Guide queries           | Only the item description (max 120 characters) and the list of item names are sent to the AI model.      |
| Impact board            | Aggregates only. No names, addresses or photos, and households are counted once.                          |
| Demo data               | Fictional people and records, clearly labelled. Don't enter real personal information in a shared demo. |

Registration can't create staff accounts, sign-in is rate-limited, and every staff action is recorded with its author in the report timeline or on the drop-off.

## Testing

```bash
php artisan test
```

**51 feature tests** cover the workflows in the project plan, including:

- Opening the app: the landing page links to both workflows, signed-in users go to their dashboard, every role's dashboard renders.
- **Updating a ticket:** a cleaner moves a report to resolved, and the resident sees the latest status, note and handler. Residents can't change a status or see another household's reports or photos.
- **Calculating a reward from a verified weight:** 2.0 kg of metal verified at RM 1.50/kg gives RM 3.00, even when the resident logged 2.4 kg. Rejections need a note and earn nothing; records can't be verified twice.
- **Impact totals:** a household with two drop-offs is counted once, an unverified weight is excluded, and resolving a report changes the totals. The public page doesn't leak names.
- **The guide:** clear match, ambiguous description, item missing from the list, a successful AI match that sends only the description, and fallback when the AI service returns an error.
- **Language:** English by default, Bahasa Melayu when chosen (pages, labels and form errors), and only offered languages can be picked.
- **Demo reset:** the command and the Management button clear everything and restore the three demo accounts; only Management can reset, and only in demo mode.

Code style is enforced with [Laravel Pint](https://laravel.com/docs/pint): `vendor/bin/pint`.

## What's next

- Notify residents by email or WhatsApp when a report changes status.
- A map pin as well as a landmark, once the block layout is digitised.
- Replace sample reward rates and the sample guide list with the figures agreed with the recycling partner.
- Pilot baseline vs. follow-up for one disposal area, shown on the impact board with dates.

## Contributors

| | Name | GitHub |
| --- | --- | --- |
| <img src="https://github.com/Demonetised1812.png" width="48" alt=""> | **Chu Zheng Yao** | [@Demonetised1812](https://github.com/Demonetised1812) |
| <img src="https://github.com/jeffyoh312.png" width="48" alt=""> | **Khaled Morshed** | [@jeffyoh312](https://github.com/jeffyoh312) |
| <img src="https://github.com/ericqaspiel.png" width="48" alt=""> | **Eric Sia Sze Pin** | [@ericqaspiel](https://github.com/ericqaspiel) |

## License

Released under the [MIT License](LICENSE). Copyright © 2026 Chu Zheng Yao, Khaled Morshed and Eric Sia Sze Pin.
