# TaskMaster 🛠️

TaskMaster is a robust, dynamic task management system built on the PHP Laravel framework, utilizing full CRUD functionality and an elegant MVC (Model-View-Controller) architecture. It is designed to streamline workflows, organize daily tasks, and maintain efficient project timelines.

---

## 🚀 Live Demo

Experience the live application here:
🔗 **[Live Demo Link]([https://your-live-demo-link.com](https://www.linkedin.com/posts/palwasha-khan2201_laravel-php-webdevelopment-activity-7377980452088987648-D60X?utm_source=share&utm_medium=member_desktop&rcm=ACoAAFtL3bEBRqxEZ0-J9_SUAz5v9ZjDeFX4Lvw))** 

---

## ✨ Features

* **Complete CRUD Functionality:** Seamlessly create, read, update, and delete tasks.
* **MVC Architecture:** Clean separation of concerns with dedicated Models, Views, and Controllers for optimal codebase maintenance.
* **Status Tracking:** Categorize tasks based on priority and completion states.
* **Responsive UI:** A clean, modern interface designed for both desktop and mobile layouts.
* **Secure Database Integration:** Utilizing Eloquent ORM for safe and efficient data handling and relationship mapping.

---

## 🛠️ Tech Stack

* **Backend:** PHP 8.x, Laravel Framework (MVC)
* **Database:** MySQL
* **Frontend:** Blade Templating Engine,  Bootstrap  
* **Tools:** Composer, Artisan CLI

---

## 🔧 Installation & Local Setup

Follow these steps to get the project running locally:

### 1. Clone the Repository
```bash
git clone [https://github.com/your-username/taskmaster.git](https://github.com/your-username/taskmaster.git)
cd taskmaster
2. Install DependenciesBashcomposer install
npm install && npm run dev
3. Environment ConfigurationDuplicate the example environment file and configure your database settings:Bashcp .env.example .env
Open .env and update your database credentials:Code snippetDB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskmaster_db
DB_USERNAME=root
DB_PASSWORD=
4. Generate Application KeyBashphp artisan key:generate
5. Run Database MigrationsBashphp artisan migrate
6. Start the Local ServerBashphp artisan serve
Visit http://127.0.0.1:8000 in your browser to explore the app!🗄️ Database StructureThe core architecture relies on a well-structured tasks schema:ColumnTypeDescriptionidBigint (Primary Key)Unique identifier for each tasktitleStringThe main heading or name of the taskdescriptionText (Nullable)Detailed notes regarding the taskstatusString / BooleanTracks whether the task is Pending or CompletedtimestampsTimestampcreated_at and updated_at records📄 LicenseThis project is open-sourced software licensed under the MIT license.
