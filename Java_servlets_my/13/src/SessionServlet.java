
import java.io.*;
import java.util.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class SessionServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String action = request.getParameter("action");

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Session Management Result</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>Session Management Result</h1>");

        if ("Create Session".equals(action)) {
            HttpSession session = request.getSession(true); // Create new session

            String userName = request.getParameter("userName");
            String userEmail = request.getParameter("userEmail");

            session.setAttribute("userName", userName);
            session.setAttribute("userEmail", userEmail);
            session.setAttribute("loginTime", new Date().toString());

            out.println("<h2>Session Created Successfully!</h2>");
            out.println("<p><strong>Session ID:</strong> " + session.getId() + "</p>");
            out.println("<p><strong>User Name:</strong> " + userName + "</p>");
            out.println("<p><strong>User Email:</strong> " + userEmail + "</p>");
            out.println("<p><strong>Session Creation Time:</strong> " + new Date(session.getCreationTime()) + "</p>");
            out.println("<p><strong>Last Accessed Time:</strong> " + new Date(session.getLastAccessedTime()) + "</p>");
            out.println("<p><strong>Max Inactive Interval:</strong> " + session.getMaxInactiveInterval() + " seconds</p>");

        } else if ("Invalidate Session".equals(action)) {
            HttpSession session = request.getSession(false);

            if (session != null) {
                out.println("<h2>Session Information Before Invalidation:</h2>");
                out.println("<p><strong>Session ID:</strong> " + session.getId() + "</p>");

                session.invalidate();
                out.println("<h2>Session Invalidated Successfully!</h2>");
                out.println("<p>All session data has been removed.</p>");
            } else {
                out.println("<h2>No Active Session Found!</h2>");
                out.println("<p>Please create a session first.</p>");
            }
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

        HttpSession session = request.getSession(false);

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Session Information</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>Complete Session Information</h1>");

        if (session != null) {
            out.println("<h2>Session Details:</h2>");
            out.println("<table border='1'>");
            out.println("<tr><th>Property</th><th>Value</th></tr>");

            out.println("<tr><td>Session ID</td><td>" + session.getId() + "</td></tr>");
            out.println("<tr><td>Creation Time</td><td>" + new Date(session.getCreationTime()) + "</td></tr>");
            out.println("<tr><td>Last Accessed Time</td><td>" + new Date(session.getLastAccessedTime()) + "</td></tr>");
            out.println("<tr><td>Max Inactive Interval</td><td>" + session.getMaxInactiveInterval() + " seconds</td></tr>");
            out.println("<tr><td>Is New Session</td><td>" + session.isNew() + "</td></tr>");

            out.println("</table>");

            out.println("<h2>Session Attributes:</h2>");
            Enumeration<String> attributeNames = session.getAttributeNames();

            if (attributeNames.hasMoreElements()) {
                out.println("<table border='1'>");
                out.println("<tr><th>Attribute Name</th><th>Attribute Value</th></tr>");

                while (attributeNames.hasMoreElements()) {
                    String attributeName = attributeNames.nextElement();
                    Object attributeValue = session.getAttribute(attributeName);
                    out.println("<tr><td>" + attributeName + "</td><td>" + attributeValue + "</td></tr>");
                }
                out.println("</table>");
            } else {
                out.println("<p>No session attributes found.</p>");
            }

        } else {
            out.println("<h2>No Active Session Found!</h2>");
            out.println("<p>Please create a session first using the form.</p>");
        }

        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
