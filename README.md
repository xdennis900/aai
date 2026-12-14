# Asian Aviation Institute website: handover notes

## What this is
A static website: plain HTML, CSS and JavaScript, with images and MP4 videos. There is no build step, no database and no server-side code. Upload the whole folder to the web root and it works.

| File | Page |
| --- | --- |
| index.html | Home page (all main sections) |
| partners.html | Partner with AAI, including investors |
| green.html | Green campus and EECO policy alignment |
| local.html | Local business collaboration |
| privacy.html | Privacy notice (Thai PDPA) |
| th.html | Thai summary page (draft translation) |
| img/, logos/, video/ | Images, partner logos and videos |
| aai-concept.mp4, location.mp4, lmu-message.mp4 | Hero, location map and London Met videos |
| favicon.ico | Browser tab icon |

Total size is about 30 MB, most of it video.

## Hosting
Any static host works. Simple options:
- **Cloudflare Pages, Netlify or Vercel**: free tiers, automatic HTTPS, drag-and-drop or Git deploy.
- **Existing web hosting** (cPanel or similar): upload the folder contents to `public_html`.

Then:
1. Point **asianaviationinstitute.com** (and www) to the host. Redirect the .org and .net domains to the .com.
2. Make sure HTTPS is on, with http redirecting to https.

## Changes needed before going live
1. **Remove the draft banner.** Delete the `<div class="draft">…</div>` line near the top of each HTML file.
2. **Make the enquiry form submit for real.** It currently prepares an email for the visitor to send. Options:
   - a form service such as Formspree, Netlify Forms or Basin (set the form `action`, and remove the JavaScript submit handler in `index.html` that calls `preventDefault`); or
   - a small serverless function that emails info@ and stores enquiries.
   Keep the consent checkbox; it is required by the privacy notice.
3. **Email address.** All enquiries currently go to **info@elevateflightleadership.com**. When an AAI mailbox exists (for example info@asianaviationinstitute.com), find and replace it in every HTML file, and update the privacy notice.
4. **Fonts and privacy.** Fonts load from Google Fonts, which the privacy notice mentions. To avoid sending visitors' IP addresses to Google, self-host Montserrat, Inter and Noto Sans Thai (all open licence), then remove that paragraph from privacy.html.
5. **Social preview.** Add Open Graph tags (og:title, og:description, og:image using img/entrance.jpg) so shared links show a picture on WhatsApp, LinkedIn and Facebook.
6. **Basics:** a 404 page, sitemap.xml, robots.txt, and submission to Google Search Console. Analytics is optional; if added, use a cookie-free option (such as Plausible or Cloudflare Web Analytics) or update the privacy notice.

## Content still waiting on approvals (do not launch until cleared)
- Joining founders (Steve Fraser, TK, Dennis Keller) agree to public profiles; better photo of Steve.
- London Met approves the video and supplies Professor Sean's full name and title.
- Each preferred partner approves use of its name and logo.
- Permission for the MOU group photo (img/mou-signing.jpg).
- i.ACT and AEROTHAI happy for the NGAP+ film to be public.
- EECO confirms the green-policy figures on green.html.
- Privacy notice reviewed by a lawyer.
- Thai page reviewed by a native Thai speaker.

## Making edits later
Text is directly in the HTML. Faculty cards, founder profiles, partner logos and roadmap steps are short lists near the bottom of index.html inside the `<script>` block, so they are easy to update. Brand colours and fonts are set as CSS variables at the top of each page (`--aai-navy`, `--aai-gold` and so on).
