package com.assignment6.model;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;

/** A JavaBean used to transfer one database row to the JSP view. */
public class Student {
    private final long id;
    private final String name;
    private final String email;
    private final String course;
    private final LocalDateTime registeredAt;

    public Student(long id, String name, String email, String course, LocalDateTime registeredAt) {
        this.id = id;
        this.name = name;
        this.email = email;
        this.course = course;
        this.registeredAt = registeredAt;
    }

    public long getId() {
        return id;
    }

    public String getName() {
        return name;
    }

    public String getEmail() {
        return email;
    }

    public String getCourse() {
        return course;
    }

    public LocalDateTime getRegisteredAt() {
        return registeredAt;
    }

    public String getFormattedRegisteredAt() {
        return registeredAt.format(DateTimeFormatter.ofPattern("dd MMM yyyy, hh:mm a"));
    }
}
