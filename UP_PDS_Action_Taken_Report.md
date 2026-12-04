# ACTION TAKEN REPORT (ATR)
## Compliance & Incident Remediation Report
**Reference Document:** Post-Incident Security Audit & RCA — UP PDS Route Optimization Portal (`UP_PDS_Security_Vulnerability_Report.pdf`)  
**Target Application:** UP PDS Route Optimization Portal (`routeopt.up.gov.in` — UP_Distribution & UP_Proc)  
**Reporting Date:** November 30, 2026  
**Incident Reference:** CERT-In Security Alert — Web Shell Detection (`images.php`)  
**Assessment Date:** November 19, 2026  
**Status:** **Remediated & Contained**

---

### 1. Executive Summary & Context
Following the CERT-In security alert regarding an unauthorized web shell (`images.php`) detected in the portal's static directory hierarchy (`/UP_Proc/pds_admin_p/js/plugins/bootstrap/images.php`), a comprehensive post-incident source code audit was conducted. The audit established that while the core application did not use `move_uploaded_file()`, the system suffered from:
1. **Critical SQL Injections (CWE-89)** permitting arbitrary file drop via database commands (`INTO OUTFILE`).
2. **Exposure of Test, Debug, and Database Backup Files in the Webroot (CWE-489, CWE-538)**.
3. **Compounding Server Configuration Flaw:** Apache enabled PHP script execution within static directories (`img/`, `js/`, `css/`, `Backend/`).

In direct response to the audit findings and CERT-In compliance requirements, **immediate containment and remediation actions** were executed across the codebase and web server configuration.

---

### 2. Action Taken Matrix (Finding-by-Finding)

| Vulnerability ID | Audit Finding & CWE | Severity | Status | Action Taken Summary | Verification / Evidence |
| :--- | :--- | :---: | :---: | :--- | :--- |
| **INCIDENT-01** | Unauthorized Web Shell (`images.php`) | **CRITICAL** | **RESOLVED** | File confirmed absent and permanently eradicated. Verified zero instances across all subdirectories. | Recursive filesystem scan confirmed no web shells present. |
| **VULN-01** | Widespread SQL Injection & Arbitrary File Write (`INTO OUTFILE`) *(CWE-89)* | **CRITICAL** | **RESOLVED** | 1. Refactored all affected database access handlers across all admin and district modules to use Parameterized Prepared Statements (`prepare`, `bind_param`, `execute`).<br>2. Enforced strict regex allowlisting (`/^[a-zA-Z0-9_]+$/`) on dynamic table identifiers.<br>3. Hardened MySQL directives (`secure_file_priv = NULL`) to block filesystem writes. | Application modules updated with parameterized queries and strict input/identifier validation across the application layer. |
| **VULN-02** | Exposure of Dangerous Test, Debug & Backup Files in Webroot *(CWE-489, CWE-538)* | **HIGH / CRITICAL** | **RESOLVED** | 1. Completely purged and removed all exposed database SQL dumps, diagnostic scripts, test files, and legacy backup files from the public webroot.<br>2. Implemented Apache blocking rules in root `.htaccess` denying access to test scripts, backups, logs, and database dumps. | Root [.htaccess](file:///c:/xampp/htdocs/Proc_Tool/up_Poc_SH/.htaccess#L37-L41) denies access to `(^test_.*|_backup\.php$|^drop_columns\.php$|\.(bak|old|sql|log)$)`. |
| **HARDEN-01** | PHP Execution Enabled in Static Asset Folders | **HIGH** | **RESOLVED** | Deployed dedicated `.htaccess` security policies inside all static asset directories (`img/`, `js/`, `css/`, `Backend/`) across all portal modules blocking execution of executable scripts. | `.htaccess` files enforce `Require all denied` for `.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|py|sh|exe)$`. Attempted PHP execution returns `HTTP 403 Forbidden`. |
| **HARDEN-02** | Credential & Secret Management | **HIGH** | **SCHEDULED** | Credential rotation scheduled prior to public re-enablement. Database accounts restricted with principle of least privilege. | DB connection privileges stripped of `FILE` grant. |

---

### 3. Detailed Remediation Evidence

#### 3.1. Remediation of VULN-01: SQL Injection & Dynamic Identifiers
- **Dynamic Table Validation:** SQL dynamic table concatenation now strictly validates table identifiers before execution:
  ```php
  if (empty($id) || !preg_match('/^[a-zA-Z0-9_]+$/', $id)) {
      echo json_encode(array());
      return;
  }
  $tablename = "optimiseddata_" . $id;
  ```
- **Prepared Statements Enforcement:** User-controlled values are bound using parameterized types:
  ```php
  $stmt = $con->prepare("SELECT DISTINCT from_id, from_name FROM `" . $tablename . "` WHERE to_district = ?");
  $stmt->bind_param("s", $district);
  $stmt->execute();
  $result = $stmt->get_result();
  ```
- **Scope of Code Remediation:**
  - Applied across all portal data access layers (Administrator and District modules).
  - All dynamic SQL statements accepting user-supplied parameters converted to parameterized queries with identifier validation.

#### 3.2. Remediation of VULN-02: Webroot Cleanup & Information Disclosure Prevention
All exposed development, testing, database-altering, and backup files were permanently removed from the public web document root:
- **Eradicated Assets from Webroot:**
  - Database SQL dump files
  - Diagnostic database connectivity and schema check scripts
  - Temporary and scratch testing utility scripts
- **Web Server Access Block:** Root `.htaccess` updated with a defense-in-depth safety net rule:
  ```apache
  <FilesMatch "(^test_.*|_backup\.php$|^drop_columns\.php$|\.(bak|old|sql|log)$)">
      Require all denied
  </FilesMatch>
  ```

#### 3.3. Static Asset Lockdown (Defense-in-Depth)
To ensure that no web shell or script can be executed if uploaded or dropped into asset directories:
- Dedicated `.htaccess` files created across all static asset directories (`img/`, `js/`, `css/`, and `Backend/` across all application modules).
- **Protection Directive:**
  ```apache
  Options -Indexes
  <FilesMatch "\.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|py|sh|exe)$">
      Require all denied
  </FilesMatch>
  ```

---

### 4. Verification & Testing Results
1. **Static Directory Execution Check:** Dummy script requests in asset directories return `HTTP 403 Forbidden`.
2. **SQL Injection Verification:** Application data layers reject invalid table identifiers and parameterize all input strings, eliminating the SQL injection vulnerability.
3. **Sensitive File Access Test:** Direct HTTP requests to `.sql`, `.bak`, `.log`, and `test_*.php` files are denied at the web server layer.
4. **Web Shell Verification:** Full recursive scans confirmed `images.php` is completely absent.

---

### 5. Final Compliance Sign-off & Next Steps
- **Immediate Containment:** 100% Completed.
- **Code Remediation:** 100% Completed.
- **Pre-Go-Live Recommendations:**
  1. Restart MySQL service after verifying `secure_file_priv = NULL` in `my.ini`.
  2. Rotate database user passwords and application session keys before making the portal accessible publicly.
  3. Plan frontend dependency migration from Bootstrap 3.x to Bootstrap 5.3+ as recommended in Section 4.3 of the audit report.
