-- ============================================================
-- Shkolla Digjitale Gjilan - Database Schema
-- ============================================================
-- Run this file in phpMyAdmin or MySQL CLI to set up the DB.
--   mysql -u root -p < database/schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS shkolla_digjitale_gjilan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shkolla_digjitale_gjilan;

-- ------------------------------------------------------------
-- Courses
-- ------------------------------------------------------------
DROP TABLE IF EXISTS courses;
CREATE TABLE courses (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(150) NOT NULL,
  slug          VARCHAR(150) NOT NULL UNIQUE,
  age_group     VARCHAR(50)  NOT NULL,
  duration      VARCHAR(100) NOT NULL,
  price         VARCHAR(50)  NOT NULL,
  short_desc    VARCHAR(255) NOT NULL,
  description   TEXT         NOT NULL,
  technologies  VARCHAR(255) DEFAULT NULL,
  icon          VARCHAR(50)  DEFAULT 'code',
  image         VARCHAR(255) DEFAULT NULL,
  display_order INT DEFAULT 0,
  active        TINYINT(1) DEFAULT 1,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO courses (title, slug, age_group, duration, price, short_desc, description, technologies, icon, display_order) VALUES
('Logjika e Programimit', 'logjika-e-programimit', '8-11 vjeç',
 '3 orë në javë • 10 muaj',
 '€40/muaj',
 'Programim me blloqe duke përdorur CODE dhe SCRATCH.',
 'Fëmijët mësojnë bazat e logjikës së programimit në mënyrë vizuale dhe argëtuese. Përmes platformave CODE.org dhe Scratch, ata krijojnë animacionet, lojërat dhe historitë e tyre interaktive, duke zhvilluar mendimin algoritmik që në moshë të hershme.',
 'CODE.org, Scratch, Tynker',
 'puzzle', 1),

('Faqe & Aplikacione Web', 'faqe-aplikacione-web', '12-14 vjeç',
 '3 orë në javë • 10 muaj',
 '€40/muaj',
 'Bazat e zhvillimit të faqeve dhe aplikacioneve.',
 'Nxënësit ndërtojnë faqet e tyre të para të vërteta të internetit dhe aplikacione celulare të thjeshta. Mësojnë strukturën e ueb-it modern, dizajnin responsive dhe konceptet e UX/UI, duke krijuar projekte që mund t''i ndajnë me familjen dhe miqtë.',
 'HTML, CSS, JavaScript',
 'browser', 2),

('Programim i Avancuar', 'programim-i-avancuar', '14-16 vjeç',
 '3 orë në javë • 10 muaj',
 '€40/muaj',
 'HTML, CSS, JavaScript, MySQL, PHP, WordPress.',
 'Programi i avancuar futet thellë në zhvillimin full-stack. Nxënësit ndërtojnë aplikacione të vërteta web me bazë të dhënash, sisteme menaxhimi përmbajtjeje dhe mësojnë rrjedhën e plotë të punës së një zhvilluesi profesionist.',
 'JavaScript, PHP, MySQL, WordPress',
 'code', 3),

('Programim Profesional', 'programim-profesional', '16-18 vjeç',
 '3 orë në javë • 10 muaj',
 '€40/muaj',
 'Python i avancuar dhe React Native për mobile.',
 'Niveli më i lartë i kurrikulës sonë përgatit të rinjtë për tregun real të punës. Mësojnë Python të avancuar për shkencë të të dhënave dhe AI, si dhe React Native për të ndërtuar aplikacione celulare cross-platform të nivelit prodhimi.',
 'Python, React Native, AI Basics',
 'rocket', 4);

-- ------------------------------------------------------------
-- Instructors
-- ------------------------------------------------------------
DROP TABLE IF EXISTS instructors;
CREATE TABLE instructors (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  role          VARCHAR(120) NOT NULL,
  bio           TEXT,
  image         VARCHAR(255) DEFAULT NULL,
  linkedin_url  VARCHAR(255) DEFAULT NULL,
  display_order INT DEFAULT 0,
  active        TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO instructors (name, role, bio, display_order) VALUES
('Emri Mbiemri', 'Drejtor i Shkollës', 'Mbi 10 vjet përvojë në edukim teknologjik dhe zhvillim softueri.', 1),
('Emri Mbiemri', 'Mësues i Programimit', 'Specialist në zhvillimin web dhe metodologji didaktike për fëmijë.', 2),
('Emri Mbiemri', 'Mësuese e Programimit', 'Inxhiniere softueri me pasion për të mësuarit e brezit të ri.', 3),
('Emri Mbiemri', 'Mentor & Zhvillues', 'Full-stack developer që ndan përvojën reale me nxënësit e avancuar.', 4);

-- ------------------------------------------------------------
-- Testimonials (alumni success stories)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS testimonials;
CREATE TABLE testimonials (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  role          VARCHAR(150) NOT NULL,
  content       TEXT NOT NULL,
  image         VARCHAR(255) DEFAULT NULL,
  display_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO testimonials (name, role, content, display_order) VALUES
('Alumni 1', 'Frontend Developer @ Kompani Teknologjike',
 'Shkolla Digjitale më hapi rrugën drejt karrierës sime në programim. Mësova jo vetëm kodim, por edhe si të mendoj si zhvillues.', 1),

('Alumni 2', 'Mobile Developer @ Startup',
 'Që nga 14 vjeç fillova këtu, dhe sot punoj si zhvillues aplikacionesh mobile. Mësuesit ishin gjithmonë të gatshëm të na ndihmonin.', 2),

('Alumni 3', 'Web Developer Freelancer',
 'Falë projekteve reale që ndërtuam në klasë, kam portfolio të fortë dhe punoj në mënyrë të pavarur me klientë ndërkombëtarë.', 3),

('Alumni 4', 'Student i Inxhinierisë Kompjuterike',
 'Bazat që mora në Shkollën Digjitale më ndihmuan jashtëzakonisht në universitet. Isha një hap përpara kolegëve.', 4),

('Alumni 5', 'Backend Developer',
 'Mësova PHP, MySQL dhe konceptet e backend-it këtu. Sot ndërtoj API-të dhe sistemet që fuqizojnë aplikacionet e biznesit.', 5),

('Alumni 6', 'UI/UX Designer',
 'Përveç kodit, mësova edhe rëndësinë e dizajnit dhe përvojës së përdoruesit. Kjo bëri ndryshimin në karrierën time.', 6);

-- ------------------------------------------------------------
-- Blog posts
-- ------------------------------------------------------------
DROP TABLE IF EXISTS blog_posts;
CREATE TABLE blog_posts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(200) NOT NULL,
  slug          VARCHAR(200) NOT NULL UNIQUE,
  excerpt       VARCHAR(500) NOT NULL,
  content       TEXT NOT NULL,
  image         VARCHAR(255) DEFAULT NULL,
  author        VARCHAR(120) DEFAULT 'Shkolla Digjitale',
  category      VARCHAR(80)  DEFAULT 'Lajme',
  published     TINYINT(1) DEFAULT 1,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO blog_posts (title, slug, excerpt, content, category) VALUES
('Vizitë në Shkollën Digjitale Gjilan',
 'vizite-ne-shkollen-digjitale-gjilan',
 'Përfaqësues nga komuniteti i biznesit vizitojnë mjediset tona dhe ndajnë përvojat me nxënësit.',
 'Të premten e kaluar pritëm një grup përfaqësuesish nga sektori privat të cilët erdhën të shohin nga afër se si ne përgatisim gjeneratën e ardhshme të zhvilluesve. Nxënësit prezantuan projektet e tyre, duke përfshirë aplikacione web të ndërtuara me HTML, CSS dhe JavaScript, si dhe disa lojëra interaktive të zhvilluara në Scratch.', 'Lajme'),

('Përfaqësim Ndërkombëtar në Konferencë Teknologjike',
 'perfaqesim-nderkombetar-konference',
 'Dy nga nxënësit tanë morën pjesë në një konferencë rajonale për teknologjinë arsimore.',
 'Jemi krenarë të njoftojmë se dy nxënës nga Shkolla Digjitale Gjilan përfaqësuan shkollën në një konferencë rajonale për inovacionin në arsim. Ata prezantuan një projekt të zhvilluar gjatë programit të programimit profesional - një aplikacion mobile për menaxhimin e detyrave të shkollës.', 'Arritje'),

('Inteligjenca Artificiale për Fëmijët: Si ta Mësojmë?',
 'inteligjenca-artificiale-per-femijet',
 'Si po e integrojmë edukimin për AI në kurrikulën tonë në mënyrë të përshtatshme për moshat e ndryshme.',
 'AI nuk është më e ardhmja - është e tashmja. Në Shkollën Digjitale Gjilan, ne besojmë se fëmijët duhet të kuptojnë jo vetëm si të përdorin AI, por edhe si funksionon. Përmes module të dedikuara, nxënësit mësojnë konceptet bazë të machine learning përmes lojërave dhe eksperimenteve interaktive.', 'Edukim');

-- ------------------------------------------------------------
-- Statistics shown on home page
-- ------------------------------------------------------------
DROP TABLE IF EXISTS stats;
CREATE TABLE stats (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  label         VARCHAR(100) NOT NULL,
  value         VARCHAR(20)  NOT NULL,
  icon          VARCHAR(50)  DEFAULT NULL,
  display_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO stats (label, value, icon, display_order) VALUES
('Nxënës Aktivë',         '300+',  'users',     1),
('Projekte të Krijuara',  '150+',  'folder',    2),
('Mësues të Kualifikuar', '12+',   'graduation',3),
('Sukses i Diplomuarve',  '100%',  'trophy',    4);

-- ------------------------------------------------------------
-- Registrations (from the registration form)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS registrations;
CREATE TABLE registrations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  student_name    VARCHAR(120) NOT NULL,
  parent_name     VARCHAR(120) NOT NULL,
  student_age     INT NOT NULL,
  email           VARCHAR(150) NOT NULL,
  phone           VARCHAR(40)  NOT NULL,
  course_id       INT NULL,
  preferred_mode  ENUM('fizik') DEFAULT 'fizik',
  message         TEXT,
  status          ENUM('pending', 'contacted', 'enrolled', 'rejected') DEFAULT 'pending',
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Contact messages
-- ------------------------------------------------------------
DROP TABLE IF EXISTS contact_messages;
CREATE TABLE contact_messages (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  phone       VARCHAR(40)  DEFAULT NULL,
  subject     VARCHAR(200) NOT NULL,
  message     TEXT NOT NULL,
  read_status TINYINT(1) DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Site settings (key/value)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS site_settings;
CREATE TABLE site_settings (
  setting_key   VARCHAR(80) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('phone',         '+383 44 000 000'),
('email',         'info@shkolladigjitalegjilan.com'),
('address',       'Rr. Adem Jashari, Gjilan, Kosovë'),
('facebook',      'https://facebook.com/'),
('instagram',     'https://instagram.com/'),
('linkedin',      'https://linkedin.com/'),
('youtube',       'https://youtube.com/'),
('hero_tagline',  'Ekspertët e ardhshëm të programimit fillojnë këtu'),
('hero_subtitle', 'Shkolla Digjitale Gjilan ofron kurrikulë profesionale të programimit për fëmijë dhe të rinj 8-18 vjeç.');

-- ============================================================
-- End of schema
-- ============================================================
