INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `department`, `course_id`, `is_active`) VALUES
('admin', 'admin123', 'admin@college.edu', 'System Administrator', 'admin', 'Administration', 1, 1),
('hod_cse', 'hod123', 'hod.cse@college.edu', 'Dr. HOD CSE', 'hod', 'Computer Science & Engineering', 1, 1),
('teacher1', 'teacher123', 'teacher1@college.edu', 'Prof. John Smith', 'teacher', 'Computer Science & Engineering', 1, 1);

INSERT INTO `courses` (`course_code`, `course_name`, `description`, `duration_years`, `created_by`) VALUES
('BT', 'B.Tech', 'Bachelor of Technology', 4, 1),
('BPHARM', 'B.Pharm', 'Bachelor of Pharmacy', 4, 1);

INSERT INTO `branches` (`branch_code`, `branch_name`, `course_id`, `description`) VALUES
('CSE', 'Computer Science & Engineering', 1, 'Computer Science and Engineering Department');

INSERT INTO `semesters` (`semester_number`, `semester_name`, `course_id`) VALUES
(1, '1st Semester', 1),
(2, '2nd Semester', 1),
(3, '3rd Semester', 1);

INSERT INTO `subjects` (`subject_code`, `subject_name`, `course_id`, `branch_id`, `semester_id`, `credits`, `description`, `created_by`) VALUES
('CS101', 'Programming in C', 1, 1, 1, 4, 'Introduction to C programming', 1),
('CS102', 'Data Structures', 1, 1, 2, 4, 'Data structures and algorithms', 1);

INSERT INTO `po` (`po_code`, `po_description`, `course_id`, `category`, `created_by`) VALUES
('PO1', 'Engineering knowledge: Apply the knowledge of mathematics, science, engineering fundamentals and engineering specialization to the solution of complex engineering problems.', 1, 'Engineering Knowledge', 1),
('PO2', 'Problem analysis: Identify, formulate, research literature, and analyze complex engineering problems reaching substantiated conclusions using first principles of mathematics, natural sciences and engineering sciences.', 1, 'Problem Analysis', 1),
('PO3', 'Design/development of solutions: Design solutions for complex engineering problems and design system components or processes that meet the specified needs with appropriate consideration for public health and safety, cultural, societal, and environmental factors.', 1, 'Design/Development', 1);

INSERT INTO `pso` (`pso_code`, `pso_description`, `course_id`, `branch_id`, `created_by`) VALUES
('PSO1', 'Design and develop software solutions for real-world problems using modern programming languages and frameworks.', 1, 1, 1),
('PSO2', 'Apply knowledge of data structures and algorithms to solve computational problems efficiently.', 1, 1, 1);

INSERT INTO `co` (`co_code`, `co_description`, `subject_id`, `created_by`, `is_predefined`) VALUES
('CO1', 'Understand basic programming concepts including variables, data types, and control structures.', 1, 1, 0),
('CO2', 'Write programs using C language with proper syntax and logic.', 1, 1, 0),
('CO3', 'Debug and test C programs to identify and fix errors.', 1, 1, 0);

INSERT INTO `mapping_co_po` (`co_id`, `po_id`, `mapping_value`, `justification`, `mapped_by`, `mapping_type`, `academic_year`) VALUES
(1, 1, 3, 'CO1 directly addresses PO1 through practical programming exercises.', 1, 'auto', '2024-2025'),
(1, 2, 2, 'CO1 also supports problem analysis (PO2).', 1, 'auto', '2024-2025'),
(2, 1, 2, 'CO2 reinforces engineering knowledge (PO1).', 1, 'auto', '2024-2025'),
(2, 2, 2, 'CO2 contributes to problem analysis (PO2).', 1, 'auto', '2024-2025'),
(3, 3, 1, 'CO3 weakly aligns with design/development (PO3).', 1, 'auto', '2024-2025');

INSERT INTO `mapping_co_pso` (`co_id`, `pso_id`, `mapping_value`, `justification`, `mapped_by`, `mapping_type`, `academic_year`) VALUES
(1, 1, 3, 'CO1 strongly aligns with PSO1 on core programming skills.', 1, 'auto', '2024-2025'),
(2, 2, 3, 'CO2 strongly aligns with PSO2 on algorithmic thinking.', 1, 'auto', '2024-2025');

INSERT INTO `syllabus` (`subject_id`, `syllabus_text`, `academic_year`, `updated_by`) VALUES
(1, 'CS101 Syllabus: Introduction to C programming. Topics: variables, loops, functions, arrays, pointers. Assessment: mid‑term 30%, final 40%, assignments 20%, participation 10%.', '2024-2025', 1);

INSERT INTO `gap_analysis` (`subject_id`, `po_id`, `gap_type`, `gap_description`, `severity`, `identified_by`, `academic_year`) VALUES
(1, 3, 'weak_mapping', 'Only CO3 weakly maps to PO3. Need stronger alignment with design/development outcomes.', 'medium', 1, '2024-2025');

INSERT INTO `gap_suggestions` (`gap_id`, `suggestion_text`, `suggestion_type`, `generated_by`) VALUES
(1, 'Add a mini project where students design a small application, emphasizing the design process.', 'project', 'ai'),
(1, 'Include a tutorial on software design principles and apply them to C programming.', 'tutorial', 'ai');

INSERT INTO `reports` (`report_type`, `subject_id`, `course_id`, `report_data`, `generated_by`, `academic_year`) VALUES
('mapping_summary', 1, 1, '{"total_cos":3,"total_pos":3,"total_mappings":5,"non_zero":5}', 1, '2024-2025');

-- Create indexes (optional but helpful)
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_subjects_course ON subjects(course_id);
CREATE INDEX idx_co_subject ON co(subject_id);
CREATE INDEX idx_mapping_co_po_academic ON mapping_co_po(academic_year);
CREATE INDEX idx_mapping_co_pso_academic ON mapping_co_pso(academic_year);
```