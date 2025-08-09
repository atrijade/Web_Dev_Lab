# Program 11: Time-based Greeting Servlet

## Description
This program displays a greeting message based on the current server access time. Different greetings are shown depending on the hour of the day.

## Features
- Displays different greetings based on server time:
  - Good Morning (5 AM - 12 PM)
  - Good Afternoon (12 PM - 5 PM)
  - Good Evening (5 PM - 9 PM)
  - Good Night (9 PM - 5 AM)
- Shows current server time and hour
- Personalized greeting with user's name

## Files
- `index.html` - HTML form to enter name
- `src/TimeGreetingServlet.java` - Servlet that processes the request and displays time-based greeting
- `WEB-INF/web.xml` - Servlet configuration file

## How to Run
1. Deploy the application to a servlet container (Tomcat, etc.)
2. Access `index.html`
3. Enter your name and submit
4. View the time-based greeting based on current server time

## Problem Statement
Program to display a greeting based on the access time of the server.
