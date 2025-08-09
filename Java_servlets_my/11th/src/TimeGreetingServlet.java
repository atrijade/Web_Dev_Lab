
import java.io.*;
import java.util.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class TimeGreetingServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String name = request.getParameter("name");

        // Get current time
        Calendar calendar = Calendar.getInstance();
        int hour = calendar.get(Calendar.HOUR_OF_DAY);

        String greeting;
        String timeMessage;

        if (hour >= 5 && hour < 12) {
            greeting = "Good Morning";
            timeMessage = "Have a great day ahead!";
        } else if (hour >= 12 && hour < 17) {
            greeting = "Good Afternoon";
            timeMessage = "Hope you're having a productive day!";
        } else if (hour >= 17 && hour < 21) {
            greeting = "Good Evening";
            timeMessage = "Time to relax and unwind!";
        } else {
            greeting = "Good Night";
            timeMessage = "Sweet dreams!";
        }

        Date currentTime = new Date();

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Time-based Greeting</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>" + greeting + ", " + name + "!</h1>");
        out.println("<h2>Server Time Information</h2>");
        out.println("<p><strong>Current Server Time:</strong> " + currentTime + "</p>");
        out.println("<p><strong>Current Hour:</strong> " + hour + ":00</p>");
        out.println("<p><strong>Personal Message:</strong> " + timeMessage + "</p>");
        out.println("<hr>");
        out.println("<h3>Time-based Greeting Logic:</h3>");
        out.println("<ul>");
        out.println("<li>5 AM - 12 PM: Good Morning</li>");
        out.println("<li>12 PM - 5 PM: Good Afternoon</li>");
        out.println("<li>5 PM - 9 PM: Good Evening</li>");
        out.println("<li>9 PM - 5 AM: Good Night</li>");
        out.println("</ul>");
        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
