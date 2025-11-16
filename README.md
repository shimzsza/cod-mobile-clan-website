# Call of Duty Mobile Clan Website

Welcome to the Call of Duty Mobile Clan Website project! This project is designed to serve as a platform for managing and showcasing a Call of Duty Mobile clan, including features for member management, tournament scheduling, and leaderboard tracking.

## Project Structure

The project is organized as follows:

```
cod-mobile-clan-website
├── public
│   ├── index.html          # Main entry point for users
│   ├── pages
│   │   ├── members.html    # Displays clan members and registration form
│   │   ├── tournaments.html # Shows upcoming clan events and tournaments
│   │   ├── leaderboard.html # Displays player stats and leaderboard
│   │   └── about.html      # Information about the clan
│   ├── css
│   │   ├── style.css       # Main styles for the website
│   │   └── responsive.css   # Responsive styles for mobile compatibility
│   └── js
│       ├── main.js         # Main JavaScript logic
│       ├── api.js          # Handles API calls to the backend
│       └── utils.js        # Utility functions for common tasks
├── server
│   ├── config
│   │   └── db.php          # Database connection settings
│   ├── api
│   │   ├── members.php     # API for clan members management
│   │   ├── tournaments.php  # API for tournament management
│   │   └── leaderboard.php  # API for leaderboard management
│   └── index.php           # Main entry point for the backend
├── database
│   └── schema.sql          # SQL schema for database tables
└── README.md               # Project documentation
```

## Features

- **Member Management**: View and register clan members.
- **Tournament Scheduling**: View upcoming tournaments and events.
- **Leaderboard Tracking**: Display player statistics and rankings.
- **Responsive Design**: Optimized for both desktop and mobile devices.

## Setup Instructions

1. **Clone the Repository**: 
   ```
   git clone <repository-url>
   ```

2. **Set Up XAMPP**: Ensure you have XAMPP installed and running.

3. **Create Database**: 
   - Open phpMyAdmin and create a new database.
   - Run the SQL commands from `database/schema.sql` to set up the necessary tables.

4. **Configure Database Connection**: 
   - Edit `server/config/db.php` to set your database credentials.

5. **Run the Server**: 
   - Place the project folder in the `htdocs` directory of your XAMPP installation.
   - Access the website via `http://localhost/cod-mobile-clan-website/public/index.html`.

## Contributing

Feel free to contribute to this project by submitting issues or pull requests. Your feedback and contributions are welcome!

## License

This project is open-source and available under the MIT License.