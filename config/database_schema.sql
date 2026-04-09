-- ====================================================
-- Full Setup: Schema + Sample Data
-- ====================================================


-- Create users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','hod','teacher') NOT NULL DEFAULT 'teacher',
  `department` varchar(100) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create courses table
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text,
  `duration_years` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_code` (`course_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create branches table
CREATE TABLE `branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_code` varchar(20) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `course_id` int(11) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branch_code` (`branch_code`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `branches_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create semesters table
CREATE TABLE `semesters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `semester_number` int(11) NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `semesters_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create subjects table
CREATE TABLE `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(200) NOT NULL,
  `course_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `semester_id` int(11) NOT NULL,
  `credits` int(11) DEFAULT NULL,
  `description` text,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subject_code` (`subject_code`),
  KEY `course_id` (`course_id`),
  KEY `branch_id` (`branch_id`),
  KEY `semester_id` (`semester_id`),
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `subjects_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `subjects_ibfk_3` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create po table
CREATE TABLE `po` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `po_code` varchar(10) NOT NULL,
  `po_description` text NOT NULL,
  `course_id` int(11) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `po_code_course` (`po_code`,`course_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `po_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create pso table
CREATE TABLE `pso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pso_code` varchar(10) NOT NULL,
  `pso_description` text NOT NULL,
  `course_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pso_code_course_branch` (`pso_code`,`course_id`,`branch_id`),
  KEY `course_id` (`course_id`),
  KEY `branch_id` (`branch_id`),
  CONSTRAINT `pso_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pso_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create co table
CREATE TABLE `co` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `co_code` varchar(10) NOT NULL,
  `co_description` text NOT NULL,
  `subject_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_predefined` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `co_code_subject` (`co_code`,`subject_id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `co_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create syllabus table
CREATE TABLE `syllabus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `syllabus_text` text,
  `file_path` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subject_id` (`subject_id`),
  CONSTRAINT `syllabus_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create mapping_co_po table
CREATE TABLE `mapping_co_po` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `co_id` int(11) NOT NULL,
  `po_id` int(11) NOT NULL,
  `mapping_value` int(11) NOT NULL DEFAULT '0',
  `justification` text,
  `mapped_by` int(11) DEFAULT NULL,
  `mapping_type` enum('auto','manual') DEFAULT 'auto',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `academic_year` varchar(20) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `co_po_unique` (`co_id`,`po_id`,`academic_year`),
  KEY `po_id` (`po_id`),
  CONSTRAINT `mapping_co_po_ibfk_1` FOREIGN KEY (`co_id`) REFERENCES `co` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mapping_co_po_ibfk_2` FOREIGN KEY (`po_id`) REFERENCES `po` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create mapping_co_pso table
CREATE TABLE `mapping_co_pso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `co_id` int(11) NOT NULL,
  `pso_id` int(11) NOT NULL,
  `mapping_value` int(11) NOT NULL DEFAULT '0',
  `justification` text,
  `mapped_by` int(11) DEFAULT NULL,
  `mapping_type` enum('auto','manual') DEFAULT 'auto',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `co_pso_unique` (`co_id`,`pso_id`,`academic_year`),
  KEY `pso_id` (`pso_id`),
  CONSTRAINT `mapping_co_pso_ibfk_1` FOREIGN KEY (`co_id`) REFERENCES `co` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mapping_co_pso_ibfk_2` FOREIGN KEY (`pso_id`) REFERENCES `pso` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create gap_analysis table
CREATE TABLE `gap_analysis` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `po_id` int(11) DEFAULT NULL,
  `pso_id` int(11) DEFAULT NULL,
  `gap_type` enum('weak_mapping','zero_mapping','imbalance','missing_coverage') NOT NULL,
  `gap_description` text NOT NULL,
  `severity` enum('low','medium','high') DEFAULT 'medium',
  `identified_by` int(11) DEFAULT NULL,
  `identified_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  KEY `po_id` (`po_id`),
  KEY `pso_id` (`pso_id`),
  CONSTRAINT `gap_analysis_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gap_analysis_ibfk_2` FOREIGN KEY (`po_id`) REFERENCES `po` (`id`) ON DELETE SET NULL,
  CONSTRAINT `gap_analysis_ibfk_3` FOREIGN KEY (`pso_id`) REFERENCES `pso` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create gap_suggestions table
CREATE TABLE `gap_suggestions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `gap_id` int(11) NOT NULL,
  `suggestion_text` text NOT NULL,
  `suggestion_type` enum('modify_co','add_content','assignment','tutorial','lab','project','seminar','assessment','other') DEFAULT 'other',
  `generated_by` enum('ai','manual') DEFAULT 'ai',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `gap_id` (`gap_id`),
  CONSTRAINT `gap_suggestions_ibfk_1` FOREIGN KEY (`gap_id`) REFERENCES `gap_analysis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create reports table
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `report_type` enum('mapping_summary','gap_analysis','suggestion_summary','coverage_report') NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `report_data` text,
  `generated_by` int(11) NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------------------------------
-- Sample Data (no duplicate admin user)
-- ----------------------------------------------------