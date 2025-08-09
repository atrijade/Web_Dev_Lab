# Simple Servlet Programs

This project contains two simple servlet programs as requested:

## Programs Included:

### 1. Greeting Servlet (GreetingServlet.java)
- Accepts a username from the user
- Displays a personalized greeting message
- Form is in index.html

### 2. Color Servlet (ColorServlet.java)
- Allows user to select a background color
- Changes the background color of the result page
- Form is in index.html with radio button options

## Project Structure:
```
10th/
├── index.html              # Main HTML page with forms
├── src/
│   ├── GreetingServlet.java # Servlet for username greeting
│   └── ColorServlet.java    # Servlet for background color
└── WEB-INF/
    ├── web.xml             # Deployment descriptor
    └── classes/            # Compiled servlet classes go here
```

## How to compile and run:

1. **Compile the servlets:**
   ```
   javac -cp "path/to/servlet-api.jar" -d WEB-INF/classes src/*.java
   ```

2. **Deploy to your web server (Tomcat, etc.)**
   - Copy the entire project folder to webapps directory
   - Start the server
   - Access: http://localhost:8080/10th/

## Features:
- Pure HTML forms (no CSS as requested)
- Simple servlet implementation
- User input handling
- Dynamic HTML generation
- Background color manipulation

## Usage:
1. Open index.html in your browser (after deploying)
2. Try the username greeting form
3. Try the background color selection form
4. Both servlets will display results and provide a "Go Back" link
