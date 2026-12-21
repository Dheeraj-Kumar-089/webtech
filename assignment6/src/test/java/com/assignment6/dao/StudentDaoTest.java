package com.assignment6.dao;

import com.assignment6.model.Student;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;

import java.util.List;
import java.util.UUID;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;

class StudentDaoTest {
    private StudentDao dao;

    @BeforeEach
    void setUp() throws Exception {
        dao = new StudentDao("jdbc:h2:mem:" + UUID.randomUUID() + ";DB_CLOSE_DELAY=-1");
        dao.initialize();
    }

    @Test
    void addsAndReadsAStudent() throws Exception {
        dao.add("Asha Sharma", "asha@example.com", "Web Technology");

        List<Student> students = dao.findAll();

        assertEquals(1, students.size());
        assertEquals("Asha Sharma", students.get(0).getName());
        assertEquals("asha@example.com", students.get(0).getEmail());
    }

    @Test
    void rejectsDuplicateEmail() throws Exception {
        dao.add("Asha Sharma", "same@example.com", "Web Technology");

        assertThrows(Exception.class,
                () -> dao.add("Ravi Kumar", "same@example.com", "Java Programming"));
    }
}
