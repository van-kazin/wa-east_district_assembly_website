CREATE DATABASE IF NOT EXISTS waeast_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE waeast_db;

-- ────────────────────────────────────────────────
-- ADMIN USERS
-- ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150)        NOT NULL,
  email       VARCHAR(200)        NOT NULL UNIQUE,
  password    VARCHAR(255)        NOT NULL,   -- bcrypt hash
  role        ENUM('superadmin','editor','viewer') DEFAULT 'editor',
  department  VARCHAR(150),
  avatar      VARCHAR(255),
  last_login  DATETIME,
  is_active   TINYINT(1)          DEFAULT 1,
  created_at  DATETIME            DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME            DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default superadmin  (password: Admin@2026  — CHANGE IMMEDIATELY)
INSERT INTO admin_users (name, email, password, role)
VALUES (
  'System Administrator',
  'admin@waeastda.gov.gh',
  '$2y$12$5k/pIzg02KPqILm4W76J3ucZYfzvf7ijK/JkOUQfMfqbRJ8QPNnou',
  'superadmin'
);


-- NEWS & ANNOUNCEMENTS
CREATE TABLE IF NOT EXISTS news (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(400)        NOT NULL,
  slug         VARCHAR(420)        NOT NULL UNIQUE,
  category     ENUM('News','Announcement','Notice','Event','Press Release') DEFAULT 'News',
  excerpt      TEXT,
  content      LONGTEXT,
  featured_img VARCHAR(255),
  author_id    INT,
  status       ENUM('published','draft','archived') DEFAULT 'draft',
  views        INT                 DEFAULT 0,
  published_at DATETIME,
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME            DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES admin_users(id) ON DELETE SET NULL,
  FULLTEXT KEY ft_news (title, excerpt, content)
) ENGINE=InnoDB;


-- DOCUMENTS LIBRARY
CREATE TABLE IF NOT EXISTS documents (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(400)        NOT NULL,
  description  TEXT,
  category     ENUM('Budget & Finance','Annual Reports','Development Plans','Forms','Policies','Other') DEFAULT 'Other',
  file_path    VARCHAR(500)        NOT NULL,
  file_name    VARCHAR(300)        NOT NULL,
  file_size    BIGINT              DEFAULT 0,   -- bytes
  file_type    VARCHAR(50),
  year         YEAR,
  downloads    INT                 DEFAULT 0,
  status       ENUM('published','draft') DEFAULT 'published',
  uploaded_by  INT,
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME            DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (uploaded_by) REFERENCES admin_users(id) ON DELETE SET NULL,
  FULLTEXT KEY ft_docs (title, description)
) ENGINE=InnoDB;

-- Seed existing documents
INSERT INTO documents (title, description, category, file_path, file_name, file_size, file_type, year, status, uploaded_by) VALUES
('Composite Budget 2018–2021','Program-based estimates for Wa East District Assembly','Budget & Finance','uploads/documents/composite-budget-2018.pdf','composite-budget-2018.pdf',2500000,'application/pdf',2021,'published',1),
('Composite Budget 2020','Annual financial planning and sector coordination','Budget & Finance','uploads/documents/composite-budget-2020.pdf','composite-budget-2020.pdf',2400000,'application/pdf',2020,'published',1),
('Annual Progress Report 2020','Implementation status of District Medium Term Development Plan','Annual Reports','uploads/documents/apr-2020.pdf','apr-2020.pdf',1100000,'application/pdf',2020,'published',1),
('Annual Report 2024','Wa East District Assembly Annual Report 2024','Annual Reports','uploads/documents/annual-report-2024.pdf','annual-report-2024.pdf',3100000,'application/pdf',2024,'published',1),
('District Medium Term Development Plan (DMTDP)','Strategic 4-year development plan for Wa East District','Development Plans','uploads/documents/dmtdp.pdf','dmtdp.pdf',3400000,'application/pdf',2022,'published',1),
('Client Service Charter','Standards of service delivery for Wa East District Assembly','Policies','uploads/documents/client-service-charter.pdf','client-service-charter.pdf',300000,'application/pdf',2023,'published',1),
('Kundugu Peace Committee Report','Report on peace committee establishment for social cohesion','Other','uploads/documents/kundugu-peace.pdf','kundugu-peace.pdf',170000,'application/pdf',2025,'published',1);


-- PROJECTS
CREATE TABLE IF NOT EXISTS projects (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(400)        NOT NULL,
  description  TEXT,
  sector       ENUM('Health','Education','Agriculture','Works','Water','Social','Finance','Environment','Other') DEFAULT 'Other',
  status       ENUM('ongoing','completed','planned','suspended') DEFAULT 'planned',
  location     VARCHAR(300),
  contractor   VARCHAR(300),
  budget       DECIMAL(15,2),
  start_date   DATE,
  end_date     DATE,
  featured_img VARCHAR(255),
  year         YEAR,
  created_by   INT,
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME            DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO projects (title, description, sector, status, year, created_by) VALUES
('CHPS Compound Commissioning','Construction and commissioning of a new CHPS compound to improve primary healthcare','Health','completed',2025,1),
('Feeder Road Spot Improvements','Spot improvements connecting communities to markets and health facilities','Works','completed',2025,1),
('Community Borehole Installation','Drilling and installation of boreholes for clean portable water','Water','completed',2025,1),
('Kundugu School Renovation','Renovation of classroom blocks and provision of furniture','Education','ongoing',2026,1),
('Best Farmer Award Ceremony 2025','Recognition of outstanding farmers across the district','Agriculture','completed',2025,1),
('Kundugu Peace Committee Establishment','Community peace committee for social cohesion','Social','completed',2025,1);


-- MEDIA GALLERY
CREATE TABLE IF NOT EXISTS media (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  caption      VARCHAR(400)        NOT NULL,
  category     ENUM('Engagement','Projects','Events','Community','Other') DEFAULT 'Other',
  file_path    VARCHAR(500)        NOT NULL,
  file_name    VARCHAR(300),
  file_type    ENUM('image','video') DEFAULT 'image',
  alt_text     VARCHAR(400),
  uploaded_by  INT,
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (uploaded_by) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO media (caption, category, file_path, file_type, uploaded_by) VALUES
('Best Farmer 2025 Award Ceremony','Events','uploads/media/bestfarmer2025.jpg','image',1),
('March Past 2026','Events','uploads/media/2026marchpass1.jpg','image',1),
('DCE at Borehole Commissioning','Engagement','uploads/media/dceboarehole.jpg','image',1),
('DCE Road Inspection Tour','Projects','uploads/media/dceroad1.jpg','image',1),
('Gender Sensitisation Programme','Community','uploads/media/gender1.jpg','image',1),
('CHPS Compound Commissioning','Projects','uploads/media/chpscommissioned1.jpg','image',1),
('Food Durba Community Event','Community','uploads/media/fooddurba1.jpg','image',1),
('IGP Visit — Community Engagement','Engagement','uploads/media/igpvisit1.jpg','image',1),
('New Assembly Hall','Projects','uploads/media/newhall.jpg','image',1),
('Vitamin A Supplementation Drive','Community','uploads/media/vitaminA.jpg','image',1),
('Safety Net Programme','Community','uploads/media/safetynet.jpg','image',1),
('EID Prayer 2026','Events','uploads/media/eidprayer2026.jpg','image',1);


-- ASSEMBLY MEMBERS
CREATE TABLE IF NOT EXISTS assembly_members (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(200)       NOT NULL,
  title          VARCHAR(100)       DEFAULT 'Hon.',
  role           VARCHAR(200),
  electoral_area VARCHAR(200),
  photo          VARCHAR(255),
  phone          VARCHAR(50),
  email          VARCHAR(200),
  is_executive   TINYINT(1)         DEFAULT 0,
  sort_order     INT                DEFAULT 0,
  created_at     DATETIME           DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO assembly_members (name, title, role, electoral_area, photo, is_executive, sort_order) VALUES
('Alidu Seidu','Hon.','District Chief Executive (DCE)','Wa East District','uploads/avatars/Alidu.jpg',1,1),
('Abdul-Latif Issahaku','Hon.','Presiding Member','Wa East District','uploads/avatars/latif.jpg',1,2),
('Philip Mahama','Hon.','Deputy Presiding Member','','uploads/avatars/philp.jpg',1,3),
('Assembly Member','Hon.','Elected Representative','Funsi','uploads/avatars/honbintenge.jpg',0,10),
('Assembly Member','Hon.','Elected Representative','Bulenga','uploads/avatars/honbulenga.jpg',0,11),
('Assembly Member','Hon.','Elected Representative','Efunsi North','uploads/avatars/honefunsinorth.jpg',0,12),
('Assembly Member','Hon.','Elected Representative','Katua','uploads/avatars/honkatua.jpg',0,13),
('Assembly Member','Hon.','Elected Representative','Loggu','uploads/avatars/honloggu.jpg',0,14),
('Assembly Member','Hon.','Elected Representative','Manwe','uploads/avatars/honmanwe.jpg',0,15),
('Assembly Member','Hon.','Elected Representative','Naaha','uploads/avatars/honnaaha.jpg',0,16),
('Assembly Member','Hon.','Elected Representative','Janga','uploads/avatars/hon jeyiri.jpg',0,17),
('Assembly Member','Hon.','Elected Representative','Bintenge','uploads/avatars/hon obidic.jpg',0,18);


-- DEPARTMENTS
CREATE TABLE IF NOT EXISTS departments (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(300)        NOT NULL,
  description TEXT,
  head_name   VARCHAR(200),
  head_photo  VARCHAR(255),
  phone       VARCHAR(50),
  email       VARCHAR(200),
  icon        VARCHAR(10)         DEFAULT '🏛️',
  sort_order  INT                 DEFAULT 0,
  is_active   TINYINT(1)          DEFAULT 1,
  created_at  DATETIME            DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO departments (name, description, head_name, head_photo, icon, sort_order) VALUES
('Department of Agriculture','Promotes sustainable agricultural development, improves food security, and enhances farmer livelihoods across the district\'s 25 electoral areas.','District Director of Agriculture','uploads/avatars/dfo1.jpg','🌾',1),
('Ghana Education Service (GES)','Oversees basic and secondary education. Manages school infrastructure, teacher posting, capitation grants, and BECE registration.','District Director of Education','uploads/avatars/director.jpeg','📚',2),
('Ghana Health Service (GHS)','Operates CHPS compounds, manages maternal & child health, immunization programmes, and health outreach across Wa East.','District Director of Health','uploads/avatars/healthdirector.jpg','🏥',3),
('Works Department','Road construction and maintenance, market infrastructure, public buildings, drainage systems, and sanitation infrastructure.','District Engineer','','🏗️',4),
('Environmental Health & Sanitation','Creates and maintains a clean, safe environment by preventing health hazards, enforcing sanitation standards, and promoting hygiene practices.','Environmental Health Officer','','🌿',5),
('Finance & Revenue','Manages district finances, revenue mobilization, budget preparation, and financial reporting for fiscal accountability.','District Finance Officer','','💼',6),
('Social Welfare & Community Development','Handles PWD support, social safety nets, women empowerment, youth development, and community social programmes.','Social Welfare Officer','','🤝',7),
('Physical Planning','Manages land use planning, building permits, spatial development and ensures orderly development across the district.','District Planning Officer','','🏘️',8),
('Internal Audit','Ensures proper use of public funds, conducts internal reviews, and provides recommendations for improving financial controls.','Internal Auditor','','🔒',9);


-- CONTACT / FEEDBACK MESSAGES

CREATE TABLE IF NOT EXISTS contact_messages (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(200)        NOT NULL,
  email        VARCHAR(200),
  phone        VARCHAR(50),
  subject      VARCHAR(300),
  message      TEXT                NOT NULL,
  status       ENUM('new','read','replied','archived') DEFAULT 'new',
  ip_address   VARCHAR(45),
  replied_at   DATETIME,
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ADMIN ACTIVITY LOG
CREATE TABLE IF NOT EXISTS activity_log (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT,
  action       VARCHAR(200)        NOT NULL,
  entity_type  VARCHAR(100),
  entity_id    INT,
  details      TEXT,
  ip_address   VARCHAR(45),
  created_at   DATETIME            DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- SITE SETTINGS
CREATE TABLE IF NOT EXISTS site_settings (
  setting_key   VARCHAR(100)  PRIMARY KEY,
  setting_value TEXT,
  updated_at    DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name','Wa East District Assembly'),
('tagline','Serving the People of Wa East'),
('phone','+233 207 721 831'),
('email','info@waeastda.gov.gh'),
('address','P.O. Box 1, Funsi, Upper West Region, Ghana'),
('facebook_url',''),
('twitter_url',''),
('whatsapp','+233243274218'),
('about_short','The Wa East District Assembly is one of the eleven MMDAs in the Upper West Region of Ghana, established by L.I. 1746 in July 2004.'),
('communities','148'),
('electoral_areas','25'),
('area_councils','2');

-- ────────────────────────────────────────────────
-- DOWNLOAD LOG (analytics)
-- ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS download_log (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  document_id  INT,
  ip_address   VARCHAR(45),
  user_agent   VARCHAR(500),
  downloaded_at DATETIME           DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────
-- HOMEPAGE CAROUSEL (images managed by admin)
-- ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS carousel_slides (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  image_path  VARCHAR(500) NOT NULL,
  caption     VARCHAR(400),
  sort_order  INT DEFAULT 0,
  is_active   TINYINT(1) DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────
-- SERVICES (admin editable)
-- ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS services (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  icon        VARCHAR(10) DEFAULT '📋',
  title       VARCHAR(300) NOT NULL,
  description TEXT,
  link_type   ENUM('form','doc','contact') DEFAULT 'contact',
  link_url    VARCHAR(500),
  sort_order  INT DEFAULT 0,
  is_active   TINYINT(1) DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO services (icon,title,description,link_type,link_url,sort_order) VALUES
('📋','Building Permits','Apply for building and development permits through the Physical Planning Department.','form','/documents.php?category=Forms',1),
('💼','Business Registration','Register your business with the District Assembly Revenue Unit.','form','/documents.php?category=Forms',2),
('🌾','Agricultural Support','Access extension services, input subsidy programmes and farmer group registration.','contact','/contact.php',3),
('🏥','Health Records & Referrals','Access health facility directories, referral letters and health programme information.','contact','/contact.php',4),
('🤝','PWD Support Services','Register with the Social Welfare Unit for disability support and social protection.','contact','/contact.php',5),
('💧','Water & Sanitation','Report broken boreholes, request new water points, and access sanitation programmes.','contact','/contact.php',6),
('📚','Education Services','School infrastructure enquiries, capitation grants and teacher posting information.','contact','/contact.php',7),
('🌿','Environmental Health','Sanitation standards, permit for food vendors, waste management queries.','contact','/contact.php',8),
('🏘️','Land Use & Planning','Enquiries about land use plans, development control and zoning.','form','/documents.php',9),
('🔒','Internal Audit Queries','Questions about financial accountability and procurement processes.','contact','/contact.php',10),
('📊','Budget Information','Access published budgets, expenditure reports and financial statements.','doc','/documents.php?category=Budget+%26+Finance',11),
('📈','Development Plans','Access the District Medium Term Development Plan (DMTDP) and sector plans.','doc','/documents.php?category=Development+Plans',12);

-- Additional site settings
INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES
('logo_path',''),
('hero_text_1','Serving the People of'),
('hero_text_2','The Wa East District Assembly is your trusted local government partner.'),
('stat_1_num','148+'),('stat_1_lbl','Communities'),
('stat_2_num','25'),('stat_2_lbl','Electoral Areas'),
('stat_3_num','2'),('stat_3_lbl','Area Councils'),
('stat_4_num','7+'),('stat_4_lbl','Core Departments'),
('stat_5_num','2004'),('stat_5_lbl','Established'),
('mission_text','To deliver efficient local governance services, promote sustainable development, and improve quality of life for all residents through participatory decision-making and inclusive service delivery.'),
('vision_text','To be a model district assembly renowned for effective local governance, economic prosperity, social harmony and environmental sustainability in the Upper West Region.'),
('core_values_text','<strong>Transparency</strong> — Open governance at every level.<br><strong>Inclusivity</strong> — Every voice heard and represented.<br><strong>Accountability</strong> — Responsible use of public resources.'),
('developer_credit',''),
('developer_url',''),
('who_we_are_p1','The Wa East District Assembly is one of the eleven (11) Metropolitan, Municipal and District Assemblies (MMDAs) in the Upper West Region of Ghana. It was carved out of the former Wa District and established by Legislative Instrument (L.I.) 1746 in July 2004.'),
('who_we_are_p2','The district is located in the southeastern part of the Upper West Region and has <strong>Funsi</strong> as its district capital. The Assembly serves as the highest political and administrative authority in the district.'),
('who_we_are_p3','The Assembly is responsible for the formulation, approval and implementation of policies, plans and programmes aimed at promoting local development and improving the living standards of all people of Wa East.');

-- ────────────────────────────────────────────────
-- PASSWORD FIX — Run this if login fails
-- This updates the admin password to: Admin@2026
-- ────────────────────────────────────────────────
-- UPDATE admin_users 
-- SET password='$2y$12$5k/pIzg02KPqILm4W76J3ucZYfzvf7ijK/JkOUQfMfqbRJ8QPNnou'
-- WHERE email='admin@waeastda.gov.gh';
