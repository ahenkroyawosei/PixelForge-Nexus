<p align="center">
  <strong>PixelForge Nexus</strong><br>
  <em>A secure online project and asset management system for game development teams</em>
</p>

---

## About PixelForge Nexus

PixelForge Nexus is a secure, role-based online system designed to streamline project management and collaboration within game development teams. Developed for Creative SkillZ LLC, it supports managing projects, assigning teams, and sharing essential assets, all with robust security features including strong password hashing and optional Multi-Factor Authentication (MFA).

---

## Core Functionality

### 1. Project Management
- **Add/Remove Projects:** Admins can create new game projects with details like name, description, and deadlines. They can also mark projects as "Completed."
- **View Projects:** All users can view active projects.

### 2. Team Assignment
- **Assign Team Members:** Project Leads can assign developers to their projects.
- **View Assigned Projects:** Developers can see the projects they are assigned to.

### 3. Asset & Resource Management
- **Upload Project Documents:** Admins and Project Leads can upload project-related documents such as design docs and meeting notes.
- **View Documents:** Assigned users can access uploaded documents.

---

## Privilege Separation

- **Admin:** Full control over projects, user accounts, and document uploads.
- **Project Lead:** Can assign developers to their projects and manage related documents.
- **Developer:** Can view assigned projects and access documents.

---

## Security Features

- **Robust Login System:** Secure password hashing using bcrypt.
- **Multi-Factor Authentication (MFA):** Optional but recommended for enhanced security. Users can enable MFA via authenticator apps (e.g., Google Authenticator) during account setup.
- **Role-Based Access Control:** Ensures users can only access data and functions permitted to their role.

---

## Proposed Pages

- **Sign In/Register:**  
  - Existing team members log in.
  - Admins can register new users (no self-registration).
- **User Dashboard:**  
  - Role-specific views showing assigned projects, team management, and document uploads.
- **Account Settings:**  
  - Password update and MFA setup.
- **Project Details:**  
  - Displays project info, deadlines, team members, and associated documents.

---

## Getting Started

To run PixelForge Nexus locally:

1. Clone this repository.
   ```bash
   git clone https://github.com/yourusername/pixelforge-nexus.git
   cd pixelforge-nexus
