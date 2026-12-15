<div align="center">

# 🎟️ CMJ Q — Smart Queue System

### Smart reservations, digital queue & QR check-in for **Children's Museum Jordan**

*Less waiting. More wonder.*

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Stripe](https://img.shields.io/badge/Stripe-Checkout-635BFF?style=for-the-badge&logo=stripe&logoColor=white)
![Google Gemini](https://img.shields.io/badge/Google%20Gemini-AI-8E75B2?style=for-the-badge&logo=googlegemini&logoColor=white)
![Cloudflare](https://img.shields.io/badge/Cloudflare-Workers%20AI-F38020?style=for-the-badge&logo=cloudflare&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-88CE02?style=for-the-badge&logo=greensock&logoColor=black)

<br>

<img src="docs/screenshots/landing-home.png" alt="CMJ Q landing page — an interactive story of a family visit: arrive, wait, book, check in, enter, explore" width="100%">

</div>

<br>

> **CMJ Q** is a full-stack web application, built as a graduation project, that turns a museum visit into a smooth digital journey. Families book a time slot online and pay securely. At the entrance they check in with a QR code, then wait in a live digital queue instead of a physical line. Children keep an AI-powered **Adventure Passport** that rewards them for learning.
>
> ⚠️ CMJ Q is a proposed system and **not** the official booking system of Children's Museum Jordan.

---

## 📑 Table of Contents

- [Overview](#-overview)
- [Main Features](#-main-features)
- [User Roles](#-user-roles)
- [Tech Stack](#-tech-stack)
- [Screenshots](#-screenshots)
- [System Workflow](#-system-workflow)
- [Database Overview](#-database-overview)
- [Installation](#-installation)
- [Environment Configuration](#-environment-configuration)
- [Running Locally](#-running-locally)
- [Future Improvements](#-future-improvements)
- [Author](#-author)

---

## 🔭 Overview

### The problem
On busy days, families at a children's museum queue at the ticket counter. They don't know whether a visit slot is still available, and young children lose patience before they even get inside. Staff manage arrivals by hand and have no clear view of who is waiting and who is already inside.

### The solution
CMJ Q replaces the physical line with a digital flow:

| | |
|---|---|
| 🗓️ **Book ahead** | Visitors pick a one-hour time slot with live remaining capacity and choose their tickets. |
| 💳 **Pay securely** | Paid bookings go through **Stripe Checkout**. Free bookings are confirmed instantly. |
| 📱 **QR check-in** | Every confirmed booking gets a unique QR code that staff scan at the entrance. |
| ⏳ **Digital queue** | Staff move visitors through `waiting → inside → completed` in real time. |
| 🧒 **Learning rewards** | Children answer AI-generated questions, earn points and unlock rewards. |
| 🌍 **Bilingual** | The visitor pages, staff pages and public website support **Arabic (RTL)** and **English (LTR)**. |

---

## ✨ Main Features

<table>
<tr>
<td width="50%" valign="top">

#### 🎫 Booking & Payments
- Time slots shown only if they start at least **45 minutes** ahead and still have capacity
- Multiple ticket types per booking, with prices in **JOD** (3 decimals)
- Pending bookings hold their places for **45 minutes** while awaiting payment
- **Stripe Checkout** with a signed **webhook** to confirm payments
- Scheduled command (`app:expire-pending-bookings`) runs every minute to cancel unpaid bookings, and checks Stripe first so it never cancels a paid one
- Free bookings (total `0.000`) are confirmed immediately

</td>
<td width="50%" valign="top">

#### 📲 QR Check-in & Queue
- Unique 64-character QR token per confirmed booking, rendered as SVG with `endroid/qr-code`
- Staff scanner with **camera scanning** (`html5-qrcode`) or manual booking-number entry
- Live queue split into **Waiting** and **Inside**, with check-in, entry and completion timestamps
- Booking statuses: `pending · confirmed · waiting · inside · completed · cancelled · absent`

</td>
</tr>
<tr>
<td valign="top">

#### 🧭 Adventure Passport (for children)
- Parents create a passport for each child (name and age)
- **Google Gemini** generates age-appropriate multiple-choice challenges in Arabic or English
- **10 points** per correct answer; points are never taken away
- Rewards are granted automatically when a child reaches a reward's required points, and levels go up
- Digital and physical rewards; staff mark physical rewards as **received**

</td>
<td valign="top">

#### 🤖 AI-Powered Tools
- **Campaign Studio (Admin):** Gemini writes social-media captions and full marketing plans, Cloudflare Workers AI generates posters, and the admin approves or publishes the result
- Published campaigns get a public tracking link (`/campaign/{code}`) that counts visits
- **Museum chatbot:** a Gemini assistant on the public website and visitor pages that answers questions about the museum, rate-limited to 10 requests per minute

</td>
</tr>
<tr>
<td valign="top">

#### 📊 Admin Dashboard
- KPIs: registered visitors, bookings, revenue, waiting visitors, staff requests, pending reviews
- Revenue and booking-status charts, completion rate and booking distribution
- Recent bookings with search, status filter and sorting, filtered by date range

</td>
<td valign="top">

#### 🔔 More
- In-app notifications, with read and read-all
- Visitor reviews for completed visits, approved or rejected by the admin
- Bulk time-slot generator: date range, working days, opening hours and capacity
- Staff self-registration with admin approval
- Role-based middleware (`admin`, `staff`, `visitor`) and soft deletes on core tables

</td>
</tr>
</table>

---

## 👥 User Roles

| Role | How they get access | What they can do |
|---|---|---|
| 👨‍👩‍👧 **Visitor** | Registers on the site; the account is active immediately | Book time slots, pay with Stripe, view bookings and QR codes, cancel unpaid pending bookings, create child passports, play AI challenges, collect rewards, review completed visits, read notifications, edit profile |
| 🧑‍💼 **Staff** | Registers as staff; the account stays **pending** until an admin approves it | Dashboard with today's numbers, QR scanner and check-in, manage the waiting and inside queue, view bookings, hand out physical rewards, edit profile |
| 🛡️ **Admin** | Created from the command line with a secure seeder (see [Installation](#-installation)) | Dashboard and analytics; manage users and staff requests, ticket types, time slots (including bulk generation), bookings (view and cancel), payments, reviews (approve or reject), rewards; AI Campaign Studio; profile |

---

## 🛠️ Tech Stack

| Layer | Technologies |
|---|---|
| **Backend** | Laravel 12, PHP 8.2+, Eloquent ORM, Laravel Scheduler |
| **Frontend** | Blade templates, custom CSS (RTL/LTR), vanilla JavaScript; the public website is a JavaScript-rendered single page with GSAP + ScrollTrigger animations |
| **Database** | MySQL |
| **Payments** | Stripe Checkout + webhooks (`stripe/stripe-php`) |
| **AI** | Google Gemini API (challenges, chatbot, campaign text), Cloudflare Workers AI (campaign posters) |
| **QR** | `endroid/qr-code` (generation), `html5-qrcode` (camera scanning) |
| **Tooling** | Composer, Artisan, Stripe CLI (for local webhooks) |
| **Localization** | Laravel language files (`lang/ar`, `lang/en`) + `SetLocale` middleware; client-side translations on the public site and admin panel |

---

## 📸 Screenshots

> The screenshots below are taken from the project's public website at 1440 × 900.

### 🏠 Landing page
<img src="docs/screenshots/landing-home.png" alt="Landing page" width="100%">

<table>
<tr>
<td width="50%"><b>🌍 Arabic (RTL)</b><br><img src="docs/screenshots/landing-home-arabic.png" alt="Landing page in Arabic"></td>
<td width="50%"><b>🖼️ Exhibitions</b><br><img src="docs/screenshots/public-exhibitions.png" alt="Exhibitions gallery with category filters"></td>
</tr>
<tr>
<td><b>🎟️ Tickets</b><br><img src="docs/screenshots/public-tickets.png" alt="Admission tickets page"></td>
<td><b>❓ FAQ</b><br><img src="docs/screenshots/public-faq.png" alt="Frequently asked questions"></td>
</tr>
<tr>
<td colspan="2"><b>🧩 Programs</b><br><img src="docs/screenshots/public-about-programs.png" alt="Museum programs"></td>
</tr>
</table>

<!--
  Application screenshots: capture them from the running app, save them in
  docs/screenshots/ with these names, then remove this comment wrapper.

### 🧒 Visitor
<table>
<tr>
<td width="50%"><b>Visitor home</b><br><img src="docs/screenshots/visitor-home.png" alt="Visitor home"></td>
<td width="50%"><b>Booking — choose a time & tickets</b><br><img src="docs/screenshots/visitor-booking.png" alt="Booking page"></td>
</tr>
<tr>
<td><b>My bookings</b><br><img src="docs/screenshots/visitor-my-bookings.png" alt="My bookings"></td>
<td><b>Adventure Passport</b><br><img src="docs/screenshots/visitor-adventure-passport.png" alt="Adventure Passport"></td>
</tr>
<tr>
<td><b>AI challenges</b><br><img src="docs/screenshots/visitor-passport-challenges.png" alt="Passport challenges"></td>
<td><b>My rewards</b><br><img src="docs/screenshots/visitor-rewards.png" alt="My rewards"></td>
</tr>
</table>

### 🛡️ Admin
<table>
<tr>
<td width="50%"><b>Dashboard</b><br><img src="docs/screenshots/admin-dashboard.png" alt="Admin dashboard"></td>
<td width="50%"><b>Campaign Studio</b><br><img src="docs/screenshots/admin-campaign-studio.png" alt="AI campaign studio"></td>
</tr>
</table>

### 🧑‍💼 Staff
<table>
<tr>
<td width="50%"><b>Dashboard</b><br><img src="docs/screenshots/staff-dashboard.png" alt="Staff dashboard"></td>
<td width="50%"><b>Live queue</b><br><img src="docs/screenshots/staff-queue.png" alt="Staff queue"></td>
</tr>
</table>
-->

---

## 🔄 System Workflow

```mermaid
flowchart LR
    A[Visitor picks a time slot<br/>and tickets] --> B{Total price}
    B -- "0.000 JOD" --> D[Confirmed<br/>QR code issued]
    B -- "> 0" --> C[Pending<br/>45-minute payment window]
    C -- "Stripe payment succeeds<br/>(webhook)" --> D
    C -- "Window expires,<br/>no payment" --> X[Cancelled]
    D -- "Staff scans QR" --> W[Waiting]
    W -- "Staff allows entry" --> I[Inside]
    I -- "Staff completes visit" --> F[Completed]
    F --> R[Visitor can leave a review]
```

1. **Booking:** the visitor chooses a slot (it must start at least 45 minutes ahead), and the system checks remaining capacity inside a database transaction. Places held by unexpired pending bookings count as taken.
2. **Payment:** a Stripe Checkout session is created. The `checkout.session.completed` webhook marks the payment `paid`, confirms the booking, issues the QR token and sends a notification.
3. **Expiry:** every minute, `app:expire-pending-bookings` cancels unpaid bookings whose window has passed, after checking their Stripe session status.
4. **Arrival:** staff scan the QR code (or type the booking number) and the booking moves `confirmed → waiting` with a check-in time.
5. **Queue:** staff allow entry (`waiting → inside`) and complete the visit (`inside → completed`). Each step is timestamped.
6. **After the visit:** the visitor reviews the completed visit; the admin approves or rejects the review.

---

## 🗄️ Database Overview

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : makes
    USERS ||--o{ CHILD_PASSPORTS : "parent of"
    USERS ||--o{ CAMPAIGNS : creates
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ REVIEWS : writes
    TIME_SLOTS ||--o{ BOOKINGS : "booked in"
    BOOKINGS ||--|{ BOOKING_TICKETS : contains
    TICKET_TYPES ||--o{ BOOKING_TICKETS : "priced by"
    BOOKINGS ||--o{ PAYMENTS : "paid by"
    BOOKINGS ||--o| REVIEWS : "reviewed in"
    CAMPAIGNS ||--o{ AI_GENERATIONS : has
    CHILD_PASSPORTS ||--o{ AI_CHALLENGES : answers
    CHILD_PASSPORTS ||--o{ CHILD_REWARDS : earns
    REWARDS ||--o{ CHILD_REWARDS : "granted as"
```

| Table | Purpose | Key columns |
|---|---|---|
| `users` | Admins, staff and visitors | `role` (admin/staff/visitor), `status` (active/inactive/pending/rejected) |
| `ticket_types` | Admission categories | `price` (decimal 10,3), `is_active` |
| `time_slots` | One-hour visit slots | `start_at`, `end_at`, `capacity`, `status` |
| `bookings` | Reservations | `booking_number`, `qr_code_token`, `visitor_count`, `total_price`, `status`, `payment_expires_at`, check-in/entry/completion/cancellation times |
| `booking_tickets` | Tickets inside a booking | `quantity`, `unit_price`, `subtotal` |
| `payments` | Stripe payments | `stripe_payment_intent_id`, `amount`, `currency` (JOD), `status`, `paid_at` |
| `reviews` | Visit reviews | `rating`, `review_comment`, `approval_status`, `admin_id` |
| `notifications` | In-app notifications | `title`, `message`, `notification_type`, `is_read` |
| `child_passports` | Children's passports | `name`, `age`, `total_points`, `current_level` |
| `ai_challenges` | Generated questions | `category`, `question`, 4 options, `correct_answer`, `child_answer`, `is_correct`, `earned_points` |
| `rewards` / `child_rewards` | Reward levels & earned rewards | `level`, `required_points`, `reward_type` (digital/physical) · `status` (earned/received) |
| `campaigns` / `ai_generations` | Marketing campaigns & AI output | `campaign_goal`, `ai_content` (JSON), `poster_image`, `tracking_code`, `visit_count`, `status` |

---

## ⚙️ Installation

**Requirements:** PHP 8.2+, Composer, MySQL (for example via XAMPP), and a Stripe account in test mode. For the AI features you also need a Gemini API key and a Cloudflare account.

```bash
# 1. Clone the repository
git clone https://github.com/tamaraqweder/<repository-name>.git
cd <repository-name>

# 2. Install PHP dependencies
composer install

# 3. Create your environment file and app key
cp .env.example .env
php artisan key:generate

# 4. Create a MySQL database (e.g. smart_queue), set it in .env, then migrate
php artisan migrate

# 5. Seed ticket types
php artisan db:seed --class=TicketTypeSeeder

# 6. Create the admin account (asks for email and a password of 12+ characters)
php artisan db:seed --class=AdminSeeder

# 7. Make generated campaign posters publicly accessible
php artisan storage:link
```

> Optional: `php artisan db:seed --class=DemoDataSeeder` fills the database with demo records.

---

## 🔐 Environment Configuration

Copy `.env.example` to `.env` and fill in your own values. **Never commit `.env`**; it is already listed in `.gitignore`.

```dotenv
APP_NAME="CMJ Q"
APP_URL=http://127.0.0.1:8000

# Database (the project runs on MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_queue
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Stripe (use test keys while developing)
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx

# Google Gemini (AI challenges, chatbot, campaign text)
GEMINI_API_KEY=your_gemini_key
GEMINI_MODEL=your_gemini_model

# Cloudflare Workers AI (campaign posters)
CLOUDFLARE_ACCOUNT_ID=your_account_id
CLOUDFLARE_API_TOKEN=your_api_token
```

> The Gemini model and the Cloudflare image model are read in `config/services.php`; check there for the default values.

---

## ▶️ Running Locally

Open separate terminals:

```bash
# Web server
php artisan serve

# Scheduler: cancels unpaid bookings every minute
php artisan schedule:work

# Forward Stripe webhooks to your machine (Stripe CLI)
stripe listen --forward-to 127.0.0.1:8000/stripe/webhook
```

| Area | URL |
|---|---|
| Public website | `http://127.0.0.1:8000/museum` |
| Visitor / staff login | `http://127.0.0.1:8000/login` |
| Admin login | `http://127.0.0.1:8000/admin/login` |

---

## 🚀 Future Improvements

> These are **ideas, not implemented** features.

- 📧 Email or SMS booking confirmations and visit reminders
- 📡 Real-time queue updates for staff without refreshing (WebSockets)
- 🎯 Linking bookings to the campaign that brought the visitor (`bookings.campaign_id` exists but is not yet set during booking)
- 🔊 Read-aloud notifications for young visitors (a `read_aloud` column exists but is not yet used)
- 🧪 Automated feature tests for the booking, payment and queue flows
- 📱 Installable mobile experience (PWA)

---

## 👩‍💻 Author

<table>
<tr>
<td>

**Tamara Qweder**
Full Stack Developer · Background in Information Security & Digital Forensics
Graduate of the Full Stack program at **Orange Coding Academy**

[![GitHub](https://img.shields.io/badge/GitHub-tamaraqweder-181717?style=flat-square&logo=github)](https://github.com/tamaraqweder)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-0A66C2?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/your-linkedin-username)

</td>
</tr>
</table>

<div align="center">

<sub>Built as a graduation project · Not affiliated with or endorsed by Children's Museum Jordan.</sub>

</div>
