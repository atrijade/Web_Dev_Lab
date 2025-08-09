
import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class GreetingServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String username = request.getParameter("username");

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Greeting Message</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>Welcome, " + username + "!</h1>");
        out.println("<p>Hello " + username + ", thank you for visiting our website.</p>");
        out.println("<p>We hope you have a great day!</p>");
        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
