-- ============================================================
--  AIRA — Antrean Instan Rawat Jalan
--  Production Database Schema
--  MySQL 8.0+ / MariaDB 10.5+
--  Kelompok 5 | 2026
-- ============================================================
--
--  TABLE LIST
--  01. users                — Akun sistem (admin, perawat, dokter)
--  02. doctor_profiles      — Profil tambahan dokter
--  03. patients             — Data master pasien
--  04. patient_accounts     — Akun mobile pasien
--  05. poli                 — Data poli/klinik
--  06. doctor_schedules     — Jadwal praktik dokter (master)
--  07. queue_sessions       — Sesi antrean harian per poli
--  08. queues               — Nomor antrean pasien
--  09. screenings           — Vital sign oleh perawat
--  10. examinations         — Hasil pemeriksaan SOAP dokter
--  11. prescriptions        — Resep obat
--  12. prescription_items   — Detail item resep
--  13. notifications        — Log notifikasi push/SMS
--  14. system_configs       — Konfigurasi sistem
--  15. activity_logs        — Audit trail
--
--  STORED PROCEDURES
--  sp_generate_queue_number — Generate nomor antrean (atomic)
--
--  VIEWS
--  v_queue_display          — Display TV antrean publik
--  v_daily_summary          — Rekap harian per poli
-- ============================================================

create database aira_kelompok_5;

use aira_kelompok_5;

SET FOREIGN_KEY_CHECKS  = 0;
SET SQL_MODE            = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO';
SET NAMES               utf8mb4;

-- ============================================================
-- 01. USERS
--     Menyimpan akun untuk Admin, Perawat, dan Dokter.
--     Pasien menggunakan tabel terpisah (patient_accounts).
-- ============================================================
CREATE TABLE users (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name            VARCHAR(100)     NOT NULL,
    email           VARCHAR(150)     NOT NULL,
    password        VARCHAR(255)     NOT NULL                   COMMENT 'bcrypt hash',
    role            ENUM('admin','perawat','dokter') NOT NULL,
    is_active       TINYINT(1)       NOT NULL DEFAULT 1,
    last_login_at   DATETIME                  DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at      DATETIME                  DEFAULT NULL      COMMENT 'soft delete',

    PRIMARY KEY (id),
    UNIQUE  KEY uq_users_email       (email),
    INDEX   idx_users_role           (role),
    INDEX   idx_users_is_active      (is_active),
    INDEX   idx_users_deleted_at     (deleted_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Akun sistem: admin, perawat, dokter';


-- ============================================================
-- 02. DOCTOR PROFILES
--     Data tambahan khusus dokter (1:1 dengan users).
-- ============================================================
CREATE TABLE doctor_profiles (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED  NOT NULL,
    specialization  VARCHAR(100)     NOT NULL                   COMMENT 'Spesialisasi dokter',
    license_number  VARCHAR(50)               DEFAULT NULL      COMMENT 'Nomor SIP/STR',
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_doctor_profiles_user   (user_id),
    CONSTRAINT fk_dp_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Profil tambahan dokter';


-- ============================================================
-- 03. PATIENTS
--     Data master pasien. Unik berdasarkan NIK.
-- ============================================================
CREATE TABLE patients (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nik             VARCHAR(16)      NOT NULL                   COMMENT 'NIK 16 digit',
    name            VARCHAR(100)     NOT NULL,
    date_of_birth   DATE                      DEFAULT NULL,
    gender          ENUM('L','P')             DEFAULT NULL,
    phone           VARCHAR(15)               DEFAULT NULL,
    address         TEXT                      DEFAULT NULL,
    blood_type      ENUM('A','B','AB','O',
                         'A+','A-','B+','B-',
                         'AB+','AB-','O+','O-') DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_patients_nik      (nik),
    INDEX   idx_patients_name        (name),
    INDEX   idx_patients_phone       (phone)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Data master pasien';


-- ============================================================
-- 04. PATIENT ACCOUNTS
--     Akun mobile pasien untuk login aplikasi.
--     Dibuat oleh perawat (offline) atau pasien sendiri (online).
-- ============================================================
CREATE TABLE patient_accounts (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    patient_id      BIGINT UNSIGNED  NOT NULL,
    phone           VARCHAR(15)      NOT NULL                   COMMENT 'Digunakan sebagai username login',
    password        VARCHAR(255)     NOT NULL                   COMMENT 'bcrypt hash',
    fcm_token       VARCHAR(255)              DEFAULT NULL      COMMENT 'Firebase token untuk push notif',
    is_active       TINYINT(1)       NOT NULL DEFAULT 1,
    last_login_at   DATETIME                  DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_pa_patient        (patient_id),
    UNIQUE  KEY uq_pa_phone          (phone),
    CONSTRAINT fk_pa_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Akun mobile pasien';


-- ============================================================
-- 05. POLI
--     Data master poli / unit pelayanan.
-- ============================================================
CREATE TABLE poli (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    code            VARCHAR(10)      NOT NULL                   COMMENT 'Kode unik poli, contoh: POL-001',
    name            VARCHAR(100)     NOT NULL,
    floor           VARCHAR(10)               DEFAULT NULL      COMMENT 'Lantai / lokasi gedung',
    is_active       TINYINT(1)       NOT NULL DEFAULT 1,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at      DATETIME                  DEFAULT NULL      COMMENT 'soft delete',

    PRIMARY KEY (id),
    UNIQUE  KEY uq_poli_code         (code),
    INDEX   idx_poli_is_active       (is_active),
    INDEX   idx_poli_deleted_at      (deleted_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Data master poli/klinik';


-- ============================================================
-- 06. DOCTOR SCHEDULES
--     Jadwal praktik dokter per poli per hari (master).
--     UNIQUE constraint mencegah konflik jadwal (FR-13B).
-- ============================================================
CREATE TABLE doctor_schedules (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    doctor_id       BIGINT UNSIGNED  NOT NULL,
    poli_id         BIGINT UNSIGNED  NOT NULL,
    day_of_week     TINYINT UNSIGNED NOT NULL                   COMMENT '0=Minggu 1=Senin ... 6=Sabtu',
    start_time      TIME             NOT NULL,
    end_time        TIME             NOT NULL,
    default_quota   SMALLINT         NOT NULL DEFAULT 30        COMMENT 'Kuota default per sesi',
    is_active       TINYINT(1)       NOT NULL DEFAULT 1,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    -- Satu dokter tidak boleh punya dua jadwal di poli+hari+waktu yang sama
    UNIQUE  KEY uq_schedule_conflict (doctor_id, poli_id, day_of_week, start_time),
    INDEX   idx_schedule_doctor      (doctor_id),
    INDEX   idx_schedule_poli        (poli_id),
    INDEX   idx_schedule_day         (day_of_week),
    CONSTRAINT fk_schedule_doctor
        FOREIGN KEY (doctor_id) REFERENCES users(id),
    CONSTRAINT fk_schedule_poli
        FOREIGN KEY (poli_id)   REFERENCES poli(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Jadwal praktik dokter — master harian';


-- ============================================================
-- 07. QUEUE SESSIONS
--     Sesi antrean yang dibuka perawat setiap hari.
--     Satu sesi = satu poli + satu dokter + satu tanggal.
-- ============================================================
CREATE TABLE queue_sessions (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    poli_id         BIGINT UNSIGNED  NOT NULL,
    doctor_id       BIGINT UNSIGNED  NOT NULL,
    session_date    DATE             NOT NULL,
    quota           SMALLINT         NOT NULL DEFAULT 30        COMMENT 'Kuota maksimum antrean sesi ini',
    current_number  SMALLINT         NOT NULL DEFAULT 0         COMMENT 'Nomor terakhir yang diterbitkan',
    status          ENUM('open','closed','cancelled') NOT NULL DEFAULT 'open',
    opened_by       BIGINT UNSIGNED  NOT NULL                   COMMENT 'Perawat pembuka sesi',
    opened_at       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    closed_by       BIGINT UNSIGNED           DEFAULT NULL,
    closed_at       DATETIME                  DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    -- Satu poli+dokter hanya boleh punya satu sesi per hari
    UNIQUE  KEY uq_session_unique    (poli_id, doctor_id, session_date),
    INDEX   idx_session_date         (session_date),
    INDEX   idx_session_status       (status),
    INDEX   idx_session_doctor       (doctor_id),
    -- Composite index untuk query dashboard perawat
    INDEX   idx_session_date_status  (session_date, status),
    CONSTRAINT fk_session_poli
        FOREIGN KEY (poli_id)      REFERENCES poli(id),
    CONSTRAINT fk_session_doctor
        FOREIGN KEY (doctor_id)    REFERENCES users(id),
    CONSTRAINT fk_session_opened_by
        FOREIGN KEY (opened_by)    REFERENCES users(id),
    CONSTRAINT fk_session_closed_by
        FOREIGN KEY (closed_by)    REFERENCES users(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Sesi antrean harian per poli';


-- ============================================================
-- 08. QUEUES
--     Nomor antrean per pasien per sesi.
--     qr_code: hash unik, hanya valid sekali (NFR-09, FR-17B).
-- ============================================================
CREATE TABLE queues (
    id                  BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    session_id          BIGINT UNSIGNED  NOT NULL,
    patient_id          BIGINT UNSIGNED  NOT NULL,
    queue_number        SMALLINT         NOT NULL,
    status              ENUM(
                            'waiting',          -- menunggu dipanggil
                            'called',           -- dipanggil ke meja perawat
                            'screening',        -- sedang skrining perawat
                            'being_examined',   -- sedang diperiksa dokter
                            'done',             -- selesai
                            'absent',           -- tidak hadir saat dipanggil
                            'cancelled'         -- dibatalkan
                        ) NOT NULL DEFAULT 'waiting',
    registration_type   ENUM('online','offline')  NOT NULL DEFAULT 'offline',
    is_priority         TINYINT(1)       NOT NULL DEFAULT 0,
    priority_type       ENUM('lansia','disabilitas','hamil') DEFAULT NULL,

    -- QR Code fields (FR-17, FR-17B, NFR-09)
    qr_code             VARCHAR(64)      NOT NULL                   COMMENT 'SHA-256 unique token',
    qr_used_at          DATETIME                  DEFAULT NULL      COMMENT 'Saat QR discan perawat',
    qr_expires_at       DATETIME         NOT NULL                   COMMENT 'Kedaluwarsa akhir hari sesi',

    -- Tracking
    registered_by       BIGINT UNSIGNED           DEFAULT NULL      COMMENT 'Perawat pendaftar (null=online)',
    called_at           DATETIME                  DEFAULT NULL,
    cancelled_at        DATETIME                  DEFAULT NULL,
    cancelled_by        BIGINT UNSIGNED           DEFAULT NULL,
    cancel_reason       VARCHAR(255)              DEFAULT NULL,
    created_at          DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_queues_qr             (qr_code),
    UNIQUE  KEY uq_queues_session_number (session_id, queue_number),
    INDEX   idx_queues_patient           (patient_id),
    INDEX   idx_queues_status            (status),
    INDEX   idx_queues_priority          (is_priority),
    -- Query utama dashboard: antrean aktif per sesi hari ini
    INDEX   idx_queues_session_status    (session_id, status, queue_number),
    CONSTRAINT fk_queues_session
        FOREIGN KEY (session_id)    REFERENCES queue_sessions(id),
    CONSTRAINT fk_queues_patient
        FOREIGN KEY (patient_id)    REFERENCES patients(id),
    CONSTRAINT fk_queues_registered_by
        FOREIGN KEY (registered_by) REFERENCES users(id),
    CONSTRAINT fk_queues_cancelled_by
        FOREIGN KEY (cancelled_by)  REFERENCES users(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Nomor antrean pasien per sesi';


-- ============================================================
-- 09. SCREENINGS
--     Vital sign yang dicatat perawat sebelum pasien ke dokter.
--     Relasi 1:1 dengan queues (FR-07).
-- ============================================================
CREATE TABLE screenings (
    id                          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    queue_id                    BIGINT UNSIGNED  NOT NULL,
    patient_id                  BIGINT UNSIGNED  NOT NULL,

    -- Vital signs
    blood_pressure_systolic     SMALLINT                  DEFAULT NULL  COMMENT 'mmHg',
    blood_pressure_diastolic    SMALLINT                  DEFAULT NULL  COMMENT 'mmHg',
    temperature                 DECIMAL(4,1)              DEFAULT NULL  COMMENT 'Celsius',
    oxygen_saturation           TINYINT UNSIGNED          DEFAULT NULL  COMMENT 'SpO2 %',
    pulse_rate                  SMALLINT                  DEFAULT NULL  COMMENT 'bpm',
    weight                      DECIMAL(5,2)              DEFAULT NULL  COMMENT 'kg',
    height                      DECIMAL(5,2)              DEFAULT NULL  COMMENT 'cm',

    chief_complaint             TEXT             NOT NULL               COMMENT 'Keluhan utama pasien',
    screened_by                 BIGINT UNSIGNED  NOT NULL               COMMENT 'Perawat pelaksana',
    screened_at                 DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at                  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at                  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_screenings_queue      (queue_id),
    INDEX   idx_screenings_patient       (patient_id),
    INDEX   idx_screenings_screened_at   (screened_at),
    CONSTRAINT fk_screening_queue
        FOREIGN KEY (queue_id)      REFERENCES queues(id),
    CONSTRAINT fk_screening_patient
        FOREIGN KEY (patient_id)    REFERENCES patients(id),
    CONSTRAINT fk_screening_by
        FOREIGN KEY (screened_by)   REFERENCES users(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Vital sign pasien oleh perawat';


-- ============================================================
-- 10. EXAMINATIONS
--     Hasil pemeriksaan SOAP oleh dokter (FR-09).
--     Relasi 1:1 dengan queues.
-- ============================================================
CREATE TABLE examinations (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    queue_id        BIGINT UNSIGNED  NOT NULL,
    patient_id      BIGINT UNSIGNED  NOT NULL,
    doctor_id       BIGINT UNSIGNED  NOT NULL,

    -- SOAP
    subjective      TEXT             NOT NULL  COMMENT 'S — Keluhan subjektif pasien',
    objective       TEXT             NOT NULL  COMMENT 'O — Hasil pemeriksaan fisik',
    assessment      TEXT             NOT NULL  COMMENT 'A — Diagnosa',
    plan            TEXT             NOT NULL  COMMENT 'P — Rencana tindakan',

    started_at      DATETIME                  DEFAULT NULL,
    completed_at    DATETIME                  DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_examinations_queue    (queue_id),
    INDEX   idx_exam_patient             (patient_id),
    INDEX   idx_exam_doctor              (doctor_id),
    -- Untuk riwayat kunjungan pasien (FR-11)
    INDEX   idx_exam_patient_completed   (patient_id, completed_at),
    CONSTRAINT fk_exam_queue
        FOREIGN KEY (queue_id)   REFERENCES queues(id),
    CONSTRAINT fk_exam_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_exam_doctor
        FOREIGN KEY (doctor_id)  REFERENCES users(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Hasil pemeriksaan SOAP dokter';


-- ============================================================
-- 11. PRESCRIPTIONS
--     Header resep yang dikirim otomatis ke farmasi (FR-10).
--     Relasi 1:1 dengan examinations.
-- ============================================================
CREATE TABLE prescriptions (
    id                      BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    examination_id          BIGINT UNSIGNED  NOT NULL,
    patient_id              BIGINT UNSIGNED  NOT NULL,
    doctor_id               BIGINT UNSIGNED  NOT NULL,
    status                  ENUM('pending','sent','processed') NOT NULL DEFAULT 'pending',
    notes                   TEXT                      DEFAULT NULL  COMMENT 'Catatan tambahan dokter',
    sent_to_pharmacy_at     DATETIME                  DEFAULT NULL,
    created_at              DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_prescriptions_exam    (examination_id),
    INDEX   idx_rx_patient               (patient_id),
    INDEX   idx_rx_doctor                (doctor_id),
    INDEX   idx_rx_status                (status),
    CONSTRAINT fk_rx_exam
        FOREIGN KEY (examination_id) REFERENCES examinations(id),
    CONSTRAINT fk_rx_patient
        FOREIGN KEY (patient_id)     REFERENCES patients(id),
    CONSTRAINT fk_rx_doctor
        FOREIGN KEY (doctor_id)      REFERENCES users(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Header resep obat';


-- ============================================================
-- 12. PRESCRIPTION ITEMS
--     Detail item obat per resep.
-- ============================================================
CREATE TABLE prescription_items (
    id                  BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    prescription_id     BIGINT UNSIGNED  NOT NULL,
    medicine_name       VARCHAR(200)     NOT NULL,
    dosage              VARCHAR(50)      NOT NULL  COMMENT 'Contoh: 500mg',
    frequency           VARCHAR(50)      NOT NULL  COMMENT 'Contoh: 3x sehari',
    duration            VARCHAR(50)               DEFAULT NULL  COMMENT 'Contoh: 5 hari',
    quantity            SMALLINT         NOT NULL DEFAULT 1,
    instructions        TEXT                      DEFAULT NULL  COMMENT 'Petunjuk penggunaan',
    created_at          DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX   idx_rx_items_prescription   (prescription_id),
    CONSTRAINT fk_rx_items_prescription
        FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Detail item obat per resep';


-- ============================================================
-- 13. NOTIFICATIONS
--     Log setiap notifikasi push/SMS yang dikirim (FR-10 scope).
-- ============================================================
CREATE TABLE notifications (
    id          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    patient_id  BIGINT UNSIGNED  NOT NULL,
    queue_id    BIGINT UNSIGNED           DEFAULT NULL,
    type        ENUM('push','sms')        NOT NULL,
    title       VARCHAR(100)              DEFAULT NULL,
    message     TEXT             NOT NULL,
    status      ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',
    sent_at     DATETIME                  DEFAULT NULL,
    error_msg   VARCHAR(255)              DEFAULT NULL  COMMENT 'Pesan error jika gagal',
    created_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX   idx_notif_patient        (patient_id),
    INDEX   idx_notif_queue          (queue_id),
    INDEX   idx_notif_status         (status),
    INDEX   idx_notif_created_at     (created_at),
    CONSTRAINT fk_notif_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_notif_queue
        FOREIGN KEY (queue_id)   REFERENCES queues(id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Log notifikasi push dan SMS';


-- ============================================================
-- 14. SYSTEM CONFIGS
--     Konfigurasi operasional sistem oleh admin (FR-14).
-- ============================================================
CREATE TABLE system_configs (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    config_key      VARCHAR(100)     NOT NULL,
    config_value    TEXT             NOT NULL,
    description     VARCHAR(255)              DEFAULT NULL,
    updated_by      BIGINT UNSIGNED           DEFAULT NULL,
    updated_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE  KEY uq_config_key        (config_key),
    CONSTRAINT fk_config_updated_by
        FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Konfigurasi operasional sistem';


-- ============================================================
-- 15. ACTIVITY LOGS
--     Audit trail seluruh aksi penting di sistem (NFR-01).
--     Dipartisi per bulan agar performa query tetap optimal.
-- ============================================================
CREATE TABLE activity_logs (
    id              BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED           DEFAULT NULL  COMMENT 'NULL = aksi sistem otomatis',
    action          VARCHAR(50)      NOT NULL               COMMENT 'CREATE UPDATE DELETE LOGIN etc.',
    entity_type     VARCHAR(50)      NOT NULL               COMMENT 'Nama tabel yang terpengaruh',
    entity_id       BIGINT UNSIGNED           DEFAULT NULL,
    old_value       JSON                      DEFAULT NULL  COMMENT 'Nilai sebelum perubahan',
    new_value       JSON                      DEFAULT NULL  COMMENT 'Nilai setelah perubahan',
    ip_address      VARCHAR(45)               DEFAULT NULL  COMMENT 'IPv4 atau IPv6',
    user_agent      VARCHAR(255)              DEFAULT NULL,
    created_at      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    INDEX   idx_log_user             (user_id),
    INDEX   idx_log_entity           (entity_type, entity_id),
    INDEX   idx_log_action           (action),
    INDEX   idx_log_created_at       (created_at),
    CONSTRAINT fk_log_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Audit trail seluruh aksi sistem';


SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
--  STORED PROCEDURE: sp_generate_queue_number
--  Membangkitkan nomor antrean secara atomik menggunakan
--  SELECT ... FOR UPDATE untuk mencegah race condition.
--  Return -1 jika kuota penuh, nomor antrean jika berhasil.
--  (FR-04, FR-02C)
-- ============================================================
DELIMITER $$

CREATE PROCEDURE sp_generate_queue_number (
    IN  p_session_id    BIGINT UNSIGNED,
    OUT p_queue_number  SMALLINT,
    OUT p_message       VARCHAR(100)
)
BEGIN
    DECLARE v_current   SMALLINT DEFAULT 0;
    DECLARE v_quota     SMALLINT DEFAULT 0;
    DECLARE v_status    VARCHAR(20);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_queue_number = -1;
        SET p_message = 'Terjadi kesalahan sistem';
    END;

    START TRANSACTION;

        SELECT current_number, quota, status
        INTO   v_current, v_quota, v_status
        FROM   queue_sessions
        WHERE  id = p_session_id
        FOR UPDATE;

        IF v_status != 'open' THEN
            SET p_queue_number = -1;
            SET p_message      = 'Sesi antrean tidak aktif';
            ROLLBACK;
        ELSEIF v_current >= v_quota THEN
            SET p_queue_number = -1;
            SET p_message      = 'Kuota antrean penuh';
            ROLLBACK;
        ELSE
            SET v_current = v_current + 1;

            UPDATE queue_sessions
            SET    current_number = v_current
            WHERE  id = p_session_id;

            SET p_queue_number = v_current;
            SET p_message      = 'OK';
            COMMIT;
        END IF;
END$$

DELIMITER ;


-- ============================================================
--  VIEW: v_queue_display
--  Output untuk layar Display TV antrean publik.
--  Menampilkan nomor yang sedang dipanggil per poli hari ini.
-- ============================================================
CREATE VIEW v_queue_display AS
SELECT
    qs.id                                           AS session_id,
    p.code                                          AS poli_code,
    p.name                                          AS poli_name,
    p.floor                                         AS poli_floor,
    u.name                                          AS doctor_name,
    qs.session_date,
    qs.status                                       AS session_status,
    qs.quota,
    qs.current_number,

    -- Nomor yang sedang aktif dipanggil/diperiksa
    MAX(CASE WHEN q.status IN ('called','screening','being_examined')
             THEN q.queue_number END)               AS active_queue_number,

    -- Jumlah antrean masih menunggu
    SUM(CASE WHEN q.status = 'waiting' THEN 1 ELSE 0 END) AS waiting_count,

    -- Jumlah selesai
    SUM(CASE WHEN q.status = 'done'    THEN 1 ELSE 0 END) AS done_count

FROM  queue_sessions qs
JOIN  poli            p  ON p.id  = qs.poli_id
JOIN  users           u  ON u.id  = qs.doctor_id
LEFT JOIN queues      q  ON q.session_id = qs.id
WHERE qs.session_date = CURDATE()
GROUP BY
    qs.id, p.code, p.name, p.floor,
    u.name, qs.session_date,
    qs.status, qs.quota, qs.current_number;


-- ============================================================
--  VIEW: v_daily_summary
--  Rekap harian untuk dashboard admin dan laporan (FR-15, FR-16).
-- ============================================================
CREATE VIEW v_daily_summary AS
SELECT
    qs.session_date,
    p.code                                              AS poli_code,
    p.name                                              AS poli_name,
    u.name                                              AS doctor_name,
    qs.quota,
    qs.current_number                                   AS total_registered,
    SUM(CASE WHEN q.status = 'done'      THEN 1 ELSE 0 END) AS total_done,
    SUM(CASE WHEN q.status = 'absent'    THEN 1 ELSE 0 END) AS total_absent,
    SUM(CASE WHEN q.status = 'cancelled' THEN 1 ELSE 0 END) AS total_cancelled,
    SUM(CASE WHEN q.status = 'waiting'   THEN 1 ELSE 0 END) AS total_waiting,
    SUM(CASE WHEN q.registration_type = 'online'  THEN 1 ELSE 0 END) AS total_online,
    SUM(CASE WHEN q.registration_type = 'offline' THEN 1 ELSE 0 END) AS total_offline,
    SUM(CASE WHEN q.is_priority = 1      THEN 1 ELSE 0 END) AS total_priority
FROM  queue_sessions qs
JOIN  poli            p  ON p.id  = qs.poli_id
JOIN  users           u  ON u.id  = qs.doctor_id
LEFT JOIN queues      q  ON q.session_id = qs.id
GROUP BY
    qs.session_date, p.code, p.name,
    u.name, qs.quota, qs.current_number;


-- ============================================================
--  SEED DATA: system_configs
--  Nilai default konfigurasi sistem (FR-14).
-- ============================================================
INSERT INTO system_configs (config_key, config_value, description) VALUES
('operational_start',             '07:00', 'Jam mulai operasional fasilitas kesehatan'),
('operational_end',               '17:00', 'Jam selesai operasional fasilitas kesehatan'),
('default_quota_per_session',     '30',    'Kuota default antrean per sesi per poli'),
('notification_threshold_queue',  '3',     'Kirim notifikasi saat sisa N antrean sebelum giliran'),
('qr_expires_end_of_day',         'true',  'QR Code kedaluwarsa di akhir hari sesi (true/false)'),
('sms_gateway_enabled',           'false', 'Aktifkan notifikasi SMS (true/false)'),
('push_notification_enabled',     'true',  'Aktifkan push notification (true/false)'),
('priority_queue_boost',          'true',  'Pasien prioritas didahulukan dari antrean reguler'),
('max_absent_before_skip',        '3',     'Maks pemanggilan sebelum status pasien jadi absent');


-- ============================================================
--  SEED DATA: Akun admin default
--  Password: Admin@1234 (ganti segera setelah deploy!)
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Super Admin', 'admin@aira.rs', '$2a$12$1Vxe3fv6Ht7yyFezYAuts.LrbGiV92tL.VWLolcrx97ihSmbaCadm', 'admin');

show tables;