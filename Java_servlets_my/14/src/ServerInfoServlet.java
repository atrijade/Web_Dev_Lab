
import java.io.*;
import java.util.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class ServerInfoServlet extends HttpServlet {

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

        out.println("<!DOCTYPE html>");
        out.println("<html>");
        out.println("<head>");
        out.println("<title>Server Information</title>");
        out.println("</head>");
        out.println("<body>");
        out.println("<h1>Complete Server Information</h1>");

        // Basic Request Information
        out.println("<h2>Basic Request Information</h2>");
        out.println("<table border='1'>");
        out.println("<tr><th>Property</th><th>Value</th></tr>");

        out.println("<tr><td><strong>Request Method</strong></td><td>" + request.getMethod() + "</td></tr>");
        out.println("<tr><td><strong>Request URI</strong></td><td>" + request.getRequestURI() + "</td></tr>");
        out.println("<tr><td><strong>Request URL</strong></td><td>" + request.getRequestURL() + "</td></tr>");
        out.println("<tr><td><strong>Protocol</strong></td><td>" + request.getProtocol() + "</td></tr>");
        out.println("<tr><td><strong>Remote Address</strong></td><td>" + request.getRemoteAddr() + "</td></tr>");
        out.println("<tr><td><strong>Remote Host</strong></td><td>" + request.getRemoteHost() + "</td></tr>");
        out.println("<tr><td><strong>Remote Port</strong></td><td>" + request.getRemotePort() + "</td></tr>");
        out.println("<tr><td><strong>Local Address</strong></td><td>" + request.getLocalAddr() + "</td></tr>");
        out.println("<tr><td><strong>Local Name</strong></td><td>" + request.getLocalName() + "</td></tr>");
        out.println("<tr><td><strong>Local Port</strong></td><td>" + request.getLocalPort() + "</td></tr>");
        out.println("<tr><td><strong>Server Name</strong></td><td>" + request.getServerName() + "</td></tr>");
        out.println("<tr><td><strong>Server Port</strong></td><td>" + request.getServerPort() + "</td></tr>");
        out.println("<tr><td><strong>Scheme</strong></td><td>" + request.getScheme() + "</td></tr>");
        out.println("<tr><td><strong>Context Path</strong></td><td>" + request.getContextPath() + "</td></tr>");
        out.println("<tr><td><strong>Servlet Path</strong></td><td>" + request.getServletPath() + "</td></tr>");
        out.println("<tr><td><strong>Query String</strong></td><td>" + request.getQueryString() + "</td></tr>");

        out.println("</table>");

        // Request Headers
        out.println("<h2>Request Headers</h2>");
        Enumeration<String> headerNames = request.getHeaderNames();

        if (headerNames.hasMoreElements()) {
            out.println("<table border='1'>");
            out.println("<tr><th>Header Name</th><th>Header Value</th></tr>");

            while (headerNames.hasMoreElements()) {
                String headerName = headerNames.nextElement();
                String headerValue = request.getHeader(headerName);
                out.println("<tr><td>" + headerName + "</td><td>" + headerValue + "</td></tr>");
            }
            out.println("</table>");
        } else {
            out.println("<p>No headers found.</p>");
        }

        // Request Parameters
        out.println("<h2>Request Parameters</h2>");
        Enumeration<String> paramNames = request.getParameterNames();

        if (paramNames.hasMoreElements()) {
            out.println("<table border='1'>");
            out.println("<tr><th>Parameter Name</th><th>Parameter Value</th></tr>");

            while (paramNames.hasMoreElements()) {
                String paramName = paramNames.nextElement();
                String paramValue = request.getParameter(paramName);
                out.println("<tr><td>" + paramName + "</td><td>" + paramValue + "</td></tr>");
            }
            out.println("</table>");
        } else {
            out.println("<p>No parameters found.</p>");
        }

        // Session Information
        out.println("<h2>Session Information</h2>");
        HttpSession session = request.getSession(false);

        if (session != null) {
            out.println("<table border='1'>");
            out.println("<tr><th>Session Property</th><th>Value</th></tr>");
            out.println("<tr><td>Session ID</td><td>" + session.getId() + "</td></tr>");
            out.println("<tr><td>Creation Time</td><td>" + new Date(session.getCreationTime()) + "</td></tr>");
            out.println("<tr><td>Last Accessed</td><td>" + new Date(session.getLastAccessedTime()) + "</td></tr>");
            out.println("<tr><td>Is New</td><td>" + session.isNew() + "</td></tr>");
            out.println("</table>");
        } else {
            out.println("<p>No active session.</p>");
        }

        // Additional Server Information
        out.println("<h2>Servlet Context Information</h2>");
        ServletContext context = getServletContext();
        out.println("<table border='1'>");
        out.println("<tr><th>Context Property</th><th>Value</th></tr>");
        out.println("<tr><td>Server Info</td><td>" + context.getServerInfo() + "</td></tr>");
        out.println("<tr><td>Servlet Context Name</td><td>" + context.getServletContextName() + "</td></tr>");
        out.println("<tr><td>Context Path</td><td>" + context.getContextPath() + "</td></tr>");
        out.println("<tr><td>Major Version</td><td>" + context.getMajorVersion() + "</td></tr>");
        out.println("<tr><td>Minor Version</td><td>" + context.getMinorVersion() + "</td></tr>");
        out.println("</table>");

        out.println("<br>");
        out.println("<a href='index.html'>Go Back</a>");
        out.println("</body>");
        out.println("</html>");

        out.close();
    }
}
