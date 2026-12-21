package com.assignment6.web;

import com.assignment6.dao.StudentDao;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;

import java.io.IOException;
import java.sql.SQLException;
import java.util.Map;

@WebServlet(name = "StudentServlet", urlPatterns = "/students", loadOnStartup = 1)
public class StudentServlet extends HttpServlet {
    private StudentDao studentDao;

    @Override
    public void init() throws ServletException {
        studentDao = new StudentDao();
        try {
            studentDao.initialize();
        } catch (SQLException exception) {
            throw new ServletException("Could not initialize the student database.", exception);
        }
    }

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        showPage(request, response);
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        String name = clean(request.getParameter("name"));
        String email = clean(request.getParameter("email")).toLowerCase();
        String course = clean(request.getParameter("course"));

        Map<String, String> errors = RegistrationValidator.validate(name, email, course);
        if (!errors.isEmpty()) {
            request.setAttribute("errors", errors);
            request.setAttribute("enteredName", name);
            request.setAttribute("enteredEmail", email);
            request.setAttribute("enteredCourse", course);
            showPage(request, response);
            return;
        }

        try {
            studentDao.add(name, email, course);
        } catch (SQLException exception) {
            if ("23505".equals(exception.getSQLState())) {
                request.setAttribute("emailError", "This email address is already registered.");
                request.setAttribute("enteredName", name);
                request.setAttribute("enteredEmail", email);
                request.setAttribute("enteredCourse", course);
                showPage(request, response);
                return;
            }
            throw new ServletException("Could not save the registration.", exception);
        }

        // Post/Redirect/Get prevents duplicate form submission on browser refresh.
        request.getSession().setAttribute("successMessage", "Registration saved successfully.");
        response.sendRedirect(request.getContextPath() + "/students");
    }

    private void showPage(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        try {
            request.setAttribute("students", studentDao.findAll());
        } catch (SQLException exception) {
            throw new ServletException("Could not load registrations.", exception);
        }

        Object successMessage = request.getSession().getAttribute("successMessage");
        if (successMessage != null) {
            request.setAttribute("successMessage", successMessage);
            request.getSession().removeAttribute("successMessage");
        }
        request.getRequestDispatcher("/WEB-INF/views/students.jsp").forward(request, response);
    }

    private static String clean(String value) {
        return value == null ? "" : value.strip();
    }
}
