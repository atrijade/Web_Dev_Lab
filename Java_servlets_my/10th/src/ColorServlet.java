
import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class ColorServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String selectedColor = request.getParameter("color");

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Background Color Changed</title>");
        out.println("</head>");
        out.println("<body bgcolor='" + selectedColor + "'>");
        out.println("<h1>Background Color Changed!</h1>");
        out.println("<p>You selected: <strong>" + selectedColor.toUpperCase() + "</strong></p>");
        out.println("<p>The background color of this page has been changed to " + selectedColor + ".</p>");
        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
