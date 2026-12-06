# Transport Management System - Requirements Specification

## 1. Functional Requirements (FR)
- **FR-01 (User Auth):** Student and Admin can login/logout securely using session authentication.
- **FR-02 (Route Management):** Admin can add, update, view, and delete transport routes.
- **FR-03 (Vehicle Allocation):** Admin can assign vehicles to routes and manage driver info.
- **FR-04 (Schedule View):** Students can view bus schedules and route details.
- **FR-05 (Pass Request):** Students can request transport passes or book available seats.

## 2. Non-Functional Requirements (NFR)
- **NFR-01 (Security):** Passwords stored using PHP `password_hash()` encryption.
- **NFR-02 (Performance):** Page load time under 2 seconds during local testing.
- **NFR-03 (Usability):** Responsive layout supported by Bootstrap and CSS assets.
