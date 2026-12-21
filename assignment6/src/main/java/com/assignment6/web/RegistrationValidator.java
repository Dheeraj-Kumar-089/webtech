package com.assignment6.web;

import java.util.LinkedHashMap;
import java.util.Map;
import java.util.Set;
import java.util.regex.Pattern;

/** Server-side validation kept separate so it can be unit tested. */
public final class RegistrationValidator {
    public static final Set<String> COURSES = Set.of(
            "Web Technology", "Java Programming", "Database Systems", "Computer Networks"
    );

    private static final Pattern EMAIL_PATTERN =
            Pattern.compile("^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$");

    private RegistrationValidator() {
    }

    public static Map<String, String> validate(String name, String email, String course) {
        Map<String, String> errors = new LinkedHashMap<>();

        if (name == null || name.isBlank()) {
            errors.put("name", "Name is required.");
        } else if (name.length() > 80) {
            errors.put("name", "Name must not exceed 80 characters.");
        }

        if (email == null || email.isBlank()) {
            errors.put("email", "Email is required.");
        } else if (email.length() > 120 || !EMAIL_PATTERN.matcher(email).matches()) {
            errors.put("email", "Enter a valid email address.");
        }

        if (course == null || !COURSES.contains(course)) {
            errors.put("course", "Select a valid course.");
        }

        return errors;
    }
}
