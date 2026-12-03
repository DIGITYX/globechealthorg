# Student API v1 (mobile app)

Base URL: `https://<institute domain>/api/v1` (for GAHSC: `https://globechealth.ac.in/api/v1`).
The institute is picked from the domain, as on the website.

- Send `Accept: application/json` on every request.
- After sign-in, send `Authorization: Bearer <token>`.
- All responses are JSON. Errors look like `{"message": "...", "code": "..."}`; validation errors (422) also have `errors`.
- Times are ISO-8601 UTC (`2026-12-03T10:30:00Z`); dates are `YYYY-MM-DD`.

## Sign-in rules
- Same details as the website: enrollment no., email, date of birth, mobile.
- A token lasts **90 days**.
- **One device at a time.** Signing in on the app or the website ends the other sign-in. The old token then gets `401` with code `other_device`.
- An admin can sign a student out (Admin panel → Online Exam → Mobile app sign-ins). That token then gets `401` with code `revoked`.
- Limits: 10 sign-in requests per minute per IP, and 5 wrong tries per enrollment no. in 15 minutes (`429`, code `throttled`).

On any `401`, delete the token and show the sign-in screen with `message`.

## Endpoints

| Method | Path | Notes |
|---|---|---|
| POST | `/auth/login` | Body: `enrollment_no`, `email`, `dob` (YYYY-MM-DD), `mobile` (10 digits), `device_name` (optional, e.g. "Pixel 8"). Returns `token`, `expires_at`, `student`. Wrong details: `422` with code `not_found`. |
| POST | `/auth/logout` | Ends this token. |
| GET | `/me` | Returns `student`: enrollment_no, name, course, session, batch_month, institute, and `portal` {active, until, free_until, activation_pending}. |
| GET | `/notifications` | The 30 latest notices plus the `unread` count. Add `?mark_seen=1` to mark them read. |
| GET | `/learn` | Published learning courses for the student's course, with `progress` {total, done, pct}. |
| GET | `/learn/{id}` | Modules and their lessons: id, title, type, duration_min, completed. |
| GET | `/learn/{id}/lessons/{lessonId}` | Lesson content by type: `text` → body_html; `video` → youtube_id; `link` → url; `pdf` → pdf_url (fetch it with the bearer token); `quiz` / `assignment` → web_url (done on the website for now). |
| GET | `/learn/{id}/lessons/{lessonId}/pdf` | The lesson PDF (inline). |
| POST | `/learn/{id}/lessons/{lessonId}/complete` | Marks the lesson done. Send `undo=1` to clear it. Quiz and assignment lessons return `409`. |
| GET | `/classes` | Online classes from the last 60 days onward: state (`later` / `open` / `ended` / `cancelled`), can_join, attended, materials. |
| POST | `/classes/{id}/join` | Only while the class is open (15 min before start until the end). Records attendance, then returns `url`; open it in the browser or the Meet app. Otherwise `409` with a message. |
| GET | `/fees` | Fee account: totals, dues, receipts. `account: null` if no account has been opened. |

`/learn*` and `/classes*` need an active student portal, the same rule as the website. If it is not active they return `403` with code `portal_inactive`. The app should then show `message` and link to the portal activation page on the website.

Features the institute's plan does not include return `403` with code `feature_off`.

## Content protection
Do not add share, save, download or print actions for lesson text or PDFs (site rule: no copying of content). On Android, set `FLAG_SECURE` on lesson screens.
