
import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class CookieServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String action = request.getParameter("action");

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Cookie Management Result</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>Cookie Management Result</h1>");

        if ("Create Cookie".equals(action)) {
            String cookieName = request.getParameter("cookieName");
            String cookieValue = request.getParameter("cookieValue");

            Cookie cookie = new Cookie(cookieName, cookieValue);
            cookie.setMaxAge(3600); // Cookie expires in 1 hour
            response.addCookie(cookie);

            out.println("<h2>Cookie Created Successfully!</h2>");
            out.println("<p><strong>Cookie Name:</strong> " + cookieName + "</p>");
            out.println("<p><strong>Cookie Value:</strong> " + cookieValue + "</p>");
            out.println("<p><strong>Max Age:</strong> 3600 seconds (1 hour)</p>");

        } else if ("Delete Cookie".equals(action)) {
            String deleteCookieName = request.getParameter("deleteCookieName");

            Cookie cookie = new Cookie(deleteCookieName, "");
            cookie.setMaxAge(0); // Delete the cookie
            response.addCookie(cookie);

            out.println("<h2>Cookie Deleted Successfully!</h2>");
            out.println("<p><strong>Deleted Cookie Name:</strong> " + deleteCookieName + "</p>");
        }

        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }

    public void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        Cookie[] cookies = request.getCookies();

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>All Cookies</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>All Cookies Information</h1>");

        if (cookies != null && cookies.length > 0) {
            out.println("<h2>Found " + cookies.length + " cookie(s):</h2>");
            out.println("<table border='1'>");
            out.println("<tr><th>Cookie Name</th><th>Cookie Value</th><th>Max Age</th></tr>");

            for (Cookie cookie : cookies) {
                out.println("<tr>");
                out.println("<td>" + cookie.getName() + "</td>");
                out.println("<td>" + cookie.getValue() + "</td>");
                out.println("<td>" + cookie.getMaxAge() + "</td>");
                out.println("</tr>");
            }
            out.println("</table>");
        } else {
            out.println("<h2>No cookies found!</h2>");
            out.println("<p>Create some cookies first using the form.</p>");
        }

        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
