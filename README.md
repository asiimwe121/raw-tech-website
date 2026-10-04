# RAW Technology Uganda - Official Website

Official website for **RAW Technology Uganda**, a technology company providing innovative digital solutions. This website serves as the online presence for the company, showcasing services, enabling customer inquiries, and integrating with business tools like Odoo CRM and AI-powered chat.

##  Live Site

[https://rawtechnologyug.com](https://rawtechnologyug.com)

##  Features

- **Company Landing Page** — Overview of RAW Technology's mission, vision, and services
- **Services Showcase** — Detailed descriptions of offerings
- **Contact Form** — Direct inquiries sent via Brevo email API
- **AI Assistant** — Intelligent chat powered by Hugging Face
- **Odoo CRM Integration** — Customer data and leads synced with Odoo
- **SEO Optimized** — Includes `sitemap` and `robots` for search engine indexing
- **Responsive Design** — Works across desktop, tablet, and mobile
- **CORS Enabled** — Secure cross-origin API requests

## Tech Stack

| Layer | Technology |
|-------|------------|
| **Frontend** | HTML5, CSS3, JavaScript |
| **Backend** | PHP 8+ |
| **CRM** | Odoo (via JSON-RPC API) |
| **Email Service** | Brevo (formerly Sendinblue) |
| **AI** | Hugging Face Inference API |
| **Server** | Apache / Nginx (Linux) |

## Project Structure
RAW TECH/
├── index # Main landing page (HTML)
├── api/ # PHP backend
│ ├── config.php # Configuration (placeholders only — no secrets committed)
│ ├── odoo.php # Odoo API integration
│ ├── brevo.php # Brevo email integration
│ ├── ai.php # Hugging Face AI integration
│ └── contact.php # Contact form handler
├── images/ # Site assets (logos, banners, etc.)
├── robots # SEO robots.txt
├── sitemap # XML sitemap for search engines
└── README.md # This file
