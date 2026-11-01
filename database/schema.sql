-- Academy Bank Loan Approval app: database schema (MariaDB 10.4+ / MySQL 8)
-- Run this first, then seed.sql. It drops and recreates the loan_approval database.

DROP DATABASE IF EXISTS loan_approval;
CREATE DATABASE loan_approval CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loan_approval;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    full_name     VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('officer', 'approver', 'admin') NOT NULL,
    branch        VARCHAR(50)  NOT NULL,
    active        TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE applications (
    id                       INT AUTO_INCREMENT PRIMARY KEY,
    reference                VARCHAR(20)  NOT NULL UNIQUE,
    customer_name            VARCHAR(100) NOT NULL,
    phone                    VARCHAR(20)  NOT NULL,
    date_of_birth            DATE         NOT NULL,
    net_salary_kobo          BIGINT       NOT NULL,
    existing_repayments_kobo BIGINT       NOT NULL,
    amount_kobo              BIGINT       NOT NULL,
    tenor_months             INT          NOT NULL,
    instalment_kobo          BIGINT       NOT NULL,
    purpose                  VARCHAR(500) NOT NULL,
    eligible                 TINYINT(1)   NOT NULL,
    eligibility_notes        TEXT         NOT NULL,
    status                   ENUM('Draft', 'Submitted', 'Approved', 'Declined', 'Disbursed') NOT NULL DEFAULT 'Draft',
    decision_reason          VARCHAR(500) NULL,
    branch                   VARCHAR(50)  NOT NULL,
    created_by               INT          NOT NULL,
    created_at               DATETIME     NOT NULL,
    updated_at               DATETIME     NOT NULL,
    CONSTRAINT fk_app_user FOREIGN KEY (created_by) REFERENCES users (id),
    INDEX ix_app_branch_created (branch, created_at),
    INDEX ix_app_customer (customer_name)
) ENGINE=InnoDB;

CREATE TABLE audit_log (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT          NOT NULL,
    user_id        INT          NOT NULL,
    from_status    VARCHAR(20)  NULL,
    to_status      VARCHAR(20)  NOT NULL,
    note           VARCHAR(500) NOT NULL DEFAULT '',
    created_at     DATETIME     NOT NULL,
    CONSTRAINT fk_audit_app  FOREIGN KEY (application_id) REFERENCES applications (id),
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users (id),
    INDEX ix_audit_app (application_id)
) ENGINE=InnoDB;
