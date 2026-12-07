INSERT INTO Users
    (FullName, Email, PasswordHash, UserRole, AccountStatus)
VALUES
('Amara Perera', 'amara@example.com', 'DEMO_HASH_001', 'Freelancer', 'Active'),
('Kavindu Silva', 'kavindu@example.com', 'DEMO_HASH_002', 'Freelancer', 'Active'),
('Nethmi Fernando', 'nethmi@example.com', 'DEMO_HASH_003', 'Freelancer', 'Active'),
('Ravindu Jayasuriya', 'ravindu@example.com', 'DEMO_HASH_004', 'Freelancer', 'Active'),
('Tharushi De Silva', 'tharushi@example.com', 'DEMO_HASH_005', 'Freelancer', 'Active'),
('Tech Solutions Lanka', 'tech@example.com', 'DEMO_HASH_006', 'Client', 'Active'),
('Digital Innovations', 'digital@example.com', 'DEMO_HASH_007', 'Client', 'Active'),
('Smart Future Ltd', 'smart@example.com', 'DEMO_HASH_008', 'Client', 'Active'),
('System Administrator', 'admin@example.com', 'DEMO_HASH_009', 'Admin', 'Active'),
('Project Manager', 'manager@example.com', 'DEMO_HASH_010', 'Manager', 'Active');

SELECT * FROM Users;


INSERT INTO Users
    (FullName, Email, PasswordHash, UserRole, AccountStatus)
VALUES
('Dinuka Peris', 'dinuka@example.com', 'DEMO_HASH_011', 'Freelancer', 'Active'),
('Sajani Kumari', 'sajani@example.com', 'DEMO_HASH_012', 'Freelancer', 'Active'),
('Hasitha Bandara', 'hasitha@example.com', 'DEMO_HASH_013', 'Freelancer', 'Active'),
('Ishara Madushanka', 'ishara@example.com', 'DEMO_HASH_014', 'Freelancer', 'Active'),
('Pavithra Senanayake', 'pavithra@example.com', 'DEMO_HASH_015', 'Freelancer', 'Active');

SELECT UserID, FullName, UserRole
FROM Users
WHERE UserRole = 'Freelancer';

INSERT INTO Freelancers
    (UserID, ProfessionalTitle, Bio, HourlyRate,
     ExperienceYears, PortfolioURL)
VALUES
(1, 'Machine Learning Engineer', 'Specializes in machine learning models.', 25.00, 3, 'https://example.com/portfolio1'),
(2, 'AI Chatbot Developer', 'Develops intelligent chatbots.', 20.00, 2, 'https://example.com/portfolio2'),
(3, 'Data Scientist', 'Works with data analysis and predictive models.', 30.00, 4, 'https://example.com/portfolio3'),
(4, 'Computer Vision Engineer', 'Develops image recognition solutions.', 28.00, 3, 'https://example.com/portfolio4'),
(5, 'Generative AI Developer', 'Builds generative AI applications.', 35.00, 5, 'https://example.com/portfolio5'),
(11, 'Python AI Developer', 'Builds Python-based AI solutions.', 22.00, 2, 'https://example.com/portfolio6'),
(12, 'NLP Specialist', 'Works with natural language processing.', 27.00, 3, 'https://example.com/portfolio7'),
(13, 'AI Automation Engineer', 'Creates AI automation workflows.', 32.00, 4, 'https://example.com/portfolio8'),
(14, 'Deep Learning Engineer', 'Develops deep learning models.', 38.00, 5, 'https://example.com/portfolio9'),
(15, 'AI Data Analyst', 'Analyses datasets using AI tools.', 24.00, 2, 'https://example.com/portfolio10');

SELECT * FROM Freelancers;

INSERT INTO Users
    (FullName, Email, PasswordHash, UserRole, AccountStatus)
VALUES
('ABC Technologies', 'abc@example.com', 'DEMO_HASH_016', 'Client', 'Active'),
('NextGen Solutions', 'nextgen@example.com', 'DEMO_HASH_017', 'Client', 'Active'),
('Future Vision Ltd', 'future@example.com', 'DEMO_HASH_018', 'Client', 'Active'),
('Lanka Digital Group', 'lanka@example.com', 'DEMO_HASH_019', 'Client', 'Active'),
('Creative AI Labs', 'creative@example.com', 'DEMO_HASH_020', 'Client', 'Active'),
('SmartTech Lanka', 'smarttech@example.com', 'DEMO_HASH_021', 'Client', 'Active'),
('Innovate Solutions', 'innovate@example.com', 'DEMO_HASH_022', 'Client', 'Active');

SELECT UserID, FullName, UserRole
FROM Users
WHERE UserRole = 'Client';


INSERT INTO Clients
    (UserID, OrganizationName, ContactPerson, Phone, Address)
VALUES
(6, 'Tech Solutions Lanka', 'Kasun Perera', '0771234567', 'Colombo'),
(7, 'Digital Innovations', 'Nimali Silva', '0772345678', 'Kandy'),
(8, 'Smart Future Ltd', 'Ravindu Fernando', '0773456789', 'Galle'),
(16, 'ABC Technologies', 'Amara Jayawardena', '0774567890', 'Colombo'),
(17, 'NextGen Solutions', 'Tharindu Silva', '0775678901', 'Kurunegala'),
(18, 'Future Vision Ltd', 'Sachini Perera', '0776789012', 'Gampaha'),
(19, 'Lanka Digital Group', 'Nuwan Fernando', '0777890123', 'Matara'),
(20, 'Creative AI Labs', 'Ishara Kumari', '0778901234', 'Negombo'),
(21, 'SmartTech Lanka', 'Dinuka Bandara', '0779012345', 'Jaffna'),
(22, 'Innovate Solutions', 'Pavithra Silva', '0770123456', 'Colombo');

SELECT * FROM Clients;

INSERT INTO AISkills
    (SkillName, SkillCategory, SkillDescription)
VALUES
('Machine Learning', 'AI Development', 'Building systems that learn from data.'),
('Deep Learning', 'AI Development', 'Developing neural network models.'),
('Natural Language Processing', 'Language AI', 'Processing and understanding human language.'),
('Computer Vision', 'Image AI', 'Analysing images and videos.'),
('Generative AI', 'Generative AI', 'Creating content using AI models.'),
('Data Analysis', 'Data Science', 'Analysing data to find useful insights.'),
('Chatbot Development', 'AI Applications', 'Building intelligent conversational systems.'),
('Robotics', 'Automation', 'Developing intelligent robotic systems.'),
('Speech Recognition', 'Language AI', 'Converting spoken language into text.'),
('Predictive Analytics', 'Data Science', 'Predicting future outcomes using data.');

SELECT * FROM AISkills;


INSERT INTO FreelancerSkills
    (FreelancerID, SkillID, ProficiencyLevel, YearsOfExperience)
VALUES
(1, 1, 'Advanced', 3),
(1, 5, 'Intermediate', 2),
(2, 7, 'Advanced', 2),
(2, 3, 'Intermediate', 1),
(3, 6, 'Advanced', 4),
(3, 10, 'Intermediate', 2),
(4, 4, 'Advanced', 3),
(5, 5, 'Expert', 5),
(6, 1, 'Intermediate', 2),
(7, 3, 'Advanced', 3),
(8, 8, 'Intermediate', 2),
(9, 2, 'Expert', 5),
(10, 6, 'Advanced', 2);

SELECT * FROM FreelancerSkills;


INSERT INTO AIServices
    (ServiceName, ServiceCategory, ServiceDescription)
VALUES
('AI Chatbot Development', 'AI Applications', 'Developing intelligent chatbots for businesses.'),
('Machine Learning Model Development', 'AI Development', 'Creating custom machine learning models.'),
('Image Recognition', 'Computer Vision', 'Building image recognition applications.'),
('Data Analytics', 'Data Science', 'Analysing business data and generating insights.'),
('AI Automation', 'Automation', 'Automating business tasks using AI.'),
('Natural Language Processing Solutions', 'Language AI', 'Developing language processing applications.'),
('Generative AI Applications', 'Generative AI', 'Building applications using generative AI.'),
('Predictive Analytics Solutions', 'Data Science', 'Creating predictive business models.'),
('Speech Recognition Systems', 'Language AI', 'Developing speech recognition applications.'),
('Computer Vision Solutions', 'Computer Vision', 'Creating computer vision applications.');

SELECT * FROM AIServices;


INSERT INTO FreelancerServices
    (FreelancerID, ServiceID, ServicePrice, ServiceDetails)
VALUES
(1, 2, 500.00, 'Custom machine learning model development.'),
(1, 7, 650.00, 'Generative AI application development.'),
(2, 1, 400.00, 'Business chatbot development.'),
(2, 6, 450.00, 'Natural language processing solutions.'),
(3, 4, 350.00, 'Business data analytics service.'),
(4, 3, 550.00, 'Image recognition application development.'),
(5, 7, 700.00, 'Custom generative AI solutions.'),
(6, 5, 300.00, 'AI-powered business automation.'),
(7, 6, 450.00, 'Language processing applications.'),
(8, 5, 400.00, 'Automated business workflows.'),
(9, 2, 750.00, 'Deep learning and machine learning models.'),
(10, 4, 320.00, 'Data analysis and reporting.');

SELECT * FROM FreelancerServices;

INSERT INTO Projects
    (ClientID, ProjectTitle, ProjectDescription, Budget,
     StartDate, Deadline, ProjectStatus)
VALUES
(1, 'AI Customer Support Chatbot', 'Develop an AI chatbot for customer support.', 1500.00, '2026-12-10', '2027-01-10', 'Open'),
(2, 'Sales Prediction System', 'Build a machine learning sales prediction system.', 2000.00, '2026-12-12', '2027-02-01', 'Open'),
(3, 'Image Recognition Application', 'Create an application to identify objects in images.', 1800.00, '2026-12-15', '2027-01-30', 'Open'),
(4, 'Business Data Analytics', 'Analyse business data and prepare reports.', 1200.00, '2026-12-20', '2027-01-20', 'Open'),
(5, 'AI Workflow Automation', 'Automate repetitive business processes using AI.', 2500.00, '2026-12-22', '2027-02-15', 'Open'),
(6, 'Language Translation Tool', 'Develop an AI-powered language translation tool.', 1700.00, '2026-12-25', '2027-02-05', 'Open'),
(7, 'Generative AI Content Tool', 'Create an application for AI-generated content.', 2200.00, '2027-01-05', '2027-02-20', 'Open'),
(8, 'Speech Recognition System', 'Build a system that converts speech into text.', 1600.00, '2027-01-10', '2027-02-10', 'Open'),
(9, 'Deep Learning Application', 'Develop a deep learning solution for business.', 2800.00, '2027-01-15', '2027-03-01', 'Open'),
(10, 'Predictive Analytics Dashboard', 'Create a dashboard for predictive business analytics.', 1900.00, '2027-01-20', '2027-02-28', 'Open');

 SELECT * FROM Projects;

 
INSERT INTO ProjectRequirements
    (ProjectID, SkillID, RequirementDetails, IsMandatory)
VALUES
(1, 7, 'Experience in AI chatbot development.', 1),
(2, 1, 'Knowledge of machine learning algorithms.', 1),
(3, 4, 'Experience in computer vision and image recognition.', 1),
(4, 6, 'Strong data analysis skills.', 1),
(5, 8, 'Knowledge of AI automation and robotics.', 0),
(6, 3, 'Experience in natural language processing.', 1),
(7, 5, 'Knowledge of generative AI technologies.', 1),
(8, 9, 'Experience in speech recognition.', 1),
(9, 2, 'Knowledge of deep learning models.', 1),
(10, 10, 'Experience in predictive analytics.', 1);

SELECT * FROM ProjectRequirements;


INSERT INTO Proposals
    (ProjectID, FreelancerID, ProposedAmount,
     ProposalDescription, EstimatedDuration, ProposalStatus)
VALUES
(1, 2, 1450.00, 'I can develop a reliable AI customer support chatbot.', 20, 'Accepted'),
(2, 3, 1900.00, 'I can build a machine learning sales prediction system.', 30, 'Accepted'),
(3, 4, 1750.00, 'I can develop an accurate image recognition application.', 25, 'Accepted'),
(4, 3, 1100.00, 'I can analyse business data and prepare reports.', 15, 'Accepted'),
(5, 8, 2300.00, 'I can automate business workflows using AI.', 35, 'Accepted'),
(6, 7, 1650.00, 'I can develop a language translation solution.', 25, 'Accepted'),
(7, 5, 2100.00, 'I can build a generative AI content application.', 30, 'Accepted'),
(8, 2, 1550.00, 'I can create a speech recognition system.', 20, 'Accepted'),
(9, 9, 2700.00, 'I can develop a deep learning application.', 40, 'Accepted'),
(10, 10, 1850.00, 'I can build a predictive analytics dashboard.', 25, 'Accepted');

SELECT * FROM Proposals;

INSERT INTO Assignments
    (ProjectID, FreelancerID, ProposalID, AssignmentStatus)
VALUES
(1, 2, 1, 'Active'),
(2, 3, 2, 'Active'),
(3, 4, 3, 'Active'),
(4, 3, 4, 'Active'),
(5, 8, 5, 'Active'),
(6, 7, 6, 'Active'),
(7, 5, 7, 'Active'),
(8, 2, 8, 'Active'),
(9, 9, 9, 'Active'),
(10, 10, 10, 'Active');

SELECT * FROM Assignments;

INSERT INTO Payments
    (AssignmentID, Amount, PaymentMethod, PaymentStatus,
     TransactionReference)
VALUES
(1, 1450.00, 'Bank Transfer', 'Completed', 'TXN001'),
(2, 1900.00, 'Card', 'Completed', 'TXN002'),
(3, 1750.00, 'Bank Transfer', 'Pending', 'TXN003'),
(4, 1100.00, 'Card', 'Completed', 'TXN004'),
(5, 2300.00, 'Bank Transfer', 'Pending', 'TXN005'),
(6, 1650.00, 'Card', 'Completed', 'TXN006'),
(7, 2100.00, 'Bank Transfer', 'Completed', 'TXN007'),
(8, 1550.00, 'Card', 'Pending', 'TXN008'),
(9, 2700.00, 'Bank Transfer', 'Completed', 'TXN009'),
(10, 1850.00, 'Card', 'Pending', 'TXN010');

SELECT * FROM Payments;


INSERT INTO Reviews
    (AssignmentID, ReviewerUserID, RevieweeUserID,
     Rating, ReviewComment)
VALUES
(1, 6, 2, 5, 'Excellent chatbot development work.'),
(1, 2, 6, 5, 'The client provided clear requirements.'),
(2, 7, 3, 4, 'Very good machine learning solution.'),
(2, 3, 7, 5, 'Professional and cooperative client.'),
(3, 8, 4, 5, 'High quality image recognition application.'),
(3, 4, 8, 4, 'Good communication throughout the project.'),
(4, 19, 3, 4, 'Good data analysis and reporting.'),
(4, 3, 19, 5, 'A positive working experience.'),
(5, 20, 8, 5, 'Excellent automation solution.'),
(5, 8, 20, 5, 'Clear project expectations and communication.');

SELECT * FROM Reviews;
 
SELECT 'Users' AS TableName, COUNT(*) AS TotalRecords FROM Users
UNION ALL
SELECT 'Freelancers', COUNT(*) FROM Freelancers
UNION ALL
SELECT 'Clients', COUNT(*) FROM Clients
UNION ALL
SELECT 'AISkills', COUNT(*) FROM AISkills
UNION ALL
SELECT 'FreelancerSkills', COUNT(*) FROM FreelancerSkills
UNION ALL
SELECT 'AIServices', COUNT(*) FROM AIServices
UNION ALL
SELECT 'FreelancerServices', COUNT(*) FROM FreelancerServices
UNION ALL
SELECT 'Projects', COUNT(*) FROM Projects
UNION ALL
SELECT 'ProjectRequirements', COUNT(*) FROM ProjectRequirements
UNION ALL
SELECT 'Proposals', COUNT(*) FROM Proposals
UNION ALL
SELECT 'Assignments', COUNT(*) FROM Assignments
UNION ALL
SELECT 'Payments', COUNT(*) FROM Payments
UNION ALL
SELECT 'Reviews', COUNT(*) FROM Reviews;
