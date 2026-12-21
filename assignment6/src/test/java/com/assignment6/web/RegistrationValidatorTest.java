package com.assignment6.web;

import org.junit.jupiter.api.Test;

import java.util.Map;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertTrue;

class RegistrationValidatorTest {
    @Test
    void acceptsAValidRegistration() {
        assertTrue(RegistrationValidator
                .validate("Asha Sharma", "asha@example.com", "Web Technology")
                .isEmpty());
    }

    @Test
    void reportsInvalidFields() {
        Map<String, String> errors = RegistrationValidator.validate("", "not-an-email", "Unknown");

        assertEquals(3, errors.size());
        assertTrue(errors.containsKey("name"));
        assertTrue(errors.containsKey("email"));
        assertTrue(errors.containsKey("course"));
    }
}
