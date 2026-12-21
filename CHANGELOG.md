# Changelog

All notable changes to the Viewfinder Maturity Assessment Tool will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.2.0] - 2026-12-21

### Assessment Content & UI Update ✨

#### Added
- **Quantum-Safe Key Management (PQC) capability** in the Security profile (`controls-Security.json`)
  - Secure Recovery Level 7 upgraded from "Advanced Key Management" to "Quantum-Safe Key Management"
  - Summary and recommendations cover harvest-now-decrypt-later risk, cryptographic inventory (CBOM), NIST FIPS 203/204/205 (ML-KEM, ML-DSA, SLH-DSA), hybrid TLS key exchange (e.g. X25519MLKEM768), PKI migration, and crypto-agility, aligned to NIST IR 8547 and CNSA 2.0 timelines
- **Open source version lifecycle guidance**
  - Dependency Management (Secure Application L1): version management strategy (pinned vs freely upgrading), EOL/EOS tracking requirements, automated EOL detection and update tooling
  - Container Scanning (Secure Application L6): image freshness and rebuild policy, freshness enforcement, automated base image rebuilds, EOL base image retirement
- **Segmented control assessment UI** (`index.php`)
  - One-tap maturity status buttons (No Capability / In Planning / In Progress / Complete) replace the 0-3 range sliders
  - Radio-based groups with keyboard accessibility, focus outlines, and the existing colour palette
  - Shared `renderSegmentedControl()` helper covers both main domains and Digital Sovereignty sub-domains
  - Identical form field names and 0-3 values — scoring, results, radar charts, and export/import unchanged

#### Changed
- **Capability tooltips** (`index.php`) now render as a bold capability title plus bulleted sentences, built with DOM-safe rendering (no innerHTML with data); summary data format unchanged so results and report displays are unaffected
- **Thematic view** (`results.php`) capability reference updated to "Quantum-Safe Key Management"
- Version metadata unified to 3.2.0 (README badge, Dockerfile label, `Config::APP_VERSION`)

#### Fixed
- Removed stray trailing `c` character in the Secure Recovery Level 7 recommendation HTML (`controls-Security.json`)

## [3.1.1] - 2026-10-20

### Security - MAJOR UPDATE ✨

#### Added
- **SecurityUtils JavaScript library** (`js/security-utils.js`) with 10 security utility functions
  - Safe HTML entity decoding using DOMParser
  - Whitelist-based icon and color validation
  - CSS class and domain ID sanitization
  - Percentage and number range validation
  - Safe DOM element creation methods
  
- **SecurityHardening PHP class** (`includes/SecurityHardening.php`) with advanced security functions
  - Enhanced path traversal prevention
  - Comprehensive file upload validation
  - SSRF prevention utilities
  - ReDoS-safe regex validation
  - Safe file reading with validation
  
- **Comprehensive security documentation**
  - `VULNERABILITY_REMEDIATION_SUMMARY.md` - Complete remediation overview
  - `SECURITY_XSS_ANALYSIS.md` - Detailed XSS vulnerability analysis
  - `SECURITY_AUDIT_SAST_FINDINGS.md` - SAST findings analysis
  - `XSS_FIXES_SUMMARY.md` - Implementation details
  
- **Automated security test suite** (`test-xss-fixes.html`)
  - 14 automated security tests
  - HTML entity decoding safety tests
  - Icon/color validation tests
  - CSS sanitization tests
  - All tests passing ✅

#### Fixed
- **126 total security vulnerabilities** identified by Snyk
  - ✅ **8 dependency vulnerabilities** - Updated all packages to secure versions
  - ✅ **~70-80 XSS vulnerabilities** - Comprehensive XSS prevention implemented
  - ✅ **6 SAST findings** - Verified as false positives with documentation
  - ✅ **2 license issues** - Documented LGPL dependencies

#### Changed
- **index.php** - Fixed DOM-based XSS in tooltip rendering
  - Replaced unsafe innerHTML with SecurityUtils.decodeHtmlEntities()
  - Changed jQuery .html() to .text() for safe rendering
  
- **results.php** - Fixed XSS in theme overview display
  - Safe HTML entity decoding
  - Icon and color whitelist validation
  - DOM manipulation instead of .html() injection
  
- **maturity-assessment-landing.php** - Fixed template literal injection
  - Replaced innerHTML with DOM element creation
  - Added input sanitization for all dynamic values
  
#### Updated Dependencies
- **dompdf/dompdf** 3.1.4 → 3.1.6 (Fixed 6 CVEs)
  - CVE: Allocation of Resources Without Limits (High)
  - CVE: Directory Traversal (Medium) - 2 instances
  - CVE: Information Exposure (Medium) - 2 instances
  - CVE: Denial of Service (Medium)
  
- **phpunit/phpunit** 10.5.60 → 10.5.66
  - Fixed CVE-2026-24765 (Unsafe Deserialization - High)
  
- **squizlabs/php_codesniffer** 3.13.5 → 3.13.6
  - Fixed CVE-2026-67434 (OS Command Injection - High)
  
- **Other dependency updates:**
  - masterminds/html5: 2.10.0 → 2.11.0
  - sabberworm/php-css-parser: v9.1.0 → v9.5.0
  - myclabs/deep-copy: 1.13.4 → 1.14.0
  - nikic/php-parser: v5.7.0 → v5.9.0

#### Verified
- **All existing security controls documented and validated:**
  - File upload validation with is_uploaded_file() and MIME checking
  - Path traversal prevention with basename() and realpath()
  - Input validation with whitelists
  - No SSRF attack surface (local files only)
  - ReDoS-safe regex patterns

### Metrics
- **Security Level:** HIGH
- **Risk Level:** LOW
- **Known Vulnerabilities:** 0
- **Test Coverage:** 14 automated security tests
- **Documentation:** ~20,000 words of security analysis

### Validation
```bash
✅ composer audit - No security vulnerability advisories found
✅ All PHP syntax validated
✅ All security tests passing
✅ No breaking changes to functionality
```

---

## [3.1.0] - 2026-08-07

### Added
- Landing Page Dashboard with unified entry point
- Operation Sovereign Shield - Digital Sovereignty Escape Room
- Vendor Solutions Integration framework
- Workshop Facilitator Materials (101/201 guides)
- Templates Library (agendas, emails, executive summaries)
- Assessment Results Export/Import functionality
- Digital Sovereignty Quiz with certificates
- Profile Management (Create, Edit, Delete, Export, Import)
- DS Readiness Assessment with PDF export
- Multi-profile support (Security, AI, OpenShift, RHEL, etc.)

### Changed
- Enhanced results visualization with icon-based tabs
- Improved scoring with industry-weighted domains
- Framework mapping to NIST, PCI DSS, ISO 27001, etc.

---

## Earlier Versions

See git history for changes prior to version 3.1.0.
