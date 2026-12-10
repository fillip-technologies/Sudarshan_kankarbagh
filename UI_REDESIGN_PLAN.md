# UI Redesign Plan: reuse this project for another school

**Goal:** keep the backend exactly as it is and redesign only the UI, so the new school's site does not look like Litera Valley School (LVS).

**Status:** planning only. Nothing has been changed yet. We implement one phase at a time, and you approve each phase before the next one starts.

---

## 0. PROGRESS LOG (update this after every task)

### Completed
| Date | Task | What was done | Files |
|---|---|---|---|
| 2026-12-09 | Local setup | Fixed XAMPP MySQL (corrupt InnoDB data, port back to 3306), created DB `u780310634_litera`, restored missing `public/` from `literavalley.zip`, fixed duplicate `teachers` migration, added a migration for `slider_img`, `school_event`, `hnews`, `galleries`. Admin login: `/admin`, `admin@gmail.com` / `admin@1275` (demo). Old MySQL data kept in `C:\xampp\mysql\data_broken_old` and `data_backup_20261209`. | `database/migrations/2025_09_28_*`, `my.ini` |
| 2026-12-09 | **Phase 2, header (done)** | New single-row header: logo left, menu centered on the same line (Home, About Us, Academics, Co-Curricular, Facilities, Admission, Download, Gallery, Contact, with hover dropdowns), LOGIN button right, white background. Mobile/tablet: hamburger opens the existing slide-out drawer (`shared/menu`, unchanged). Navy top bar on the homepage keeps the old utility links (Mandatory Public Disclosure, Gallery, Alumni, Results, Career, Download). Removed the yellow/red gradient line. Logo: `public/sudharsan-logo.png`. | NEW `components/layout/header.blade.php`; edited `components/layout/nav.blade.php`, `components/home/slider.blade.php` (also removed stray visible text and shortened the hero to fit under the header) |
| 2026-12-09 | **School name replaced** | "Litera Valley School" / "LITERA VALLEY SCHOOL" / "Litera Valley" / "LiteraValley" → **Sudarshan Central School**; abbreviation "LVS" → **SCS**; JSON-LD `name` and `og:site_name` updated; admin panel title and login heading updated. 37 view files. | `resources/views/**` |
| 2026-12-09 | **Social media: links removed, icons kept** | The Facebook, Instagram, YouTube, (Pinterest) and LinkedIn icons are still shown in the header top bar, footer and contact page, but they point to nowhere (`href="#"`, click does nothing). The old school's URLs are also gone from the JSON-LD `sameAs`. To add the real links later: header = fill the first slot of each entry in `$social` in `components/layout/header.blade.php`; footer and contact = replace `href="#" onclick="return false;"` in `partials/footer.blade.php` and `components/contact/contact-us.blade.php`. | `header`, `footer`, `contact-us`, `layouts/app` |

| 2026-12-09 | **Brand blue `#0045B5`** (first tried `#0159DF`, changed to `#0045B5` on request) | Replaced every navy (`#0E2245`, `#062C51`, `#0B1C3A`) and the old purple (`#331F78`, also `--color-primary` in `resources/css/app.css`) with `#0045B5`: 587 places. Tailwind `blue-*` / `indigo-*` / `cyan-*` classes (mostly admin buttons and focus rings) now use `[#0045B5]`: solid for shades 400-600, `/10 /20 /30` transparency for 50-300, `/90` for 700+. Drawer menu tiles got a thin light border (`border-white/30`) because their darker navy became the same blue as the drawer. To change the blue again, search `0045B5` in `resources/`. | `resources/views/**`, `resources/css/app.css` |

| 2026-12-09 | **Popup flow: ad popup → enquiry form** | On the first visit of a browser session the "Admissions Open" popup shows (same as before). When it is closed (× button, click outside, or Esc) the Enquiry Form popup now opens straight after. Also fixed a JS error in that script (it looked for a button that is commented out in the HTML). The form's fields and action are unchanged. The popup still shows only once per browser session (`sessionStorage` key `adShown`); to see it again, open the site in a new private window. | `layouts/app.blade.php` |

| 2026-12-09 | **Fix: enquiry form not appearing in admin** | Cause: the `enenquiries` table (from `2025_09_26_104955_create_enenquiries_table`) had only `id` + timestamps, so saving failed with "Unknown column student_name". Added migration `2025_09_28_000001_add_missing_columns_to_enenquiries_and_publications` which adds the 7 form columns to `enenquiries` and the missing `cover_image` to `publications` (only if absent). Tested end to end: submit form, saved, listed at `/list/enquiry` (admin sidebar "Enquiry Forms"). Database only, no UI/controller change. | `database/migrations/2025_09_28_000001_*` |

| 2026-12-09 | **Favicon** | New favicon made from `public/sudharsan-logo.png` (round logo, transparent): `public/favicon.ico` (16/32/48), `favicon-32x32.png`, `favicon-192x192.png`, `apple-touch-icon.png`. Linked in the site layout and the admin pages (replaces `image/LVS_logo.png`). If the logo changes, regenerate these files. | `layouts/app.blade.php`, admin layouts, `public/favicon*` |
| 2026-12-09 | **Homepage section 1: Founders (Maa Ji and Acharyashri Sudarshan)** | New section right after the hero slider: blue `#0045B5` background only, two oval photo frames with white ring, name and years below (MAA Ji 1937-1997, ACHARYASHRI SUDARSHAN), responsive (two columns, stacked on mobile). Photos: `public/home/maa-ji.jpg`, `public/home/acharyaji.jpg` (replace these files to change the photos). Wording taken from the reference screenshot. | NEW `components/home/founders.blade.php`; `pages/home.blade.php` (added `<x-home.founders />`) |

| 2026-12-09 | **Popups redesigned: admission poster + enquiry form** | (1) Admission popup now shows your poster `public/home/pop-upphoto.png` (cropped to its card, rounded, blurred dark backdrop); the poster's drawn × and "Enrol Now" are real clickable areas that close it and open the enquiry form (also backdrop click and Esc). Replaces the old text heading + broken image. (2) Enquiry form redesigned: two-column card (blue brand panel with logo, title and the same intro text on the left, form on the right; stacked on mobile), field icons, rounded inputs with blue focus ring, "Submit Enquiry" button with arrow. All field names, placeholders, the form action, validation and the success/error alerts are unchanged. Tested: submit saves and the entry shows in the admin list. | `layouts/app.blade.php`, `partials/enquiry.blade.php` |

| 2026-12-09 | **Homepage section 2: Notice Board** | New standalone section right after the Founders section: white/light card with a blue title panel (bell icon, "Notice Board") and a scrollable numbered list of notices (01, 02, ...), a "New" tag when a notice has a date within the last 7 days, hover highlight, arrow when the notice has a link (opens in a new tab), friendly empty state when there are no notices, responsive (stacked on mobile). Data: the existing `$vnews` (notices of type "Vertical" added in Admin > Notice; "Horizontal" ones still run in the ticker under the hero slider). The old small notice panel and its scroll script were **removed from the About section** (`new-about`) so notices are not shown twice; About is now full width. Note: the `HNews` model has timestamps off, so notices saved from admin have no date; the design therefore uses numbers, not dates. Tested with 5 sample notices (then deleted) and with none. | NEW `components/home/notice-board.blade.php`; `pages/home.blade.php`; `components/home/new-about.blade.php` |

| 2026-12-09 | **Homepage section 3: Founder's Message** | New section after the Notice Board: white background, founder photo (`public/home/founder-image.jpg`) in a rounded frame with a blue offset block, small label "Founder's Message", heading "Acharya Shri Sudarshan Maharaj", the two paragraphs exactly as supplied, signature line (name + "Founder"). Blue and white only; responsive (photo on top on mobile). Only the small label "Founder's Message" was added; the rest is the supplied text. To change the text or photo edit `components/home/founder-message.blade.php` or replace the photo file. | NEW `components/home/founder-message.blade.php`; `pages/home.blade.php` |

| 2026-12-10 | **Homepage section 4: Trustees** | New section after the Founder's Message (final design 2026-12-10, from the user's reference screenshot). Brand blue `#0045B5` background (same as Founders and About sections) with white text and yellow accents (label, heading bar, "Managing Trustees", roles); photo frames have white top/bottom bands (blue would vanish on the blue background) and yellow side strips. Two columns. Left: "Managed by" label, heading "Acharya Sudarshan Foundation" with blue left bar, the supplied intro paragraph, and "Managing Trustees" with the 4 names listed (yellow square bullets). Right: 2 x 2 cards, each a wide 16:10 photo with square corners, a thick blue band top and bottom and thin yellow strips left and right (as in the reference), name and "Managing Trustee" below. Stacks on mobile. Photo mapping: truste-1 = Dr. Coomar Arunodaya, truste-2 = Rajni Singh, truste-4 = Ashirwad Sudarshan, truste-5 = Ayushman Sudarshan; `truste-3.jpg` is not used yet (to be confirmed). To change names/photos/crop edit the `$trustees` list at the top of the file. | NEW `components/home/trustees.blade.php`; `pages/home.blade.php` |

### Still to do from these tasks (needs info from you)
- [ ] **Security (backend, not changed):** `/list/enquiry`, `/career/list`, `/result`, `/student/transfer`, `/teachers` and similar admin-style routes in `routes/web.php` are NOT behind the admin login, so anyone who knows the URL can open them. Decide whether to protect them before going live.
- [x] **Spelling confirmed by the new logo ("Sudarshan Central School")**: the logo reads "SUDARSHAN CENTRAL SCHOOL", so that spelling is used everywhere (the folder is called `sudharsan-school`). It is one search-and-replace to change.
- [ ] **New social media links** (Facebook, Instagram, YouTube, LinkedIn, etc.).
- [ ] **Old school's contact data is still in place** (not part of the name replacement): website domain `literavalleyschool.in` in every canonical / og / twitter / JSON-LD URL; emails `info@`, `admission@`, `careers@`, `shompa.roy@literavalleyschool.in` and admin placeholder emails; phone `7360011319` and the footer numbers; address (Naya Tola, Bhagwat Nagar, Kumhrar); Google Maps embed on the contact page; WhatsApp placeholder `919999999999`.
- [ ] **Old school's external links:** ERP/login/registration/enquiry links (`lvs.mymschool.com`, `quickschool.niitnguru.com/literavalleyschool`).
- [ ] **Poster text:** `home/pop-upphoto.png` has the name "Sai Sudharsan School" and a logo drawn into the picture, which does not match "Sudarshan Central School". Replace the image (same file name) when a corrected poster is ready.
- [ ] **Old school's images:** `image/LVS_logo.png` is still used by the footer, favicon, `navbar` and the JSON-LD logo URL; `Litera-valley*.jpg/png` prospectus images; the "Admissions Open for 2027–28" popup has a broken image.
- [ ] **Programme names kept as they were:** Literati, Litera Times, Mount Litera Chain of Schools, Litera Octave Curriculum (these are old-school content, decide per page in Phase 5/7).
- [ ] **Texts that read oddly after the name swap** (for example "Sudarshan Central Schools across the country", "Sudarshan Central School Emerging Student Profile") are content, so they are left for the content phase.

---

## 1. Ground rules

### Do NOT touch (backend, frozen)
| Area | Paths |
|---|---|
| Routes | `routes/web.php`, `routes/admin.php`, `routes/console.php` |
| Controllers | `app/Http/Controllers/**`, `app/Http/Middleware/**` |
| Models, mail, providers | `app/Models/**`, `app/Mail/**`, `app/Providers/**` |
| Database | `database/migrations/**`, seeders, factories |
| Config and env | `config/**`, `.env`, `bootstrap/**` |

### Allowed to change (UI only)
- `resources/views/**` (Blade templates)
- `resources/css`, `resources/js`
- `public/image/**`, `public/video/**` (replace brand assets, keep the same paths or update the references)
- `tailwind.config.js`, `vite.config.js` (only if we move off the Tailwind CDN)
- Admin panel styling is optional (see Phase 8)

### Contracts the new UI must keep
These are the places where a view talks to the backend. If any of them changes, the backend breaks.

**1. Data passed into views (variable names and shapes):**
| Page (route) | Variables |
|---|---|
| Home `/` | `$sliders`, `$hnews`, `$vnews`, `$schoolevent`, `$galleries`, `$alumni` |
| Gallery `/gallery-view` | `$projects`, `$category`, `$galleryTypes` (filter is the `?category=` GET param) |
| Our team `/our-team` | `$departments` (teachers grouped by department) |
| Academic achievers | `$data_achiver` |
| Star achievers | `$star` |
| Literati / Campus Chronicles / Bliss / Litera Times | `$magazines`, `$years` |
| Results `/view-result` | `$class_section` |
| Magazine search `/literati/search` | returns the `pages.top-nav.magazines` partial as HTML |

**2. Public forms (action URL, method and field `name`s must stay identical):**
| Form | Route | Fields |
|---|---|---|
| Admission enquiry popup (`partials/enquiry`) | `POST enquery.store` | `student_name, mobile_number, father_name, mother_name, class, current_location, message` |
| Career application | `POST career.store` (multipart) | `name, email, phone, position, resume, cover` |
| Transfer certificate download | `POST certificate.download` | `getdata` |
| Result lookup | `POST result.view` | `class, section` |
| Gallery filter | `GET gallery-view` | `category` |
| All forms | | keep `@csrf` and the `session('success' / 'status' / 'pdf' / 'error')` flash messages |

**3. Route names used by links:** keep using `route('...')` or the same URLs. All 40+ public route names are listed in `routes/web.php`. Do not rename them.

**4. View file paths:** controllers return `pages.*` views. Keep the same names (for example `pages.about.director`). Add or rename only inside `components/`, `partials/`, `layouts/`, `shared/`.

**5. Admin:** the admin views post to `admin.*` routes. If we restyle the admin panel, keep every form field, `@method`, `@csrf` and route call.

---

## 2. What exists today (UI inventory)

**Stack:** Laravel Blade, Tailwind via CDN (`cdn.tailwindcss.com`), Alpine.js (CDN), GSAP and ScrollTrigger (CDN), Font Awesome (CDN), Google Fonts (Poppins, Playfair Display).

**Structure:**
```
layouts/app.blade.php        master layout: <head>, SEO JSON-LD, footer, enquiry popup,
                             WhatsApp button, scroll-to-top, ad popup
shared/menu.blade.php        main navigation (19 KB)
partials/footer.blade.php    footer
partials/enquiry.blade.php   admission enquiry modal
pages/**  (about 75 files)   thin wrappers: @extends layout + SEO meta + <x-component/>
components/** (about 85)     the real content, grouped:
   home/ about/ academics/ admission/ contact/ curricular/ facilities/
   gallery/ layout/ others/ top-nav/
admin/**  (about 45)         admin panel (own layout, sidebar, CRUD pages)
welcome.blade.php            leftover Laravel/default page (82 KB, unused)
```

**Homepage sections (in order):** slider and news ticker, about, facilities carousel, stats, campus info, quote, authority, highlights/events, mission and vision, testimonials (alumni), Germany/PASCH, news and gallery, partners.

**Assets:** `public/image/` (121 files: Home Page, JPG, 2JPG, 3JPG, house, partners, partners-logo, downloads), `public/gallery/`, `public/video/`.

### Things I found that will affect the redesign
1. **School identity is hardcoded in about 25 view files.** "Litera Valley", "LVS", "Patna", the phone number `7360011319`, the Kumhrar address, and the Facebook, Instagram, YouTube and LinkedIn links appear in: the layout (JSON-LD, favicon, Google verification), the footer, the menu, every `pages/*` file (title, description, canonical, og and twitter tags) and some components (about, contact, principals).
2. **The WhatsApp button uses a placeholder number** (`919999999999`).
3. **Layout loads `asset('css/app.css')` and `asset('js/app.js')`**, but `public/css` and `public/js` do not exist in this copy of the project, so those two requests 404 today. The site works because Tailwind comes from the CDN. The Vite build in `public/build` is not used.
4. **Page wrappers carry their own SEO blocks**, about 14 hardcoded brand strings each. Changing the school name means editing every page wrapper.
5. **Colors are hardcoded inline** (for example `bg-[#0E2245]` navy and `yellow-400`) instead of coming from theme tokens. `tailwind.config.js` defines `primary: #FF0000`, but the CDN build ignores that file.
6. **Cleanup candidates:** `welcome.blade.php`, `pages/top-nav/bliss.blade1.php`, `campus-chronicles.blade1.php`, and empty components (`academic-achievers`, `star-achievers`, `master-gallery`, `literati`).
7. **Some LVS-specific programs have no equivalent in another school.** For example PASCH/Germany, IAYP, Literati, Bliss, Campus Chronicles and Litera Times. Their routes must stay, but the page can be hidden from the menu or re-labelled.

---

## 3. How to make the new school look different

Do this in layers, from the top down, so most of the visual change comes from a few shared files:

1. **Design tokens first.** One central Tailwind config in the layout (colors, fonts, radius, shadows), replacing hardcoded hex values with `primary`, `secondary`, `accent`, `ink` and so on. This gives most of the new look for little work.
2. **New shell.** Redesign the menu, footer, enquiry modal, floating buttons and page-header (`layout/nav`, `layout/sidebar`) so every page changes at once.
3. **New homepage.** This has the biggest visual impact. Change the section order, layouts and the hero style, not just the colors.
4. **Inner pages.** Re-skin the content components using shared building blocks (page hero, section heading, card, feature grid, gallery grid).
5. **Content and assets.** Replace text, logos, photos and SEO data with the new school's.

To avoid editing about 25 files every time the brand changes, we also set up one single place for brand data (see Decision D2).

---

## 4. Phases

Each phase ends with a check (pages load, forms still submit, no console or Laravel errors) and your approval before moving on.

### Phase 0: Prerequisites (no code changes)
- [ ] Get from you: new school name, short name, logo files, brand colors, fonts or style direction, address, phone, email, social links, WhatsApp number, map location.
- [ ] Get the new school's photos, text content and the list of pages/sections it needs (see decisions below).
- [ ] Take screenshots of every current page as the "before" baseline.
- [ ] Back up `resources/views` and `public/image` (zip).

### Phase 1: Foundation and design system
- [ ] Define the theme tokens (colors, fonts, spacing, radius) in the layout's Tailwind config.
- [ ] Choose and load the new fonts. Drop the unused ones.
- [ ] Decide the CSS strategy (see D3): CDN vs Vite build, and fix the missing `css/app.css` / `js/app.js` references.
- [ ] Create shared Blade components: page hero, section heading, card, button, stat tile.
- [ ] Set up brand data in one place (D2).
- **Files:** `layouts/app.blade.php`, `resources/css/app.css`, new `components/ui/*`.

### Phase 2: Layout shell (IN PROGRESS: header done, rest pending)
- [x] **Header redesigned** (new `components/layout/header.blade.php`, used on the homepage and all inner pages). See the Progress Log.
- [ ] Redesign `shared/menu.blade.php` (the slide-out drawer used on mobile/tablet). Keep every link and `route()` target.
- [ ] Redesign `partials/footer.blade.php`.
- [ ] Redesign `partials/enquiry.blade.php`. Keep the field names from the table above.
- [ ] Redesign the floating WhatsApp and scroll-to-top buttons and the ad popup.
- [ ] Redesign `layout/nav` and `layout/sidebar` (the page header and the facilities side menu).
- [ ] Replace the school data in the JSON-LD and meta tags.

### Phase 3: Homepage
- [ ] Hero/slider with the news ticker (`$sliders`, `$hnews`).
- [ ] About, `$vnews`, facilities carousel, stats, campus info, quote, authority.
- [ ] Events (`$schoolevent`), mission and vision, testimonials (`$alumni`), news/gallery (`$galleries`), partners.
- [ ] Remove or replace the LVS-only sections (Germany/PASCH).

### Phase 4: About and admission pages
- [ ] About school, mission and vision, director/principal/headmistress messages, our team (`$departments`).
- [ ] Admission overview, contact (map and form), careers (form fields kept).

### Phase 5: Academics and curricular pages
- [ ] Sub-junior/junior/senior, academic calendar, exam eligibility, RTE, student leadership, our academic principals.
- [ ] Academic achievers (`$data_achiver`), star achievers (`$star`).
- [ ] Alumni registration, transfer certificate (`getdata`), results (`class`, `section`).
- [ ] Clubs, house system, IAYP, PASCH. Rename or hide the ones the new school does not have.

### Phase 6: Facilities and gallery
- [ ] Our campus, transportation, laboratory, library, computer lab, sports, music and dance, swimming pool, auditorium.
- [ ] Gallery (`$projects`, `$galleryTypes`, `?category=`), plus `layout/master-gallery` and `layout/facilities-gallery`.

### Phase 7: Top-nav, utility and compliance pages
- [ ] Mandatory disclosure, magazines (Literati, Campus Chronicles, Bliss, Litera Times), including the `/literati/search` partial.
- [ ] Satisfied parents, 404/error pages.

### Phase 8: Admin panel (optional)
- [ ] Restyle the admin login, dashboard layout and sidebar and the CRUD pages. Keep every field and route.
- [ ] Add the new school's logo and name.

### Phase 9: Cleanup, content and QA
- [ ] Remove `welcome.blade.php`, the `.blade1.php` strays and the unused components. Delete unused LVS images.
- [ ] Replace the remaining LVS text and images (search for `Litera`, `LVS`, `Patna`, `7360011319`, `Kumhrar`, `literavalleyschool`, `919999999999`).
- [ ] Test every route, every form (enquiry, career, TC download, result lookup, gallery filter), the admin CRUD pages, mobile and desktop, and the Laravel log.
- [ ] Check SEO (titles, descriptions, canonical, og/twitter, sitemap/robots if present) and page speed.

---

## 5. Decisions I need from you

| # | Question | My recommendation |
|---|---|---|
| D1 | New school's name, colors, logo, style (modern/classic, light/dark, any reference sites)? | Needed before Phase 1. |
| D2 | Brand data in one place: add `config/school.php` and read it with `config('school.name')` in the views. This is a config file, not backend logic, but it is outside `resources/`. | **Yes.** One edit changes the name, phone, address and socials everywhere. The alternative is hardcoded text in about 25 files. |
| D3 | CSS: keep the Tailwind CDN (zero build, simple on XAMPP) or switch to a Vite build (faster pages, needs `npm run build`)? | Keep the CDN for the redesign, then move to Vite at the end if you want production speed. |
| D4 | Which LVS-only sections does the new school not have (PASCH/Germany, IAYP, Literati, Bliss, Campus Chronicles, Litera Times, swimming pool, and so on)? | Keep the routes, hide them from the menu, and decide per page. |
| D5 | Do you want the admin panel restyled too? | Later, in Phase 8, only if needed. |
| D6 | Will the new school's content (text and photos) be supplied, or should I use clean placeholders? | Placeholders first, real content in Phase 9. |
| D7 | Work on this copy, or copy the project to a new folder first so the Litera Valley site stays untouched? | Copy first (new folder and new database). |

---

## 6. Working method for every phase
1. Read the current files and list the backend variables and form fields they use.
2. Change only the markup, classes and assets.
3. Load the pages in the browser, submit the forms, and check `storage/logs/laravel.log`.
4. Summarize what changed. You approve, then the next phase starts.

> **Font rule (2026-12-10):** one master font for the whole site. Poppins (weights 300-700) is loaded once in `layouts/app.blade.php` and set on `<body>`. Components must NOT set their own font (the per-section `font-['Poppins']` classes were removed from header, enquiry, founders, notice-board, founder-message, trustees). Old sections still using `font-serif` (hero slider text, ticker) and `mono` (About section label/button) are to be switched to the master font when those sections are redesigned.

| 2026-12-10 | **Facilities: homepage section + 12 facility pages (all new)** | Old facilities removed completely (homepage carousel with old "Artboard" images, old page contents, Swimming Pool and Auditorium links). **One data file** `resources/data/facilities.php` holds all 12 facilities (title, tagline, icon, summary, page content, 2 photos each) and drives everything: (1) homepage section "Our Facilities" (`components/home/facilities.blade.php`): light blue-tint background, heading with blue left bar, full screen width (changed on request 2026-12-10), 5 cards visible on large screens (4 on laptop, 2 on tablet, 1 + peek on mobile), **scrolls by itself every 3 seconds** one card at a time and loops back to the start (fixed 2026-12-10: it uses its own small animation, so it also works when Windows animations are off; no pause on hover; verified in real Chrome), arrow buttons too. Also removed a duplicate Alpine.js include from `components/home/slider.blade.php` (Alpine is loaded once in the layout) (12 cards); cards redesigned on request 2026-12-10 = tall 3:4 **first photo** (`home`) with only the facility name on a dark fade (yellow line above the name); on hover the photo zooms, the fade turns blue and a yellow arrow appears; (2) one shared page design `components/facilities/detail.blade.php`: hero banner (changed on request 2026-12-10) = the **second photo** (`page`) shown whole in the centre over a blurred, darkened copy of itself (so tall and wide photos both fit without cropping), with only the facility name on it (white, yellow bar, yellow line at the bottom); the tagline is now the first blue heading of the content; then the content (paragraphs, sub-headings, info cards, tick lists, pills, highlighted quote) with a sticky "School Facilities" sidebar; (3) sidebar `components/layout/sidebar.blade.php`, header Facilities dropdown and mobile drawer menu now list the 12 facilities from the same file. Photo mapping: Campus campus-1/campus-2, Transportation transportaion.jpg (second photo `transportation-1.jpg` missing), Laboratory laboratory/labrotart-1, Library library-1/library, Computer Lab computer-lab-2/computer-lab.png, Sports games/games-1, Music & Dance dancing/dancing-1, Skills Development painting/painting-1 (+ fun-activities for motor skills), Classroom Activity activities/activities-1, Needle Work needle/needle-1. **Missing photos** (blue icon placeholder shown until the file is added to `public/facilities/` with this name): `safety.jpg`, `safety-1.jpg`, `karate.jpg`, `karate-1.jpg`, `transportation-1.jpg`. All 12 pages + homepage return 200. | NEW `resources/data/facilities.php`, `components/home/facilities.blade.php`, `components/facilities/detail.blade.php`, 5 new page views; rewritten 7 page views in `pages/facilities/`, `components/layout/sidebar.blade.php`, header, `shared/menu`; `pages/home.blade.php`; deleted `components/home/facilities-carousel.blade.php` and the 7 old `components/facilities/*` (our-campus, transportation, laboratory, library, computer-lab, sports, music-dance) |

> **Backend exception (approved by you on 2026-12-10):** 5 view-only routes were added to `routes/web.php` for the new facility pages: `/safety-security`, `/karate`, `/skills-development`, `/classroom-activity`, `/needle-work` (`Route::view`, no controller, no database). The old `/swimming-pool` and `/auditorium` routes and their pages still exist (backend frozen) but are no longer linked anywhere.

| 2026-12-10 | **Facilities: endless smooth scroll, new photos, Smart Classes** | Homepage "Our Facilities" strip now glides continuously (CSS animation, about 70 px/s, one round = 60 s; change `--facilities-speed` in `components/home/facilities.blade.php`). The cards are printed twice so after the last card the first one simply follows, with no jump back; arrow buttons removed; soft fade at both screen edges; **stops while the mouse is on the cards** (or a card has keyboard focus) and continues when the mouse leaves; verified moving and pausing in real Chrome. New photos used: `safety.jpg` (a trimmed copy `safety-fit.jpg` is used because the original has a black band at the top; original kept), `karate.jpg`, `smart-class.jpg`. Transportation card keeps the first van in view (`home_pos`). **New facility "Smart Classes"** (13 facilities now) with page `/smart-classes` (one more `Route::view`, same pattern as the 5 approved ones); its text is a short PLACEHOLDER written by Claude, replace with the school's own content. Still missing: `safety-1.jpg`, `karate-1.jpg`, `transportation-1.jpg`, `smart-class-1.jpg` (pages use the first photo until then). | `components/home/facilities.blade.php`, `resources/data/facilities.php`, `routes/web.php`, NEW `pages/facilities/smart-classes.blade.php`, NEW `public/facilities/safety-fit.jpg` |

| 2026-12-10 | **Homepage section 2 redesigned: "What's New" + "About"** (replaces the Notice Board card) | Layout from the user's reference screenshot, colours/font are the site's own. White background, two columns with a round bullhorn icon (dotted blue ring, soft yellow glow) and a thin line between them. Left: heading renamed to **"Notices"** (2026-12-10) in blue with a two-colour underline; the notices **scroll upwards on their own** in a loop that never jumps back (printed twice; speed = 5 s per notice, min 12 s; only when there are 3 or more notices; soft fade top and bottom) and **stop while the mouse is on them**, verified in real Chrome; (yellow then blue, slanted end); notices from Admin > Notice (vertical) as rows with a blue date box (day + month in yellow), a yellow "NEW" tag for notices from the last 7 days, arrow when the notice has a link; the list scrolls after about 4 notices; "No Recent News Available" when empty. Right: "About, Sudarshan Central School" with the same underline, justified About text and a slanted "About More" button (blue, turns yellow on hover) linking to `/about-school`. **DEMO data:** 5 demo notices were added to the database (`hnews`, type `v`, dated 28 Nov - 10 Dec 2026): delete them in Admin > Notice when real notices exist. The About text is DEMO text written from details already on the site (founded 1 Nov 2002, Kankarbagh, run by Acharya Sudarshan Foundation): replace it in the component. | `components/home/notice-board.blade.php`; database `hnews` (5 demo rows) |

| 2026-12-10 | **Hidden: old blue About section** ("Learning Begins With Us, Best school in Patna") | Commented out on the homepage on request (the new "Notices + About" section now covers About). The component file is unchanged; to show it again remove the `{{-- --}}` around `<x-home.new-about />` in `pages/home.blade.php`. Trustees (blue) is now followed directly by Our Facilities. | `pages/home.blade.php` |

| 2026-12-10 | **Notices pages (dynamic)** | NEW `/notices` (all notices: blue banner, rows with date box, NEW tag for the last 7 days, 2-line preview, "Read More") and `/notices/{id}` (the full notice with the admin editor's formatting: paragraphs, headings, lists, tables, links, images; date; "View Attachment / Link" button when the notice has a link; "All Notices" button; sidebar with 5 other notices; unknown id = 404). Data is read live from the existing `HNews` model (type "Vertical" from Admin > Notice), so adding/editing/deleting a notice in the admin updates the pages straight away. Homepage Notices: every notice now opens its own page, shows a plain-text preview, "View All" link next to the heading, newest first. Sorting is by "newest added" because the `HNews` model has `$timestamps = false`, so notices created in the admin get **no date** (no date box/NEW tag; a bell icon is shown instead). Fix if wanted (backend, 1 line): set `$timestamps = true` in `app/Models/HNews.php`. Demo notice "Admissions" now has longer formatted text, and the 5 demo notices were re-dated to match the order they were added (28 Nov to 10 Dec). Backend: 2 more view-only routes `Route::view('notices')` and `Route::view('notices/{id}')` (no controller). | NEW `pages/notices/index.blade.php`, `pages/notices/show.blade.php`, `components/notices/style.blade.php`; `components/home/notice-board.blade.php`; `routes/web.php`; database demo rows |

| 2026-12-10 | **Admin: notices easier to find** | The admin notice list was working (`/admin/notice`) but its menu item was called "Manage News". Renamed to **"Manage Notices"** in the admin sidebar. The list now shows notices as plain text (no raw `<p><strong>` code from the editor). Admin panel name "Liter Valley" changed to "Sudarshan Central School", and the bottom-left email now shows the logged-in admin's email instead of `admin@literavalley.in`. Admin login (local demo): `/admin`, `admin@gmail.com` / `admin@1275`. | `admin/include/sidebar.blade.php`, `admin/include/layout.blade.php`, `admin/notice/index.blade.php` |

| 2026-12-10 | **Admin: new notices not appearing on the site (fixed)** | Cause: the Add Notice form pre-selected **Horizontal**, which only feeds the small news ticker under the homepage banner, not the Notices section / Notices pages (those use **Vertical**). Tested end to end through the admin: Vertical notices appear and edits show immediately; Horizontal never reaches the Notices section. Fix (admin views only): the field is now called **"Show in"** with options **"Notices section (Vertical)"** (now the default for new notices) and **"News ticker (Horizontal)"**, plus a help line explaining both; the admin list shows a "Notices section" / "News ticker" tag instead of V/H. The user's notice "hello" (id 11) is still type Horizontal: switch it in Edit if it should be in the Notices section. Test notices created during the check were deleted. | `admin/notice/create.blade.php`, `admin/notice/edit.blade.php`, `admin/notice/index.blade.php` |

| 2026-12-10 | **Admin: notices are only for the Notices section** | On request, the "Show in" choice was removed from Add Notice and Edit Notice: every notice saved in the admin now goes to the homepage "Notices" list and the Notices pages (hidden field `type = v`), with a short info line on the form. Tested: a notice added through the admin appears on the homepage and on /notices (test deleted). Note: the homepage news ticker under the banner (type `h`) can no longer get new items from the admin; the old ticker notice "hello" (id 11) stays there until it is edited (saving it moves it to the Notices section) or deleted. | `admin/notice/create.blade.php`, `admin/notice/edit.blade.php` |

| 2026-12-10 | **Admin: upload image or PDF with a notice** | Add/Edit Notice now has "Attach an image or PDF" (JPG, PNG, WEBP, GIF, PDF; up to 10 MB) and "Or a web link". Files are saved in `public/uploads/notices/` and their path is stored in the existing `link` column (**no database change**). Edit shows the current file with a "Remove" tick box; choosing a new file replaces it (old file deleted); deleting a notice deletes its file. Website notice page: an image is shown under the text, a PDF opens in a viewer (on phones: "Open PDF" button), plus "View Image / Open PDF" and "Download" buttons; a web link shows an "Open Link" button. Wrong file types are refused with a clear message. Tested end to end (upload image, upload PDF, refuse .txt, edit keeps file, replace, remove, delete); test rows and files removed. **Backend change (needed for uploads):** `app/Http/Controllers/Admin/NoticeController.php` (store/update/destroy now handle the file). | `NoticeController.php`, `admin/notice/create.blade.php`, `admin/notice/edit.blade.php`, `admin/notice/index.blade.php`, `pages/notices/show.blade.php` |

| 2026-12-10 | **Admin: Dashboard link fixed** | Cause: the sidebar "Dashboard" link pointed to `#`, so from any other admin page clicking it only moved the yellow highlight and stayed on the same page; "Dashboard" was also always highlighted and the top bar always said "Dashboard". Fix: Dashboard link now opens `admin.dashboard`; the highlight follows the page that is open (e.g. Edit Notice highlights "Manage Notices", also after the browser Back button); the top bar shows each page's own title. Tested in a real browser: login → Notices → Edit → Dashboard → Gallery → Back. "Alumni Request" in the sidebar still has no page (`#`). | `admin/include/sidebar.blade.php`, `admin/include/layout.blade.php`, `admin/include/topnav.blade.php` |

| 2026-12-10 | **About: new content + photos** | Homepage "About" column (in the Notices + About section): demo text replaced with the school's own About Us text + 3 facts (Since 1 November 2002, 24 Years of Service, CBSE Curriculum). About page `/about-school` rebuilt with the school's content: (1) About Us with campus photo, "Since 2002" badge and links to Classrooms / Laboratories / Library / Computer Facilities / Activity-based Learning; (2) blue key-facts band; (3) Our History "Our Journey of Knowledge and Education" with a milestones card (2002 founded, inspiration, today: 24 years; more milestones can be added there); (4) Purpose and Inspiration with Acharyashri Sudarshan's photo and the mission quote. The history text supplied repeated the Purpose paragraph word for word, so the History part keeps the founding sentence and the Purpose part has the full text (no paragraph shown twice). The line "The school's detailed history and milestones will be added here." is a note, not shown to visitors. Removed: all old About text and photos, which were another school's (Litera Valley: founded 2007, Mount Litera, Shri Amit Prakash, building and award photos) and the "Our Belief System" block (old copy is kept at scratchpad backup only). Page banner is now `facilities/campus-1.jpg`; page title/description and share tags now point to this site instead of literavalleyschool.in. Still to do (other pages): ~35 pages use the old Litera Valley banner `image/JPG/About-us-school.png`; the header/footer/site data still mention Litera (Literati, Litera Times menu links, login link, footer emails, structured data). | `components/about/about.blade.php`, `pages/about/about-school.blade.php`, `components/home/notice-board.blade.php` |

| 2026-12-10 | **Footer redesigned** | New footer on all pages (`partials/footer.blade.php`), site blue with a yellow top line, master Poppins font (the old footer forced `font-sans`). Columns: school logo (`sudharsan-logo.png`) + name + one-line about + social icons (no links yet, same as header) / Quick Links (About Us, Notices, Admission Process, Mandatory Disclosure, Our Team, Gallery, Careers, Contact Us) / Facilities (first 8 from `resources/data/facilities.php`) / Contact Us: address "Sudarshan Central School, Chandmari Road, Kankarbagh, Patna-20, Bihar." (opens Google Maps), phones +91 9204759402 and +91 9204759408 (tap to call), email principalscskankarbagh@gmail.com (tap to email). Bottom bar: © current year + "Designed and developed by Fillip Technologies". Removed: old Litera Valley logo, old Kumhrar address, Litera phone numbers and emails, the fake Newsletter box (it only redirected to /contact), Disclaimer / Privacy policy links that went nowhere, and the "not affiliated with any other school using SCS" disclaimer. Phone: Quick Links and Facilities sit side by side. | `partials/footer.blade.php` |

| 2026-12-10 | **Insights into Our School (new homepage section)** | Added right after Our Facilities. Layout from the user's reference (coloured band, centred heading, 4 cards: word / thin line / meaning); colours and font are the site's own: blue band with faint dot pattern, heading in white with a yellow bar, darker-blue cards with a yellow line; on hover a card lifts and turns yellow with blue text. Content: Sanskar (Restoration of Humanity), Sanskriti (Tradition of Meritocracy), Virasat (Commitment to the Core), Samridhi (Total Salvation). 4 in a row on desktop, 2x2 on tablet and phone. | NEW `components/home/insights.blade.php`; `pages/home.blade.php` |

| 2026-12-10 | **Homepage: 2 sections hidden** | On request, commented out in `pages/home.blade.php`: `<x-home.stat-section />` (18+ Years / 3000+ Students / 150+ Teachers / 100+ Success Rate) and `<x-home.campus-information />` ("Our School Information": Litera Valley building photo, 8094 sq m campus, 80 rooms, play ground). Files kept; remove the comment marks to show them again. After Insights into Our School the page now continues with the Quote section. | `pages/home.blade.php` |

| 2026-12-10 | **Manager + Principal messages** | Content in one data file `resources/data/leaders.php` (user's text, photos `home/manager.jpg` and `home/principal.jpg`, per-photo focus). (1) NEW homepage section "Messages from Our Leadership" right after the Founder's Message: Manager (Mr. Uday Shankar, Manager, Acharya Sudarshan Foundation) and Principal (Ms. Divya Sharma) side by side, photo, "From the ... Desk", name, role, short preview, "Read Full Message". (2) `/principal-message` now shows Ms. Divya Sharma's full message (old Litera content component `about/principal-message.blade.php` no longer used, file kept). (3) NEW `/manager-message` with the full "From the Manager's Desk" message (heading "24 Years of Excellence – Inspiring Minds, Shaping Futures", vision quote, sign-off) and the management note under the photo. Both pages: campus banner, sticky photo, "Also read" link to the other message. "Manager's Message" added to the About Us menu (header + mobile drawer). **Backend:** 1 view-only route `Route::view('manager-message')`. | NEW `resources/data/leaders.php`, `components/home/leadership.blade.php`, `components/about/leader-message.blade.php`, `pages/about/manager.blade.php`; `pages/about/principal.blade.php`, `pages/home.blade.php`, `components/layout/header.blade.php`, `shared/menu.blade.php`, `routes/web.php` |

| 2026-12-10 | **Manager + Principal moved into the existing message section** | On request, no separate section: the "Messages from Our Leadership" section was removed (`components/home/leadership.blade.php` deleted) and the existing homepage "The Director - Message / The Principal - Message" section (`components/home/authority.blade.php`) now shows **The Manager - Message** (Mr. Uday Shankar) and **The Principal - Message** (Ms. Divya Sharma) with the same design (blue band, yellow box with name, role, short quote, READ MORE, photo on the right), equal-height boxes. Short quotes are taken from their own messages (`title` + `tagline` in `resources/data/leaders.php`). Replaced: Mr. Amit Prakash / Desmond Jude D'Monte and their photos (another school). READ MORE opens /manager-message and /principal-message. | `components/home/authority.blade.php`, `resources/data/leaders.php`, `pages/home.blade.php` |

| 2026-12-10 | **Our Mission & Vision (homepage, rebuilt + moved)** | The existing `components/home/mission-vision.blade.php` (another school's mission/vision text + Unsplash stock photos) was rebuilt with the school's own text and moved to right after "Insights into Our School" (no duplicate section). Three cards: **Our Mission** (statement + "We strive to:" 5 points with yellow ticks), **Our Vision** (blue card: vision statement highlighted + "We envision a learning community..."), **Our Educational Philosophy** (side card, 3 dot points: "every child deserves the opportunity to learn...", "educational approach combines...", "we encourage students to ask questions..."). 3 columns on desktop, stacked on phones. The /mission-vision page itself is not changed yet. | `components/home/mission-vision.blade.php`, `pages/home.blade.php` |

| 2026-12-10 | **Mission / Vision / Philosophy redesigned + quotes hidden** | Quotes strip (`<x-home.quote />`: Malcolm X, Aristotle, Benjamin Franklin, Malcolm Forbes) commented out in `pages/home.blade.php`. Mission & Vision section redesigned: top row = school photo `facilities/library-1.jpg` (students reading) with the blue **Our Vision** card overlapping it + **Our Mission** statement with "We strive to" as 5 small icon cards (2 per row, last full width); bottom = blue **Our Educational Philosophy** band with 3 numbered yellow icon circles joined by a dotted line ("How We Teach"). Faint dot background. Phones: everything stacks. Same text as before. | `components/home/mission-vision.blade.php`, `pages/home.blade.php` |

| 2026-12-10 | **Mission / Vision / Philosophy: simpler card design** | User: "still not looking good". Replaced the mixed layout (overlapping card + small icon cards + big blue band + dot background) with one consistent pattern: heading "Mission, Vision & Philosophy" and **3 matching cards** side by side, each with a school photo on top (`smart-class.jpg`, `library-1.jpg`, `painting.jpg`), a yellow icon badge on the photo edge, title with yellow underline, and the text (Mission: statement + 5 points; Vision: statement + envision text; Philosophy: 3 dot points). The middle Vision card is highlighted in blue with white text. Hover: card lifts, photo zooms slightly. Light `#F5F8FD` background. Desktop 3 columns, tablet 2 + 1, phone stacked. | `components/home/mission-vision.blade.php` |

| 2026-12-10 | **Homepage: 3 more old sections hidden** | On request, commented out in `pages/home.blade.php`: `<x-home.highlights>` ("O'Quinn Schools" events slider with empty "Campus Image"), `<x-home.germany>` ("Global Learning With Germany", broken image) and `<x-home.partners>` (partner logos: Goethe Institut, Torrins, Zee Learn awards... from another school). Files kept. Homepage order now: Slider, Founders, Notices + About, Founder's Message, Trustees, Facilities, Insights, Mission/Vision/Philosophy, Manager + Principal messages, Student testimonials, Gallery (news-event). | `pages/home.blade.php` |

| 2026-12-10 | **Homepage Gallery Highlights: 9 photos** | The section (`components/home/news-event.blade.php`) read only from Admin > Manage Gallery, which is empty, so it showed just a heading. Rebuilt: 9 photos in a grid with some larger tiles (desktop 4 columns: big campus photo, tall dance photo, ...; phone 2 columns with the campus photo full width), caption on each photo, hover zoom + expand icon, click opens a full-size viewer (previous / next buttons, arrow keys, Esc or click outside to close, "3 / 9" counter), "View Full Gallery" button to /gallery-view. Photos: Admin gallery images when there are 9 or more; otherwise the school's own photos (campus-1, dancing, karate, labrotart-1, smart-class, library-1, activities-1, painting, computer-lab-2 from `public/facilities`). Tested in a browser. Note: `public/gallery` only has old test uploads (lion, bracelet, van logo, WhatsApp images). | `components/home/news-event.blade.php` |

| 2026-12-10 | **Gallery Highlights: 2 rows x 5 columns** | On request, the mixed-size grid was replaced by an even grid of **10 landscape (4:3) photos, 2 rows x 5 columns** on desktop (phone: 2 columns x 5 rows). Added a 10th photo `facilities/games.jpg` ("Indoor Games"). Captions, hover zoom, full-size viewer (now "x / 10") and "View Full Gallery" kept; admin gallery photos are used when there are 10 or more. Viewer re-tested in a browser. | `components/home/news-event.blade.php` |

| 2026-12-10 | **Gallery cards bigger + alumni section hidden** | Gallery Highlights grid widened (container `max-w-7xl` to `max-w-[1600px]`, bigger gaps and captions), so each of the 10 photos is about 15% larger on a laptop screen; still 2 rows x 5 columns. Alumni section "See Yourself Here" (`<x-home.students-testimonials>`, empty) commented out in `pages/home.blade.php`. The homepage now ends with the Gallery, then the footer. | `components/home/news-event.blade.php`, `pages/home.blade.php` |

| 2026-12-10 | **Gallery page fixed (/gallery-view)** | Problem: the page read only from Admin > Manage Gallery (empty) and showed "No galleries found"; it also had the Litera Valley banner and share tags, and the footer "Gallery" link pointed to `/gallery` (which hits the old `public/gallery` uploads folder). Rebuilt the page: campus banner, "Our Gallery" heading, category filter buttons with counts (All, Campus, Academics, Activities, Sports & Culture), 4-column grid of landscape photos (phone 2 columns) with caption + category, hover zoom, full-size viewer (previous / next, arrow keys, Esc, "2 / 6" counter, follows the selected category). Photos: Admin gallery photos grouped by gallery type when there are any; otherwise 20 school photos from NEW `resources/data/gallery.php`. Footer link fixed to `/gallery-view`. Tested in a browser (20 photos load, filters, viewer). Old page view kept at scratchpad backup only. | `pages/gallery/gallery.blade.php`, NEW `resources/data/gallery.php`, `partials/footer.blade.php` |

| 2026-12-10 | **Top bar: only Mandatory Disclosure + Career + icons** | On request, the homepage top bar now shows only "Mandatory Public Disclosure", "Career" and the social icons. Gallery, Alumni, Results and the Download dropdown (BLISS, Literati, Campus Chronicles, Litera Times) are inside a Blade comment in `components/layout/header.blade.php` (remove the comment to show them again). Gallery is still in the main menu. Noticed: the admission pop-up image `home/pop-upphoto.png` reads "Sai Sudharsan School" and "2027–28" (to check with the school). | `components/layout/header.blade.php` |

| 2026-12-10 | **Mission & Vision page updated (/mission-vision)** | Old Litera text and banner replaced with the school's own Mission / Vision / Educational Philosophy text (same as the homepage section). Layout: campus-2 banner; "Mission, Vision & Philosophy" heading with intro and 3 jump cards; Our Mission (smart-class photo + statement + 5 "We strive to" points with icons); Our Vision (blue band, quote box + text, library photo); Our Educational Philosophy (painting photo + 3 point cards). Text now lives in one place, NEW `resources/data/mission-vision.php`, used by both the page and the homepage section (homepage look unchanged). Title / meta tags now the school's own and use `url()`. Checked at 1440px and 390px. Old component kept at scratchpad backup only. | `components/about/mission-vision-corevalues.blade.php`, `pages/about/missionandvision.blade.php`, `components/home/mission-vision.blade.php`, NEW `resources/data/mission-vision.php` |

| 2026-12-10 | **About Us menu: Director, Headmistress, Educators hidden** | On request, "Meet the Director", "Meet the Headmistress" and "Our Educators" are commented out of the About Us menu (desktop `components/layout/header.blade.php` and mobile `shared/menu.blade.php`), and the footer "Our Team" link (same /our-team page) too. About Us now: About School, Mission & Vision, Manager's Message, Meet the Principal. The pages themselves still exist at their URLs; remove the comments to show the links again. | `components/layout/header.blade.php`, `shared/menu.blade.php`, `partials/footer.blade.php` |

| 2026-12-10 | **Academics menu replaced** | On request, all old Academics items (PPSP, PSP & MSP, SSP & SSSP, Our Academic Principles, Examination, Annual Calendar, Transfer Certificate, Alumni Registration, Student Leadership, Academic Achievers, RTE) removed from the menu (pages still exist). New dropdown, desktop and phone: Activity Calendar, Education Policy, Educational Excursions, Fee Structure (all `#` until their pages are made), Image Gallery (`/gallery-view`), Transport Facilities (`/transportation`). Phone menu list now built from one loop. | `components/layout/header.blade.php`, `shared/menu.blade.php` |

| 2026-12-10 | **Navbar order changed** | On request the navbar is now: Home, About Us ▾, Academics ▾, Feedback, Facilities ▾, News & Events, Image Gallery, Admission ▾, Contact Us. Co-Curricular (Sports, Clubs & Societies, IAYP, PASCH, House System, Star Achievers) and Download (BLISS, Literati, Campus Chronicles, Litera Times) removed from the navbar (pages still exist). Feedback is `#` (does nothing) until its page is made; News & Events links to `/notices` for now; Image Gallery to `/gallery-view`. `$menu` entries can now be a plain link (`'href'`) or a dropdown (`'items'`); site paths go through `url()` (works in a sub-folder); `#` links do nothing on click. Phone menu (`shared/menu.blade.php`) changed to the same order. Fits on one line at 1280px and 1440px. | `components/layout/header.blade.php`, `shared/menu.blade.php` |

| 2026-12-10 | **"Get in Touch" form + map (homepage + Contact page)** | Checked first: the site already has a dynamic form, the Admission Enquiry (`FormController@storeData`, `enenquiries` table, Admin > Enquiry Forms at `/list/enquiry` with Excel export + delete). Reused it, no new table. NEW shared component `components/shared/enquiry-map.blade.php`: form on the left (Student, Mobile, Father, Mother, Class Pre-Nursery to VIII, Location, Message), Google map of the school on the right with an address / phones / Get Directions card. Hidden `form_source=inline`: after a failed submit, errors and typed values show in this form (not the pop-up) and the page scrolls to it; success shows the existing success message. Pop-up (`partials/enquiry.blade.php`) no longer opens for this form's errors. Homepage: placed after Gallery Highlights. Contact page rebuilt: campus banner, 3 cards (Visit Us, Call Us, Email Us) + the same form/map; old Litera address, map, email, phone and office hours removed (backup in scratchpad). **Security fix (backend):** `/list/enquiry` and the enquiry delete route were open without login; now behind `admin.auth`. Tested: submit saved and shown in Admin > Enquiry Forms, error case, then test row deleted. | NEW `components/shared/enquiry-map.blade.php`, `components/contact/contact-us.blade.php`, `pages/contact/contact.blade.php`, `pages/home.blade.php`, `partials/enquiry.blade.php`, `routes/web.php` |

| 2026-12-10 | **Founder's Message on the About page** | On request, the homepage Founder's Message section (`components/home/founder-message.blade.php`) is also shown at the end of the About page, after Purpose and Inspiration. Same component, so text and photo stay the same in both places. | `pages/about/about-school.blade.php` |

| 2026-12-10 | **Founder's Message page + menu item** | On request (instead of adding it to the About page, which was undone): new page `/founder-message` built like Manager's Message (`components/about/leader-message.blade.php`, key `founder`): founder photo, name, role, the 2 message paragraphs, sign-off, and "Also read" links to the Manager and Principal messages. Content added as `founder` in `resources/data/leaders.php` (same text as the homepage Founder's Message section). "Founder's Message" added to About Us (desktop + phone), before Manager's Message. The homepage Manager/Principal section is limited to those two. The "Also read" links are now closer together. | NEW `pages/about/founder.blade.php`, `resources/data/leaders.php`, `routes/web.php`, `components/layout/header.blade.php`, `shared/menu.blade.php`, `components/home/authority.blade.php`, `components/about/leader-message.blade.php`, `pages/about/about-school.blade.php` |

| 2026-12-10 | **Top bar moving alert + "Admission Enquiry" button** | Top bar (all pages): the empty left side now has a yellow "ALERT" tag and a moving line: "Admissions Open for Session 2027–28 ✦ Pre-Nursery to Class VIII ✦ CBSE Curriculum, Kankarbagh, Patna ✦ Call +91 9204759402 / +91 9204759408" (text in `$alerts` in the header). It loops smoothly, pauses on hover, stops for users who prefer reduced motion, and opens the enquiry form when clicked. Navbar LOGIN button replaced by "Admission Enquiry" ("Enquiry" on phones, with a small yellow pulse dot) that opens the existing enquiry pop-up (saved to Admin > Enquiry Forms; yellow blinking dot removed later on request). New global `openEnquiryForm()` / `closeEnquiryForm()` in `partials/enquiry.blade.php`; the pop-up now also closes on background click and Esc, and the close button removes `flex` too (before it only added `hidden`). Admin login is still at /admin. Tested in a browser at 1440px and 390px. | `components/layout/header.blade.php`, `partials/enquiry.blade.php` |

| 2026-12-10 | **Demo mode: unfinished pages don't open + Litera clean-up + WhatsApp number removed** | For the client demo. **Demo guard** (`layouts/app.blade.php`): all menu items and buttons stay visible, but links to pages that are not finished show a "This page is coming soon." message instead of opening (Mandatory Public Disclosure, Career/Careers, Admission Overview, Online Registration, Fee Payment, Feedback, Activity Calendar, Education Policy, Educational Excursions, Fee Structure, and any old page linked from inside a page). Finished pages open normally; the list is `$readyPages` (home, about-school, mission-vision, founder/manager/principal message, gallery-view, notices + single notices, contact, all 13 facility pages). **When a page is finished, add its path to `$readyPages`.** Files (PDF/images), phone, email, maps and outside links are not affected. Links to `#open-enquiry` open the enquiry pop-up ("Admission Enquiry" in the Admission dropdown, desktop and phone). Links written as "/page" now also work when the site is in a sub-folder. **Litera Valley removed:** search-engine data in the layout (website, logo, phone 7360011319, Kumhrar address, map point) replaced with the school's own; homepage share tags now use the school's URL and photos; Admission Enquiry / Online Registration / Fee Payment links to the old school's online portal (lvs.mymschool.com) and the old login addresses removed (header, phone menu, slider, nav). Cross-checked all 23 finished pages: no Litera Valley, old portal, old phone or placeholder number left. **WhatsApp icon:** placeholder number (919999999999) removed; icon stays but does nothing until the real number is added. Tested in a browser. Still pending: the pop-up image `home/pop-upphoto.png` reads "Sai Sudharsan School" (it's text inside the picture). Unfinished pages still open if someone types their address directly. | `layouts/app.blade.php`, `pages/home.blade.php`, `components/layout/header.blade.php`, `shared/menu.blade.php`, `components/home/slider.blade.php`, `components/layout/nav.blade.php` |

| 2026-12-10 | **Phone: sticky navbar + menu shortcuts fixed** | Phone menu (drawer) top row showed "Online Registration" and "Fee Payment" (old school's portal shortcuts, too wide so the row was cut off). Replaced with 3 equal shortcuts that fit: Home, Enquiry (closes the menu and opens the enquiry form), Call Us (+91 9204759402). Navbar sticky below xl (phones/tablets): `sticky -top-9` on the header, so the blue top bar (36px) scrolls away and the white bar (logo, Enquiry, menu button) stays at the top. Desktop unchanged. Tested at 390px on Home and About. | `shared/menu.blade.php`, `components/layout/header.blade.php` |

| 2026-12-10 | **Trustees: name list replaced by truste-3 photo** | On request, the "Managing Trustees" text list (left side of the Trustees section) is removed and the truste-3 photo is in its place, in the same frame as the 4 trustee cards and the same size. No name yet: set `name` / `role` in `$featured` at the top of the file and they show under the photo. Checked at 1440px and 390px. | `components/home/trustees.blade.php` |

| 2026-12-10 | **Trustee role + homepage tab title** | truste-3 card now shows "Managing Trustee" under the photo (name to be added later in `$featured`). Homepage browser-tab title (and share title) changed from "Welcome to Sudarshan Central School, the Best School in Patna" to "Sudarshan Central School". Layout: fallback title "Default Website Title" changed to "Sudarshan Central School"; old commented-out duplicate `<title>` removed. | `components/home/trustees.blade.php`, `pages/home.blade.php`, `layouts/app.blade.php` |
