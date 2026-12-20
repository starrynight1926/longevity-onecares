-- OneCare365 Health Map — DDL preview (SQLite-compatible, cũng chạy MySQL với sửa nhỏ)
-- Dùng để đọc nhanh cấu trúc. Không phải file migration thật — Laravel migration sẽ sinh ở task build.
-- Chạy preview: sqlite3 :memory: < schema.sql

PRAGMA foreign_keys = ON;

-- ============ CATALOG ============
CREATE TABLE gene_catalog (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code        VARCHAR(64) NOT NULL UNIQUE,
  name_vi     VARCHAR(191) NOT NULL,
  category    CHAR(1) NOT NULL,          -- A..J (PDF trang 26-28)
  order_no    INTEGER NOT NULL DEFAULT 0,
  created_at  DATETIME, updated_at DATETIME
);

CREATE TABLE cancer_catalog (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code        VARCHAR(64) NOT NULL UNIQUE,
  name_vi     VARCHAR(191) NOT NULL,
  order_no    INTEGER NOT NULL DEFAULT 0,
  created_at  DATETIME, updated_at DATETIME
);

CREATE TABLE lab_catalog (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code        VARCHAR(64) NOT NULL UNIQUE,  -- HBA1C, LDL_C, HS_CRP, ...
  name        VARCHAR(191) NOT NULL,
  unit        VARCHAR(32),
  ref_low     DECIMAL(12,4),
  ref_high    DECIMAL(12,4),
  "group"     VARCHAR(64),                  -- huyet_hoc, chuyen_hoa, gan, than, tim, noi_tiet, ung_thu
  created_at  DATETIME, updated_at DATETIME
);

CREATE TABLE section_catalog (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code        VARCHAR(64) NOT NULL UNIQUE,  -- OVERALL_SCORE, BIO_AGE, CV_STROKE, ...
  name_vi     VARCHAR(191) NOT NULL,
  name_en     VARCHAR(191),
  order_no    INTEGER NOT NULL,
  icon_slug   VARCHAR(64),
  created_at  DATETIME, updated_at DATETIME
);

-- ============ PATIENT & REPORT ============
CREATE TABLE patients (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  full_name   VARCHAR(191) NOT NULL,
  gender      VARCHAR(16)  NOT NULL CHECK (gender IN ('Nam','Nữ','Khác')),
  dob         DATE NOT NULL,
  phone       VARCHAR(32),
  email       VARCHAR(191),
  address     VARCHAR(255),
  created_at  DATETIME, updated_at DATETIME, deleted_at DATETIME
);

CREATE TABLE family_history_items (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  patient_id  INTEGER NOT NULL REFERENCES patients(id) ON DELETE CASCADE,
  condition   VARCHAR(191) NOT NULL,                -- Tăng huyết áp, ĐTĐ, Đột quỵ, Ung thư, Bệnh tim mạch
  status      VARCHAR(16) NOT NULL CHECK (status IN ('Có','Không','Không rõ')),
  detail      VARCHAR(255),
  created_at  DATETIME, updated_at DATETIME
);

CREATE TABLE reports (
  id                   INTEGER PRIMARY KEY AUTOINCREMENT,
  patient_id           INTEGER NOT NULL REFERENCES patients(id),
  record_code          VARCHAR(64) NOT NULL UNIQUE, -- OC365-GEN-0001
  report_date          DATE NOT NULL,
  overall_score        INTEGER CHECK (overall_score BETWEEN 0 AND 100),
  overall_grade        CHAR(1) CHECK (overall_grade IN ('A','B','C','D')),
  biological_age       DECIMAL(4,1),
  chronological_age    DECIMAL(4,1),
  sleep_hours          DECIMAL(3,1),
  steps_per_day        INTEGER,
  aerobic_minutes_week INTEGER,
  diet_note            TEXT,
  alcohol_note         TEXT,
  smoking_status       VARCHAR(32),
  symptoms_text        TEXT,
  status               VARCHAR(16) NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','published')),
  created_by           INTEGER,                    -- nullable, link users sau
  created_at  DATETIME, updated_at DATETIME, deleted_at DATETIME
);

-- ============ RESULT LAYERS ============
CREATE TABLE report_gene_results (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id   INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  gene_id     INTEGER NOT NULL REFERENCES gene_catalog(id),
  risk_level  VARCHAR(32) NOT NULL CHECK (risk_level IN ('Cao','Trung_binh','Trung_binh_dan_so','Thap')),
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, gene_id)
);

CREATE TABLE report_cancer_results (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id   INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  cancer_id   INTEGER NOT NULL REFERENCES cancer_catalog(id),
  risk_level  VARCHAR(32) NOT NULL CHECK (risk_level IN ('Cao','Trung_binh','Trung_binh_dan_so','Thap')),
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, cancer_id)
);

CREATE TABLE report_lab_results (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id   INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  lab_id      INTEGER NOT NULL REFERENCES lab_catalog(id),
  value_num   DECIMAL(12,4),
  value_text  VARCHAR(191),       -- "Âm tính", "BI-RADS 1", "Cận cao"
  note        VARCHAR(255),
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, lab_id)
);

CREATE TABLE report_sections (
  id                 INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id          INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  section_id         INTEGER NOT NULL REFERENCES section_catalog(id),
  score              INTEGER CHECK (score BETWEEN 0 AND 100),
  grade              CHAR(1) CHECK (grade IN ('A','B','C','D')),
  status_text        VARCHAR(191),
  interpretation_md  TEXT,         -- bullet "Diễn giải tích hợp của bác sĩ"
  next_action_md     TEXT,         -- khung xanh "Hành động tiếp theo"
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, section_id)
);

CREATE TABLE section_indicators (
  id                 INTEGER PRIMARY KEY AUTOINCREMENT,
  report_section_id  INTEGER NOT NULL REFERENCES report_sections(id) ON DELETE CASCADE,
  label              VARCHAR(191) NOT NULL,
  baseline           VARCHAR(191),
  threshold          VARCHAR(191),
  target_12m         VARCHAR(191),
  order_no           INTEGER NOT NULL DEFAULT 0,
  created_at  DATETIME, updated_at DATETIME
);

CREATE TABLE report_priorities (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id       INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  rank            INTEGER NOT NULL CHECK (rank BETWEEN 1 AND 5),
  title           VARCHAR(191) NOT NULL,
  description     VARCHAR(255),
  priority_level  VARCHAR(16) NOT NULL CHECK (priority_level IN ('Cao','Vua','Duy_tri')),
  icon_slug       VARCHAR(64),
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, rank)
);

CREATE TABLE monitoring_milestones (
  id               INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id        INTEGER NOT NULL REFERENCES reports(id) ON DELETE CASCADE,
  milestone_code   VARCHAR(16) NOT NULL CHECK (milestone_code IN ('NOW','M1','M3','M6','M9','M12')),
  label_vi         VARCHAR(64) NOT NULL,
  action_md        TEXT,
  deliverables_md  TEXT,
  order_no         INTEGER NOT NULL,
  created_at  DATETIME, updated_at DATETIME,
  UNIQUE (report_id, milestone_code)
);

CREATE TABLE doctor_notes (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  report_id      INTEGER NOT NULL UNIQUE REFERENCES reports(id) ON DELETE CASCADE,
  doctor_name    VARCHAR(191),
  consulted_at   DATE,
  summary_md     TEXT,
  disclaimer_md  TEXT,
  created_at  DATETIME, updated_at DATETIME
);

-- ============ INDEX ============
CREATE INDEX idx_reports_patient    ON reports(patient_id);
CREATE INDEX idx_reports_date       ON reports(report_date);
CREATE INDEX idx_gene_cat           ON gene_catalog(category, order_no);
CREATE INDEX idx_section_order      ON section_catalog(order_no);
