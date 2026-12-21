# Assignment 6: JSP and Servlet

## Assignment question

> Write code in JSP and Servlet to enable client-server communication.  
> (Optional) Hence connect the application to a database.

## Answer implemented

This folder contains a complete **Student Registration System**. A browser client submits a student's name, email, and course. A Java Servlet receives and validates the HTTP request, saves the record in an H2 database through JDBC, and sends the current registration list to a JSP page for display.

The application demonstrates both parts of the assignment:

- **Client-server communication:** HTML/JSP form → HTTP POST → Servlet → HTTP redirect/response → JSP.
- **Database connectivity:** Servlet → DAO → JDBC `PreparedStatement` → H2 database.

### Main features

- Add a student through a responsive JSP form.
- Validate all input on the server.
- Prevent duplicate email addresses with a database `UNIQUE` constraint.
- Display stored registrations using JSP EL and JSTL.
- Use the Post/Redirect/Get pattern to avoid duplicate submissions on refresh.
- Encode dynamic output safely with `<c:out>`.
- Unit tests for validation and database operations.

## How to run

### Option 1: Maven Wrapper + Jetty (easiest; no Docker or Maven installation)

Requirement: JDK 17 or newer. Java is already installed on this machine.

```powershell
.\mvnw.cmd clean test
.\mvnw.cmd jetty:run
```

Open <http://localhost:8080/>. Stop the server with `Ctrl+C`. The wrapper downloads Maven and the required Java libraries on its first run; later runs reuse the local cache. Jetty is a Servlet/JSP container used here as the development server.

#### If Jetty shows HTTP 503

An old or failed Jetty process may still own port 8080. Stop every terminal currently running `jetty:run` with `Ctrl+C`, then run:

```powershell
.\mvnw.cmd clean
.\mvnw.cmd jetty:run
```

Wait until the terminal reports both `MavenWebAppContext ... AVAILABLE` and `ServerConnector ... 8080` before refreshing the browser. Keep that terminal open while using the application.

### Option 2: Installed Maven and Apache Tomcat

Requirements: JDK 17+, Maven 3.9+, and Apache Tomcat 10.1+.

```powershell
mvn clean test package
```

This creates `target/assignment6.war`. Copy that WAR file into Tomcat's `webapps` directory, start Tomcat, and visit:

```text
http://localhost:8080/assignment6/
```

Tomcat 10.1+ is required because this project uses `jakarta.servlet.*`. Tomcat 9 and older use the former `javax.servlet.*` namespace.

## Request flow

```text
Browser client
    │  GET /students or POST form data
    ▼
CharacterEncodingFilter
    │  forces UTF-8
    ▼
StudentServlet
    ├── validates input with RegistrationValidator
    ├── reads/writes with StudentDao
    │       └── JDBC ──► H2 students table
    └── places Student objects in request scope
             │
             ▼
      /WEB-INF/views/students.jsp
             │  JSTL + Expression Language render HTML
             ▼
        Browser response
```

## Important files

| File | Purpose |
|---|---|
| `StudentServlet.java` | Controller that handles GET and POST requests. |
| `StudentDao.java` | All JDBC/database operations. |
| `Student.java` | JavaBean/model representing a database row. |
| `RegistrationValidator.java` | Server-side input validation. |
| `CharacterEncodingFilter.java` | Sets UTF-8 before requests reach the servlet. |
| `students.jsp` | View that renders the form and results. |
| `index.jsp` | Forwards the application root to the servlet. |
| `web.xml` | Deployment settings, welcome file, and session configuration. |
| `pom.xml` | Maven dependencies and WAR build configuration. |

## Concepts used

### 1. Client-server architecture and HTTP

The browser is the **client** and Tomcat is the **server**. The client sends an HTTP request; the server processes it and returns an HTTP response. HTTP is stateless, so every request contains the information needed to process it. A short-lived session is used only to carry the success message across a redirect.

### 2. Servlet

A Servlet is a Java class managed by a servlet container such as Tomcat. `StudentServlet` extends `HttpServlet`:

- `init()` runs once when the servlet is created and initializes the database.
- `doGet()` handles page/list requests.
- `doPost()` handles submitted form data.

The mapping `@WebServlet("/students")` connects the URL to the Java class. One servlet instance may handle several requests concurrently, so request-specific values are kept in local variables rather than mutable instance fields.

### 3. JSP, EL, and JSTL

JSP is the presentation/view technology. The servlet sets request attributes and forwards to `students.jsp`. The JSP uses:

- **Expression Language (EL):** `${students}` and `${student.name}` read JavaBean data.
- **JSTL:** `<c:forEach>`, `<c:if>`, and `<c:choose>` provide view logic.
- **`<c:out>`:** safely HTML-escapes values before display.

Java code is deliberately not embedded in the JSP; this separation is easier to maintain than JSP scriptlets.

### 4. MVC and DAO patterns

- **Model:** `Student` and the database data.
- **View:** `students.jsp`.
- **Controller:** `StudentServlet`.
- **DAO:** `StudentDao` isolates SQL/JDBC code from request-handling code.

This separation gives each class one clear responsibility and makes testing easier.

### 5. Request parameters and attributes

`request.getParameter("name")` reads a value sent by the browser. `request.setAttribute("students", ...)` stores a server-side object for the JSP during the same request. A **parameter** comes from the client; an **attribute** is attached on the server.

### 6. Forward versus redirect

`RequestDispatcher.forward()` transfers control internally to the JSP using the same request, so request attributes remain available and the URL does not change. `sendRedirect()` sends a 3xx response to the browser, causing a new request and a changed URL.

After a valid POST, the servlet redirects to GET. This is the **Post/Redirect/Get (PRG)** pattern and prevents the form from being submitted again when the page is refreshed.

### 7. JDBC and H2

JDBC is Java's standard database API. The DAO opens a `Connection`, creates a `PreparedStatement`, supplies parameter values, executes SQL, and converts `ResultSet` rows into `Student` objects. Try-with-resources closes JDBC objects automatically.

H2 is an embedded relational database, so no separate database installation is needed. It runs in memory in this project; records remain while Tomcat is running and reset after the server restarts. The SQL table still uses a primary key, `NOT NULL` rules, and a unique email constraint just like a persistent database.

### 8. Validation and basic security

HTML validation improves user experience, but it can be bypassed, so the Servlet always performs server-side validation. SQL parameters use `PreparedStatement` instead of string concatenation to prevent SQL injection. JSP output uses `<c:out>` to reduce cross-site scripting risk. The session cookie is configured as HTTP-only.

### 9. Filter

A Filter runs before or after matching servlet requests. `CharacterEncodingFilter` sets UTF-8 for all requests and responses so non-ASCII names are handled consistently.

### 10. WAR and servlet container

Maven packages the project as a **WAR (Web Application Archive)**. Tomcat supplies the Servlet/JSP engine, creates servlet objects, maps URLs, manages threads and sessions, compiles JSP files, and serves the HTTP response.

## Database schema

The DAO creates this table automatically at startup:

```sql
CREATE TABLE students (
    id BIGINT GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    course VARCHAR(40) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
);
```

## Demonstration checklist

1. Start the application and open the home page.
2. Submit an empty or invalid form to show server-side validation.
3. Add a valid student and show the new row in the table.
4. Refresh the page and explain why PRG avoids a duplicate POST.
5. Try the same email again and show the database uniqueness check.
6. Point out the Servlet, JSP, DAO, model, filter, and `pom.xml` while explaining the request flow.

See [VIVA_QUESTIONS.md](VIVA_QUESTIONS.md) for likely viva questions and short answers.
