\# 📚 Library Management System (PHP \& MySQL)



A web-based \*\*Library Management System\*\* built using \*\*PHP\*\* and \*\*MySQL\*\*, designed to manage books, authors, borrowers, loans, and sales efficiently.  

This project was developed as a \*\*team project\*\*.



🔗 \*\*Live Demo:\*\*  

https://maalik.infinityfree.me/login.php



---



\## 👥 Team Members

\- \*\*Sami Thaalba\*\*

\- \*\*Malik\*\*

\- \*\*Anas\*\*



---



\## 🚀 Features

\- User authentication (login \& signup)

\- Manage books (add, edit, delete)

\- Manage authors and publishers

\- Manage borrowers

\- Book loans tracking

\- Sales management

\- Reports generation

\- Clean UI with reusable header \& footer

\- MySQL database integration



---



\## 🛠 Technologies Used

\- PHP

\- MySQL

\- HTML5

\- CSS3

\- XAMPP (for local development)

\- InfinityFree (for deployment)



---



\## 📂 Project Structure

/download

│── index.php

│── login.php

│── signup.php

│── logout.php

│── books.php

│── authors.php

│── borrowers.php

│── loans.php

│── sales.php

│── publishers.php

│── Reports.php

│── reports1.php

│── edit\_.php

│── delete\_.php

│── header.php

│── footer.php

│── utils.php

│── style.css

│── db.example.php

│── database/library.sql

│── .gitignore

│── README.md







---



\## ⚙️ How to Run Locally (XAMPP)



\### 1️⃣ Clone the repository

```bash

git clone https://github.com/YOUR\_USERNAME/php-library-management-system.git



2️⃣ Move project to XAMPP

C:\\xampp\\htdocs\\



3️⃣ Create the database



Open phpMyAdmin

Create a new database (example: library\_db)

Import the file:

database/library.sql







4️⃣ Configure database connection



Copy:



db.example.php





Rename it to:



db.php





Update database credentials if needed:



$host = "localhost";

$user = "root";

$password = "";

$database = "library\_db";





5️⃣ Run the project



Start Apache and MySQL from XAMPP, then open:



http://localhost/download/





Security Note



The db.php file is excluded from version control using .gitignore



No database credentials are exposed on GitHub



📜 License



This project is for educational use.





---



