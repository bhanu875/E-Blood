# 🩸 E-Blood: Advanced Blood Bank & Donation Management System

E-Blood is a comprehensive, multi-role web platform designed to streamline blood donation, inventory tracking, emergency request fulfillment, and donor matching. Built on the modern **Laravel** framework, it bridges the gap between **Donors**, **Hospitals**, **Receivers (Patients)**, and **Administrators** to save lives efficiently and effectively.

---

## 🌟 Key Features

### 👤 Role-Based Portals

#### 1. 🛡️ Admin Dashboard
*   **User Management**: Monitor, approve, or toggle statuses for all registered users (donors, hospitals, receivers).
*   **Activity Monitoring**: Track all active blood requests, donation logs, and fulfillment status in real time.
*   **Leaderboard & Gamification**: View top-performing donors ranked by donation frequencies and reputation scores.
*   **Campaign Coordination**: Create and manage localized blood drives and campaigns.

#### 2. 🏥 Hospital Workspace
*   **Live Blood Inventory**: Maintain a dynamic database of available and reserved blood units (`A+`, `A-`, `B+`, `B-`, `AB+`, `AB-`, `O+`, `O-`).
*   **Appointment Management**: Review, confirm, or mark donor appointments as completed (which automatically increments local blood stocks).
*   **Blood Request Management**: Receive, process, and dispatch blood units to receiver requests.
*   **Campaign Hosting**: Initialize and schedule public blood drives.

#### 3. 🩸 Donor Portal
*   **Active Availability Status**: Instantly toggle your status (`is_available`) to alert hospitals or receivers during emergencies.
*   **Health Questionnaire**: Interactive, digital health questionnaire to check eligibility prior to scheduling donations.
*   **Appointment Scheduler**: Easily book, view, or cancel donation appointments at nearby hospitals.
*   **Gamified Rewards**: Accumulate reputation scores and climb the community leaderboard.
*   **Interactive Chatbot**: AI-driven chatbot helper to answer common eligibility queries.

#### 4. 🛌 Receiver Portal
*   **Request Creation**: Create standard or **Emergency** blood requests specifying units needed, target hospital, and patient info.
*   **Dynamic Matching**: Connect instantly with eligible, compatible, and nearby donors.
*   **Request Tracker**: Live progress tracking of request approval and fulfillment.

---

## ⚙️ Core Architecture & Services

The system is powered by highly specialized services to automate critical workflows:
*   `EligibilityService`: Evaluates answers from the health questionnaire against medical regulations to verify donor eligibility.
*   `DonorMatchingService`: Uses compatibility algorithms to identify eligible donors for a receiver's blood group and proximity.
*   `EmergencyService` & `ProcessEmergencyRequest` (Queued Job): Automatically processes critical, time-sensitive emergency alerts, blasting notifications to matching donors in real time.
*   `ChatbotService`: A dedicated helper engine offering step-by-step assistance.

---

## 💻 Tech Stack

*   **Backend Framework:** Laravel 11.x
*   **Language:** PHP 8.x
*   **Frontend Engine:** Blade Templates, Tailwind CSS (v4), JavaScript
*   **Build Tool:** Vite
*   **Database:** MySQL / PostgreSQL
*   **Event Handling:** Queued background jobs (`ProcessEmergencyRequest`) & Event Listeners (`HandleEmergencyRequest`)

---

## 🚀 Getting Started & Installation

### Prerequisites
Ensure you have the following installed on your machine:
*   **PHP >= 8.2**
*   **Composer**
*   **Node.js & npm**
*   **MySQL or any supported SQL database**

### Step-by-Step Setup

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/bhanu875/E-Blood.git
    cd E-Blood
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Configure Environment Variables**
    Duplicate the `.env.example` file and rename it to `.env`:
    ```bash
    cp .env.example .env
    ```
    Open `.env` and fill in your database credentials:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=eblood
    DB_USERNAME=root
    DB_PASSWORD=your_database_password
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Run Migrations & Seed the Database**
    Run the database migrations along with the seeder to populate realistic test data:
    ```bash
    php artisan migrate --seed
    ```

6.  **Build Assets**
    Run Vite's development server to compile styles and scripts:
    ```bash
    npm run dev
    ```

7.  **Start the Local Server**
    ```bash
    php artisan serve
    ```
    Your application will now be running at `http://127.0.0.1:8000`.

---

## 🔑 Seeded Demo Credentials

For quick testing, use any of the pre-seeded accounts created by the `DatabaseSeeder` (all accounts use the password: `password`):

| Role | Email | Password | Details |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@eblood.com` | `password` | Complete administrative control |
| **Receiver (Patient)** | `patient@eblood.com` | `password` | Can create blood requests |
| **Hospital** | `city-general-hospital@eblood.com` | `password` | Manage inventory and confirm appointments |
| **Hospital** | `apollo-blood-bank@eblood.com` | `password` | Alternative hospital node |
| **Donor** | `rahul-sharma@eblood.com` | `password` | Seeded donor user |
| **Donor** | `priya-patel@eblood.com` | `password` | Seeded donor user |

*(More donors like `amit-kumar@eblood.com`, `sneha-reddy@eblood.com`, etc., are also seeded and available).*

---

## 📄 License
This project is open-source software licensed under the [MIT license](LICENSE).
