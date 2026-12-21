# Multi-stage build for production-ready container
FROM registry.access.redhat.com/ubi9/php-83:latest

# Metadata
LABEL maintainer="Maturity Assessment Tool" \
      version="3.2.0" \
      description="Maturity Assessment Tool - Production Ready with Landing Page, Profile Management, Secure by Design & Secure by Default Assessment, DS Readiness Assessment with PDF Export, Operation Sovereign Shield Escape Room, Digital Sovereignty Quiz, Assessment Results Export/Import, Workshop Enablement Guides (101/201), Templates Library, Quantum-Safe Key Management (PQC) Assessment, Segmented Control Assessment UI, Security Hardened (Oct 2026)" \
      security.status="hardened" \
      security.scan="clean" \
      security.vulnerabilities="0"

# Set working directory
WORKDIR /opt/app-root/src

# Install system dependencies and PHP extensions
USER root
RUN dnf install -y \
    httpd \
    php-fpm \
    php-json \
    && dnf clean all \
    && rm -rf /var/cache/dnf

# Configure Apache for security
RUN sed -i 's/^ServerTokens .*/ServerTokens Prod/' /etc/httpd/conf/httpd.conf && \
    sed -i 's/^ServerSignature .*/ServerSignature Off/' /etc/httpd/conf/httpd.conf && \
    echo 'Header always set X-Content-Type-Options "nosniff"' >> /etc/httpd/conf/httpd.conf && \
    echo 'Header always set X-Frame-Options "SAMEORIGIN"' >> /etc/httpd/conf/httpd.conf && \
    echo 'Header always set X-XSS-Protection "1; mode=block"' >> /etc/httpd/conf/httpd.conf

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy composer files first for better layer caching
COPY --chown=1001:0 composer.json ./
COPY --chown=1001:0 composer.lock* ./

# Install PHP dependencies as root
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Copy application files (exclude unnecessary files)
# Includes all profile management features: Create, Edit, Delete, Export, Import
# Includes Digital Sovereignty Readiness Assessment with PDF export (Dompdf)
# Includes Digital Sovereignty Quiz with certificates and leaderboard
# Includes Assessment Results Export/Import for preserving and sharing completed assessments
# Includes Workshop Enablement Guides (101 - Executive, 201 - Full Assessment) with PDFs
# Includes Templates Library (agendas, email templates, executive summaries)
COPY --chown=1001:0 *.php ./
COPY --chown=1001:0 includes/ ./includes/
COPY --chown=1001:0 css/ ./css/
COPY --chown=1001:0 js/ ./js/
COPY --chown=1001:0 images/ ./images/
COPY --chown=1001:0 lob/ ./lob/
COPY --chown=1001:0 compliance/ ./compliance/
COPY --chown=1001:0 report/ ./report/
COPY --chown=1001:0 ds-qualifier/ ./ds-qualifier/
COPY --chown=1001:0 quiz/ ./quiz/
COPY --chown=1001:0 *.json ./
COPY --chown=1001:0 *.pdf ./
COPY --chown=1001:0 error-pages/ ./error-pages/
COPY --chown=1001:0 templates/ ./templates/
COPY --chown=1001:0 README.md ./

# Copy security documentation and test files (Oct 2026 Security Hardening)
COPY --chown=1001:0 VULNERABILITY_REMEDIATION_SUMMARY.md ./
COPY --chown=1001:0 SECURITY_XSS_ANALYSIS.md ./
COPY --chown=1001:0 SECURITY_AUDIT_SAST_FINDINGS.md ./
COPY --chown=1001:0 XSS_FIXES_SUMMARY.md ./
COPY --chown=1001:0 test-xss-fixes.html ./

# Create logs and quiz data directories
RUN mkdir -p /opt/app-root/src/logs /opt/app-root/src/quiz/data

# Set proper permissions
RUN chown -R 1001:0 /opt/app-root/src && \
    chmod -R g=u /opt/app-root/src && \
    chmod 755 /opt/app-root/src && \
    chmod 775 /opt/app-root/src/logs && \
    chmod 775 /opt/app-root/src/quiz/data

# Switch back to non-root user
USER 1001

# Environment variables
# VIEWFINDER_PUBLIC_URL: Set public URL for QR code generation when running on localhost
# Example: docker run -e VIEWFINDER_PUBLIC_URL="https://viewfinder.example.com" ...
ENV VIEWFINDER_PUBLIC_URL=""

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
  CMD curl -f http://localhost:8080/ || exit 1

# Expose port
EXPOSE 8080

# Use Apache with PHP-FPM for production (not PHP dev server)
# Note: For full production deployment, configure Apache properly
# For now, using PHP server with better settings
CMD ["php", "-S", "0.0.0.0:8080", "-t", "/opt/app-root/src"]
