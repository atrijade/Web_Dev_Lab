
import java.io.*;
import java.util.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class ParameterServlet extends HttpServlet {

    public void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        processRequest(request, response);
    }

    public void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        processRequest(request, response);
    }

    private void processRequest(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        // Get parameters
        String username = request.getParameter("username");
        String fullname = request.getParameter("fullname");
        String email = request.getParameter("email");
        String street = request.getParameter("street");
        String city = request.getParameter("city");
        String state = request.getParameter("state");
        String zipcode = request.getParameter("zipcode");
        String country = request.getParameter("country");
        String phone = request.getParameter("phone");

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>User Information Display</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>User Information Display</h1>");
        out.println("<h2>Parameters Received and Processed</h2>");

        // Check if required parameters are present
        if (username != null && fullname != null && email != null && street != null
                && city != null && state != null && zipcode != null && country != null) {

            out.println("<h3>Personal Information</h3>");
            out.println("<table border='1'>");
            out.println("<tr><th>Field</th><th>Value</th></tr>");
            out.println("<tr><td><strong>Username</strong></td><td>" + username + "</td></tr>");
            out.println("<tr><td><strong>Full Name</strong></td><td>" + fullname + "</td></tr>");
            out.println("<tr><td><strong>Email</strong></td><td>" + email + "</td></tr>");
            out.println("<tr><td><strong>Phone</strong></td><td>" + (phone != null ? phone : "Not provided") + "</td></tr>");
            out.println("</table>");

            out.println("<h3>Address Information</h3>");
            out.println("<table border='1'>");
            out.println("<tr><th>Address Component</th><th>Value</th></tr>");
            out.println("<tr><td><strong>Street Address</strong></td><td>" + street + "</td></tr>");
            out.println("<tr><td><strong>City</strong></td><td>" + city + "</td></tr>");
            out.println("<tr><td><strong>State</strong></td><td>" + state + "</td></tr>");
            out.println("<tr><td><strong>ZIP Code</strong></td><td>" + zipcode + "</td></tr>");
            out.println("<tr><td><strong>Country</strong></td><td>" + country + "</td></tr>");
            out.println("</table>");

            out.println("<h3>Complete Address</h3>");
            out.println("<div style='border: 1px solid #ccc; padding: 10px; background-color: #f9f9f9;'>");
            out.println("<p><strong>" + fullname + "</strong><br>");
            out.println(street + "<br>");
            out.println(city + ", " + state + " " + zipcode + "<br>");
            out.println(country + "</p>");
            if (phone != null && !phone.trim().isEmpty()) {
                out.println("<p><strong>Phone:</strong> " + phone + "</p>");
            }
            out.println("<p><strong>Email:</strong> " + email + "</p>");
            out.println("</div>");

            // Display request method and parameter info
            out.println("<h3>Request Information</h3>");
            out.println("<table border='1'>");
            out.println("<tr><th>Request Property</th><th>Value</th></tr>");
            out.println("<tr><td><strong>Request Method</strong></td><td>" + request.getMethod() + "</td></tr>");
            out.println("<tr><td><strong>Request URI</strong></td><td>" + request.getRequestURI() + "</td></tr>");
            out.println("<tr><td><strong>Query String</strong></td><td>" + (request.getQueryString() != null ? request.getQueryString() : "None") + "</td></tr>");
            out.println("<tr><td><strong>Remote Address</strong></td><td>" + request.getRemoteAddr() + "</td></tr>");
            out.println("</table>");

        } else {
            out.println("<h3>Error: Missing Required Parameters</h3>");
            out.println("<p>Some required parameters are missing. Please make sure to provide:</p>");
            out.println("<ul>");
            if (username == null) {
                out.println("<li>Username</li>");
            }
            if (fullname == null) {
                out.println("<li>Full Name</li>");
            }
            if (email == null) {
                out.println("<li>Email</li>");
            }
            if (street == null) {
                out.println("<li>Street Address</li>");
            }
            if (city == null) {
                out.println("<li>City</li>");
            }
            if (state == null) {
                out.println("<li>State</li>");
            }
            if (zipcode == null) {
                out.println("<li>ZIP Code</li>");
            }
            if (country == null) {
                out.println("<li>Country</li>");
            }
            out.println("</ul>");
        }

        // Display all parameters received
        out.println("<h3>All Parameters Received</h3>");
        Enumeration<String> paramNames = request.getParameterNames();

        if (paramNames.hasMoreElements()) {
            out.println("<table border='1'>");
            out.println("<tr><th>Parameter Name</th><th>Parameter Value</th></tr>");

            while (paramNames.hasMoreElements()) {
                String paramName = paramNames.nextElement();
                String paramValue = request.getParameter(paramName);
                out.println("<tr><td>" + paramName + "</td><td>" + (paramValue != null ? paramValue : "null") + "</td></tr>");
            }
            out.println("</table>");
        } else {
            out.println("<p>No parameters found.</p>");
        }

        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
