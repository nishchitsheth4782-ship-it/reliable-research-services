# Hostinger Deployment Guide for Reliable Research Services

Your website is fully built, optimized for SEO & AEO, and ready for deployment on Hostinger!

## Option 1: Upload via ZIP File (Fastest & Easiest)

1. **Build the production files**: 
   The project has been built using `npm run build`. This generates an optimized `dist` folder containing all static HTML, CSS, JavaScript, and SEO assets (`robots.txt`, `sitemap.xml`, `llms.txt`).
2. **Compress the `dist` folder**:
   Zip the contents inside the `dist` folder.
3. **Upload to Hostinger File Manager**:
   - Log in to your **Hostinger HPanel**.
   - Navigate to **Files** -> **File Manager**.
   - Open your website's public folder (`public_html`).
   - Upload your zipped build archive and **Extract** it directly into `public_html`. Ensure `index.html`, `assets/`, `robots.txt`, `sitemap.xml`, and `llms.txt` are directly in the root of `public_html`.

---

## Option 2: Connect via GitHub (Automatic Deployments)

1. **Push your code to GitHub**:
   Push this repository to your GitHub account.
2. **Connect in Hostinger**:
   - Go to Hostinger HPanel -> **Git**.
   - Connect your GitHub repository.
   - Set Build Command: `npm run build`
   - Set Public Directory: `dist`
3. Hostinger will automatically build and deploy whenever you push updates!

---

## What is Included:
- **Exact Logo & Branding**: Reliable Research Services branding with official colors and tagline.
- **Full SEO & AEO Compatibility**: Schema.org JSON-LD markup (`Organization`, `WebPage`, `Article`), `robots.txt`, `sitemap.xml`, and `llms.txt` for AI/LLM search engines.
- **Interactive WhatsApp Marketing & Contact Form**: Direct mailto and WhatsApp integration (`wa.me/919979955963`).
