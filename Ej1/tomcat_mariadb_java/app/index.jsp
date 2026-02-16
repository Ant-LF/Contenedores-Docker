<%@ page import="java.sql.*" %>
    <html>

    <head>
        <title>Prueba Tomcat + MariaDB</title>
    </head>

    <body>
        <h1>Aplicación de prueba</h1>

        <%
            String url="jdbc:mariadb://mariadb:3306/testdb";
            String user="user";
            String password="password";
            
            try {
                Class.forName("org.mariadb.jdbc.Driver");
                Connection conn=DriverManager.getConnection(url, user, password);
                out.println("<h2>Conexión a MariaDB exitosa</h2>");
                conn.close();
            } catch (Exception e) {
                out.println("<h2>Error al conectar:</h2>");
                out.println("<pre>" + e.getMessage() + "</pre>");
            }
        %>

    </body>

    </html>