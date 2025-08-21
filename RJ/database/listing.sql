CREATE TABLE job_listings (
    job_id INT(11) AUTO_INCREMENT PRIMARY KEY,  -- Unique identifier for each job
    job_title VARCHAR(255) NOT NULL,            -- Title of the job
    company VARCHAR(255) NOT NULL DEFAULT 'RJ Company',  -- Company offering the job
    location VARCHAR(255) NOT NULL DEFAULT 'Daanbantayan',  -- Job location
    salary DECIMAL(10, 2),                      -- Salary (using DECIMAL for precision)
    schedule VARCHAR(100),                      -- Work schedule (e.g., Full-time, Part-time)
    experience_level VARCHAR(100),              -- Experience level (e.g., Junior, Mid, Senior)
    about_the_role TEXT,                        -- Description of the role
    responsibilities TEXT,                      -- Responsibilities of the role
    qualifications TEXT,  
    isDeleted TINYINT(1) DEFAULT 0,                       -- Qualifications required for the role                         -- Foreign key for user
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Timestamp when the job is created
);
