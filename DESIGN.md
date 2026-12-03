# Holomoc Design Direction

Direction for the public Holomoc website: the product catalog at holomoc.com and every page and component built on it. Written from the design as it stands today. Treat this file as the source of truth for look, feel and copy. Where it disagrees with a habit or a template default, this file wins.

Dial: ENERGY 3 / RHYTHM 2 / MOTION 2

Reading this as: a product catalog for venue owners and brand marketers who need immersive media, displays and AI solutions, in a dark, high contrast "stage lighting" visual language with one signal blue accent.

---

## The two hard rules

These come first because they are the parts that make a site look generated. Break either and the page fails review, whatever else is good.

### 1. No dash characters

No hyphen, en dash or em dash used as a separator, a decoration or a punctuation habit. Not in UI text, headings, labels, buttons, placeholders, alt text, meta titles, empty states, error messages, seed data or demo copy. Not as a decorative line in front of a label or heading. Not as a bullet.

Use instead:
- a comma, a period, a colon or parentheses for punctuation,
- two words with a space for compounds that we write ourselves (write "on site", "real world", "ready to deploy", not the hyphenated forms),
- a plain gap, spacing or a hairline rule for visual separation (a box edge, not a glyph),
- the word "to" for ranges ("12 to 24 months").

Where a dash is still allowed:
- Text that belongs to the client and was written by them (product descriptions, article bodies, official product names such as Holo-Wall and Holo-X). Do not rewrite their words silently. If a dash appears there, flag it to the owner and ask.
- Technical strings that never reach a reader as text: URL slugs, CSS class names, file names, HTML attributes, hex colours.

Test before shipping: search every rendered page for the dash characters and for two hyphenated words in text we wrote. The only hits allowed are client copy.

### 2. No AI sparkle or star icon

Never use the sparkle, star, twinkle or magic wand glyph, in any size, for any reason. It is the most recognisable sign of a generated AI website and it carries no meaning here.

- The sparkle glyph does not exist in the icon set. Do not add it back.
- AI Solutions is marked by a chat bubble, because the AI products are agents people talk to.
- When an icon is missing, use a plain neutral shape (grid, check, layers) or no icon. Never fall back to a sparkle.
- The same ban covers lightning, diamond, robot head and glowing orb icons used as generic AI decoration.

---

## Identity

Holomoc is an immersive media integrator based in Jakarta, building since 2007: projection mapping, displays, interactive and game experiences, simulators, and AI agents. The site should feel like walking into a dark venue where the work is lit: images glow, everything else steps back.

Personality: confident, precise, warm. Not playful, not corporate beige, not neon cyberpunk.

Signature move: the left sidebar catalog. Navigation is a catalog index, not a marketing menu. It stays visible, collapses to a narrow rail, and the current location is always filled in blue.

---

## Colour

One accent. Everything else is neutral. The page supports dark and light, with dark as the default when the visitor's system asks for it. A theme switch sits in the sidebar and the top bar, and the choice is remembered.

Accent
- Signal blue `#2563eb` for every primary button, every selected chip and the current location in the sidebar. No orange anywhere in the interface.
- Blue soft `#4f83f0` for hover.
- Accent coloured text: `#7ea6ff` on dark, `#1d4ed8` on light.
- Text colour on a blue fill is white (contrast above 5 to 1).

Dark theme
- Page `#0a0a0f`, sidebar `#0e0e15`, raised surface `#13131b`, higher surface `#1a1a25`.
- Text `#f4f3ee`, muted text `#a3a3b7`, faint text `#6f6f86` (decoration only, never for reading).
- Hairlines: white at 9 percent, stronger white at 17 percent.

Light theme (warm paper)
- Page `#f6f4ef`, sidebar `#efece5`, raised surface `#ffffff`, higher surface `#f2efe8`.
- Text `#13131a`, muted `#565669`, faint `#8a8a9c`.
- Hairlines: ink at 10 percent and 20 percent.

Holographic gradient (the only gradient)
- Violet `#8b5cf6` to blue `#3b82f6` to cyan `#22d3ee` to lime `#b6f23a`.
- Allowed in exactly two places: the single accent word in the home headline, and the hover outline on cards.
- Never as a page background, a button fill or a section wash.

Contrast: every text and background pair meets 4.5 to 1 (3 to 1 for large text). Test dark and light separately.

Product accent: each product page may set its own accent colour in the admin. It replaces the blue on that page only. Text on it is chosen automatically for contrast.

---

## Typography

- One family everywhere: DM Sans, on the public site and in the admin.
- Display and headings: DM Sans, weights 500 to 700, light tracking (minus 0.01 to minus 0.02 em), DM Sans is already tight at large sizes.
- Body and interface: DM Sans, weights 400 to 600, 16 px base, line height 1.6.
- Labels, counters and small metadata: DM Sans, 11 to 12 px, uppercase with generous tracking only for short labels of three words or fewer.
- Headline scale: home headline up to 5 rem, page titles up to 4 rem, section titles 1.8 to 2.7 rem, card titles 1.1 to 1.25 rem.
- Measure: paragraphs 62 characters wide at most.
- Fonts can be switched in the admin under Site content, Site and brand. The defaults above are the identity.

---

## Shape, space and depth

- Radius: small controls 10 px, buttons 14 px, cards 16 px, large panels 26 px. Pills only for chips.
- Space: 4 pt rhythm. Section padding scales from 56 to 104 px. Page gutter scales from 20 to 56 px. Content width tops out at 1320 px.
- Depth comes from hairlines and the hover outline, not from drop shadows. The only soft glow is under the primary blue button and under the product key visual.
- Glass (blur) is limited to the sticky top bar and the floating cards on dark surfaces. Nowhere else.

---

## Layout and navigation

Desktop
- A persistent left sidebar, 288 px wide, collapsible to a 76 px icon rail. Product pages open with the rail collapsed so the page gets the width.
- Sidebar order: logo, search (also Command K), Home, a "Catalog" group with the five sections as expandable rows (chevron, product counts on children), a "Company" group with Articles, Get In Touch, Login, then a short quote card and the theme switch.
- Active section is a filled blue row. The active category inside it is blue text.
- Top bar: breadcrumb, search, theme, shortlist, language switch, and one blue "Request a quote" button.

Product microsites
- Ten sections in the order the client defined: Hero, Concept and Workflow, Feature and Capabilities, Tech and Spec, Application and Use Case, Custom and Config, Project Requirement, Pricing and Engagement, FAQ, Related Solution and CTA.
- A second, local navigation: a vertical sticky list on desktop with a moving blue marker, a scrollable horizontal strip under the top bar on tablet and phone. It is separate from the sidebar and has its own scroll spy.
- Each product can switch sections off, reorder them, and change background, accent colour, animation and headline style.

Home rhythm (sections deliberately differ from one another)
1. Hero over generated tile art, with the gradient accent word.
2. Four entry cards.
3. A numbers strip.
4. Featured products in a four column grid.
5. Section cards with a photo each.
6. The solution finder, a goal and venue picker.
7. What we do, eight service cards.
8. Other works.
9. Client logos in two slow marquees.
10. How we work, a five step line.
11. Articles.
12. A closing quote panel.

Sections can be hidden or reordered from the admin.

Mobile: the sidebar becomes a drawer, product grids drop to one column, the microsite strip scrolls sideways, tap targets are at least 44 px, and a sticky bar offers "Request quote" and the shortlist on product pages.

---

## Components

- Primary button: blue fill, white text, soft blue glow, lifts 2 px on hover. One per view.
- Secondary button: hairline outline, no fill.
- Chip: pill, hairline, becomes blue when selected.
- Product card: 16 by 10 photo, category label on the photo, title, one line tagline, up to two venue tags, a text link and a round plus button for the shortlist. Hover zooms the photo slightly and draws the gradient outline.
- Section label ("eyebrow"): small mono caps in accent colour, no line or dash in front of it.
- Rich text: client written descriptions are never shown as one long column. They are split into a lead paragraph, a key statement panel, sub headings, numbered item cards (bullets become cards) and an outcome panel. The words stay the client's.
- What we do (home): a numbered index list on the left and one detail panel on the right. Hover, click or arrow keys change the panel. On phones it becomes an accordion.
- Shortlist: a drawer that collects products and carries chosen options into the quote form.
- Search: a centred dialog with keyboard control (arrows, Enter, Escape).
- Forms: visible labels, errors under the field, a success state with a WhatsApp follow up.
- Empty states say why they are empty and what to do next. Loading and error states are always designed.

---

## Imagery

- Real product photography leads everywhere a photo exists. Never crop faces or screens awkwardly, always keep the subject centred.
- Where no photo exists yet, a clearly labelled generated placeholder is shown (the tile and beam artwork). It is a placeholder, never presented as a final image.
- Client logos are shown on white tiles so every brand colour stays intact.
- Every image has a width and height, lazy loads below the fold, and has alt text. The hero image loads first.

---

## Icons

- Stroke icons, 1.7 px line, round caps, one family only.
- Icons appear in the sidebar (they are needed when it collapses to a rail), in utility buttons, and in the entry and service cards, where each icon must match its meaning.
- Banned: sparkle, star, magic wand, lightning, diamond, robot head, orb. See the hard rules.
- Decorative icons are hidden from assistive technology. Icon only buttons always have a text label.

---

## Motion

- Entrance: elements rise 18 px and fade in once as they enter the view, staggered by 80 ms.
- Hero tile art drifts very slowly. The gradient accent word shifts slowly. Client marquees move slowly and pause on hover.
- Hover: cards lift 4 px, buttons lift 2 px, photos zoom 4 to 6 percent.
- Everything respects the visitor's reduced motion setting and stops completely under it.
- Nothing blocks the content from being read or clicked.

---

## Copy and tone

- Plain, specific, short sentences. Say what the thing does and for whom.
- No marketing filler: not "seamless", "revolutionary", "cutting edge", "powerful", "effortless".
- Calls to action name the action: "Request a quote", "Chat on WhatsApp", "Find my solution", "Send request".
- No dash characters (see the hard rules). No emoji.
- English for the interface. Client written Indonesian copy stays as written.

---

## Content honesty

- Never invent products, prices, client names, testimonials, certificates, statistics or technical specifications.
- Real catalog content comes from holomoc.com. Anything not supplied yet is dummy text (lorem ipsum with neutral labels such as "Feature 1" or "Value to be confirmed") flagged as a placeholder in the admin, to be replaced by the client.
- Numbers on the site must trace to a real source (for example, the founding year, the count of client logos shown).
- Pricing is shown only as placeholder text until the client supplies it.

---

## Languages

- English is the default language. Indonesian is the second language. A two button switch (EN and ID) sits in the top bar on every page, shows the current language, and the choice is remembered for a year.
- Every word of interface text goes through the translation file `lang/id.json`, keyed by the English sentence. New text is written in English in the template and added to that file in the same change. Never hard code a visible sentence without a translation.
- Indonesian text follows every rule in this file, including the ban on dash characters. Write compounds as two words and rephrase instead of using a hyphen.
- Content managed in the admin has one version per language: site pages (Site content), product page sections (Microsite builder), and names, summaries, descriptions and SEO text (Translations). Anything not translated falls back to English, so a page is never empty.
- Client written copy keeps its own language. Draft Indonesian text prepared for the catalog is meant for the client to review and edit.
- The admin itself stays in English.

---

## Accessibility and quality bar

- Dark and light must both work. Test both before shipping.
- Keyboard reachable everywhere, visible focus ring (2 px blue), Escape closes dialogs and drawers.
- Landmarks, one h1 per page, labelled forms, skip link.
- No horizontal scroll from 320 px upward. Tested at 320, 375, 390, 430, 768, 1024, 1440 and 1920.
- Admin editable: every visible piece of text, image, colour and menu item must be editable from the admin, with drafts, preview and publish.
