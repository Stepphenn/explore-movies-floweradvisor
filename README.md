# 🎬 Explore Movies — FlowerAdvisor

A movie browsing web application built with Laravel and integrated with the OMDb API for testing applications at PT. Aldmic Indonesia. Users can search for movies, view details, and manage their favorites list.

---

## 🚀 Features

* 🔐 Login Authentication
* 🔍 Search Movies
* 📅 Filter by Year
* 🎞️ Filter by Movie Type
* ⭐ Add / Remove Favourites
* 📄 Movie Detail Page
* 🌐 Multi-language (EN / ID)

---

## 🧰 Libraries & Technologies

**Backend**

* Laravel Framework
* Guzzle HTTP Client
* Laravel Authentication

**Frontend**

* Bootstrap 5
* jQuery AJAX

**API**

* OMDb API (Movie Data)

---

## 🏗️ Architecture

This project uses **MVC (Model — View — Controller)**:

* **Model** → FavouriteModel
* **View** → Blade Templates
* **Controller** →

  * MovieController
  * FavouriteController
  * LoginController
  * . . . etc

Flow:
User → Controller → OMDb API → View → User

---

## 📸 Screenshots

### 🔐 Login

![Login](screenshots/login.png)

### 🎬 Movies

![Movies](screenshots/movies.png)

### ⭐ Favourites

![Favourites](screenshots/favourites.png)

### 📄 Detail Movie

![Detail](screenshots/detail.png)

---
