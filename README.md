# CampusPulse — Student Complaint Service Portal

A CSE327 campus complaint management system built with PHP/MySQL (XAMPP) and a Python/Flask AI microservice.

## Project Structure
- `index.html` — Frontend portal
- `api/` — PHP backend (`auth.php`, `complaints.php`, `interactions.php`, `config.php`)
- `ai_service/` — Flask service (`app.py`, `requirements.txt`)
- `database.sql` & `campuspulse_seed_data.sql` — MySQL schema and seed data
- `uploads/` — Directory for uploaded complaint attachments

## Setup Instructions
1. **XAMPP (Apache & MySQL)**
   - Place this repository inside your XAMPP `htdocs/` folder.
   - Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. **Database**
   - Open `http://localhost/phpmyadmin`.
   - Import `database.sql` first, then `campuspulse_seed_data.sql`.
   - Verify database settings in `api/config.php`.
3. **Flask AI Service**
   ```bash
   cd ai_service
   python3 -m venv venv
   source venv/bin/activate        # Windows: venv\Scripts\activate
   pip install -r requirements.txt
   python app.py
   ```
   Runs at `http://localhost:5000`.
