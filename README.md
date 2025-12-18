# 📝 MiniBlog - Secure Content Management System

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

## 📖 Project Overview

**MiniBlog** is a fully functional blogging platform and Content Management System (CMS) built with the **Laravel** framework.

Unlike a standard boilerplate, this application implements custom **CRUD (Create, Read, Update, Delete)** logic with strict security policies. It ensures that while any user can read content, authorship rights are cryptographically secured—users can only modify or delete the articles they personally created.

This project demonstrates proficiency in:
* **MVC Architecture** (Model-View-Controller)
* **Database Relationships** (One-to-Many between Users and Articles)
* **Authentication & Authorization** (Laravel Breeze + Custom Middleware)
* **Frontend Design** (Responsive UI with Tailwind CSS)

---

## ✨ Key Features

### 🔐 Authentication & Security
* **Secure Registration & Login:** Powered by Laravel Breeze.
* **Route Protection:** Unregistered users are blocked from dashboard access.
* **Granular Authorization (Rule #17):** Custom backend logic ensures a user **cannot** edit or delete another user's article, even if they manipulate the URL.

### 📝 Article Management (CRUD)
* **Create:** Rich text entry for new articles.
* **Read:** Public listing with pagination (5 articles per page) and detailed single-article views.
* **Update:** Edit forms pre-filled with existing data (Author only).
* **Delete:** One-click removal with confirmation safety checks (Author only).

### 🎨 User Interface
* **Responsive Dashboard:** Adapts to mobile and desktop screens.
* **Interactive Menu:** Dynamic navigation bar that updates based on login status.
* **Feedback System:** "Flash messages" (Success/Error notifications) when actions are completed.

## 📸 Usage

Register: Create a new account via the top-right "Register" link.

Dashboard: Upon login, you are redirected to the main dashboard.

My Articles: Click "Articles" in the menu to view the feed.

Write: Click the "+ Create New Article" button.

Manage:

Edit: Click the yellow "Edit" button on your own articles.

Delete: Click the red "Delete" button (requires confirmation).

---

## 🛠️ Technical Stack

* **Framework:** Laravel 10.x / 11.x
* **Language:** PHP 8.2+
* **Database:** MySQL
* **Frontend:** Blade Templates, Tailwind CSS
* **Version Control:** Git & GitHub

---

## 🚀 Installation Guide

Follow these steps to set up the project locally.

### 1. Prerequisites
Ensure you have the following installed:
* [Composer](https://getcomposer.org/)
* [XAMPP](https://www.apachefriends.org/) (or any MySQL server)
* [Node.js & NPM](https://nodejs.org/)

### 2. Clone the Repository
```bash
git clone [https://github.com/maxraver1/miniblog-mvc.git
](https://github.com/maxraver1/miniblog-mvc.git)
cd miniblog
