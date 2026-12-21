<%@ page contentType="text/html;charset=UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Assignment 6</title>
    <link rel="stylesheet" href="${pageContext.request.contextPath}/css/style.css">
</head>
<body>
<header class="hero">
    <div class="hero__content">
        <h1>Student Registration System</h1>
        <p>Assignment 6 - JSP and Servlet</p>
    </div>
</header>

<main class="layout">
    <section class="card" aria-labelledby="form-title">
        <h2 id="form-title">Register a student</h2>
        <p class="muted">All fields are required.</p>

        <c:if test="${not empty successMessage}">
            <div class="alert alert--success" role="status"><c:out value="${successMessage}" /></div>
        </c:if>

        <form action="${pageContext.request.contextPath}/students" method="post" novalidate>
            <div class="field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" maxlength="80"
                       value="<c:out value='${enteredName}' />" autocomplete="name" required>
                <c:if test="${not empty errors.name}">
                    <small class="error"><c:out value="${errors.name}" /></small>
                </c:if>
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" maxlength="120"
                       value="<c:out value='${enteredEmail}' />" autocomplete="email" required>
                <c:if test="${not empty errors.email}">
                    <small class="error"><c:out value="${errors.email}" /></small>
                </c:if>
                <c:if test="${not empty emailError}">
                    <small class="error"><c:out value="${emailError}" /></small>
                </c:if>
            </div>

            <div class="field">
                <label for="course">Course</label>
                <select id="course" name="course" required>
                    <option value="">Choose a course</option>
                    <option value="Web Technology" ${enteredCourse == 'Web Technology' ? 'selected' : ''}>Web Technology</option>
                    <option value="Java Programming" ${enteredCourse == 'Java Programming' ? 'selected' : ''}>Java Programming</option>
                    <option value="Database Systems" ${enteredCourse == 'Database Systems' ? 'selected' : ''}>Database Systems</option>
                    <option value="Computer Networks" ${enteredCourse == 'Computer Networks' ? 'selected' : ''}>Computer Networks</option>
                </select>
                <c:if test="${not empty errors.course}">
                    <small class="error"><c:out value="${errors.course}" /></small>
                </c:if>
            </div>

            <button type="submit">Save registration</button>
        </form>
    </section>

    <section class="card card--wide" aria-labelledby="list-title">
        <div class="section-heading">
            <div>
                <h2 id="list-title">Registered students</h2>
                <p class="muted">Data returned by the servlet from the H2 database.</p>
            </div>
            <span class="count">Total: ${students.size()}</span>
        </div>

        <c:choose>
            <c:when test="${empty students}">
                <div class="empty-state">No registrations yet. Submit the form to add the first one.</div>
            </c:when>
            <c:otherwise>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Registered</th>
                        </tr>
                        </thead>
                        <tbody>
                        <c:forEach var="student" items="${students}">
                            <tr>
                                <td>#<c:out value="${student.id}" /></td>
                                <td>
                                    <strong><c:out value="${student.name}" /></strong>
                                    <span><c:out value="${student.email}" /></span>
                                </td>
                                <td><c:out value="${student.course}" /></td>
                                <td><c:out value="${student.formattedRegisteredAt}" /></td>
                            </tr>
                        </c:forEach>
                        </tbody>
                    </table>
                </div>
            </c:otherwise>
        </c:choose>
    </section>
</main>
</body>
</html>
