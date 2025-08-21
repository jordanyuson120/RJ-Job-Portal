CREATE TABLE applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    address TEXT NOT NULL,
    experience TEXT NOT NULL,
    resume_path VARCHAR(255) NOT NULL,
    application_questions TEXT NOT NULL,
    work_authorization BOOLEAN NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    user_id INT, 
    job_id INT,  
    CONSTRAINT fk_user_id FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_job_id FOREIGN KEY (job_id) REFERENCES job_listings(job_id)
);