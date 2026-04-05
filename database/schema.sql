DROP DATABASE IF EXISTS developer_learning_survey;

CREATE DATABASE developer_learning_survey
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE developer_learning_survey;

CREATE TABLE learning_goals (
  id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE technologies (
  id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE survey_responses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  experience_years TINYINT UNSIGNED NOT NULL,
  current_level ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
  learning_goal_id SMALLINT UNSIGNED NOT NULL,
  comments TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_survey_responses_learning_goal
    FOREIGN KEY (learning_goal_id)
    REFERENCES learning_goals(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
);

CREATE TABLE response_technologies (
  response_id INT UNSIGNED NOT NULL,
  technology_id SMALLINT UNSIGNED NOT NULL,

  PRIMARY KEY (response_id, technology_id),

  CONSTRAINT fk_response_technologies_response
    FOREIGN KEY (response_id)
    REFERENCES survey_responses(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_response_technologies_technology
    FOREIGN KEY (technology_id)
    REFERENCES technologies(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (name, email, password_hash)
VALUES (
  'Admin User',
  'admin@example.com',
  '\$2y$10$wH8x0E0YxJ0zX6l5Jx4d8O8QqZ0S3D6LJr6u9z2XqGm2d4c9iK7yG'
);


CREATE INDEX idx_survey_responses_email ON survey_responses(email);
CREATE INDEX idx_survey_responses_current_level ON survey_responses(current_level);
CREATE INDEX idx_survey_responses_learning_goal_id ON survey_responses(learning_goal_id);
CREATE INDEX idx_response_technologies_technology_id ON response_technologies(technology_id);

INSERT INTO learning_goals (name) VALUES
('Get a job as a developer'),
('Improve my current skills'),
('Build personal projects'),
('Transition into tech from another career'),
('Prepare for freelance work'),
('Learn full stack development'),
('Understand frontend development better'),
('Understand backend development better'),
('Create a startup or product'),
('Improve problem-solving and programming logic'),
('Prepare for technical interviews'),
('Learn enough to collaborate with developers'),
('Explore web development as a hobby'),
('Build a portfolio'),
('Work on real-world applications');

INSERT INTO technologies (name) VALUES
('HTML'),
('CSS'),
('JavaScript'),
('TypeScript'),
('React'),
('Vue'),
('Angular'),
('Next.js'),
('Node.js'),
('Express'),
('PHP'),
('Laravel'),
('Python'),
('Django'),
('Flask'),
('Java'),
('Spring Boot'),
('C#'),
('.NET'),
('Ruby on Rails'),
('SQL'),
('MySQL'),
('PostgreSQL'),
('MongoDB'),
('SQLite'),
('Databases'),
('Git'),
('GitHub'),
('REST APIs'),
('GraphQL'),
('Authentication'),
('Responsive Design'),
('Accessibility'),
('Testing'),
('Jest'),
('Cypress'),
('Docker'),
('Linux'),
('Firebase'),
('Supabase'),
('Tailwind CSS'),
('Bootstrap'),
('Sass'),
('Webpack'),
('Vite');