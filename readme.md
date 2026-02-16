# Legacy Full-Stack Web System (PHP/MySQL)

![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white)

> **⚠️ Historical Note:** This repository contains a full-stack web project that I started when I was **16 years old**. It represents my journey from a curious teenager to a developer capable of managing complex systems long before the era of AI. **Today, as a 23-year-old Systems Engineering student in my third year, I look back at this project with pride; it was the spark that defined my professional vocation.**

---

## Project Context & Evolution
Originally built to manage an online gaming community, this system was my first deep dive into the world of software engineering. I maintained and refined this codebase over several years, learning through hands-on experience how to handle real-time transactions, scale database queries, and ensure data integrity for hundreds of active users.

While the visual aesthetic reflects the community standards of the time, **the entire back-end architecture, business logic, and security layers were manually developed and iteratively improved by me.** Investigating how to build these server-side systems is exactly what led me to pursue my current degree in Systems Engineering.

---

## Technical Challenges Overcome
* **Database Architecture:** Designed a relational schema in **MySQL** to handle users, inventories, vehicles, and complex property ownership.
* **Security Layer (PDO):** Implemented **PHP Data Objects (PDO)** to prevent SQL Injection—a high-level standard I adopted early on to protect user data.
* **E-commerce & Payments:** Integrated the **PayPal API (Sandbox)** to manage virtual currency purchases and automated item delivery.
* **Automated SMF Forum Integration:** Successfully linked a **Simple Machines Forum (SMF)** instance with the custom game database. 
    * **Dynamic Synchronization:** Player avatars and in-game stats were synced in real-time.
    * **Automated Rank System:** Logic that automatically updated forum roles based on in-game administrative levels (mapping values from `admin = 0` up to `admin = 5`).
* **Custom Inventory Engine:** Developed a logic-heavy system for buying and modifying in-game assets with real-time database updates.

---

## What This Project Demonstrates
1. **Iterative Development:** The ability to maintain and update a codebase over a long period, adapting to new requirements.
2. **System Interoperability:** Experience linking third-party software (SMF) with custom-built engines through shared database logic.
3. **Legacy of Curiosity:** This project is a testament to my self-taught roots and the persistence that characterizes my current engineering studies.
4. **Logic & Persistence:** Building a transactional system requires high logical precision to avoid data loss.

---

## Modern Perspective: What I would do differently today
As a 3rd-year Systems Engineering student, I can now identify key areas of evolution from a more academic and professional standpoint:

* **Security & Password Hashing:** In this legacy version, passwords were stored directly. Today, I prioritize security by using robust hashing algorithms like **Argon2** or **BCrypt** via PHP's `password_hash()`.
* **Architecture & Patterns:** I would implement a proper **MVC (Model-View-Controller)** pattern or use a framework like Laravel to decouple business logic from the UI.
* **Dependency & Environment Management:** Today, I would use **Composer** for library management and **.env** files for secure configuration.

---

## Tech Stack
* **Back-end:** PHP (PDO)
* **Database:** MySQL / phpMyAdmin
* **Forum Engine:** Simple Machines Forum (SMF)
* **API Integration:** PayPal SDK
* **Frontend:** HTML/CSS & jQuery (Early event-driven programming)

---

## Screenshots

| System Dashboard | Store Inventory | Forum Integration |
| :---: | :---: | :---: |
| <img src="screenshots/capture-1.png" width="250"> | <img src="screenshots/capture-2.png" width="250"> | <img src="screenshots/capture-3.png" width="250"> |
| **Profile & Stats** | **Giveaways** | **Paypal API** |
| <img src="screenshots/capture-4.png" width="250"> | <img src="screenshots/capture-5.png" width="250"> | <img src="screenshots/capture-6.png" width="250"> |

---

## Disclaimer
This project is shared strictly for **educational and historical purposes**. It reflects my growth over several years starting at age 16 and does not represent my current coding standards or the level of complexity I handle today in my engineering career.