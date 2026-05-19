# ANSWERS

## S1. Overtime Claims Module

- Create an `overtime_claims` table
  - staff_id
  - overtime date
  - start time
  - end time
  - total hours
  - reason
  - status

- Backend endpoints:
  - Submit overtime claim
  - View overtime claims
  - Approve/reject overtime claims

- Frontend pages:
  - Staff overtime claim form
  - Staff claim history page
  - Manager approval page

- Permissions:
  - Staff can only submit and view their own claims
  - Managers can approve or reject claims
  - Only authorized users can update claim status

---

## S2. Status Still Pending After Approval

- Check whether the approve button sends the correct request and route
- Check the controller logic to confirm the status is updated correctly
- Check the database record to see whether the value changed
- Check the list page query/view to ensure the latest status is displayed correctly

---

## S3. API Key Exposed in Public Repo

- Inform the senior or team lead immediately
- Revoke or regenerate the exposed API key
- Remove the `.env` file from the repository
- Ensure `.env` is added into `.gitignore`
- Clean Git history if necessary because old commits may still contain the key
- Check logs or usage history for suspicious activity
- Update `.env.example` with safe placeholder values only

---

## About You

- Strongest in:
  - Laravel backend development
  - PHP
  - MySQL

- Want to learn more about:
  - AI Tools
  - Leanr High-Level Module
  - In Touch With Real-Word Cases
  - Writing cleaner production-level code

- Project I am proud of:
  - Campus Community Platform (Event Management System)
  - Features included:
    - Event posting
    - Recruitment system
    - Venue booking
    - E-ticketing
    - Role-based approvals
  - Learned:
    - Database design
    - Laravel project structure
    - Managing larger systems/modules

- Minimum 10-week internship:
  - Yes

- Preferred start date:
  - 15 June 2026
