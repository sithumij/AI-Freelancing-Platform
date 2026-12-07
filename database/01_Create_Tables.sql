CREATE TABLE Users (
    UserID INT IDENTITY(1,1) PRIMARY KEY,
    FullName NVARCHAR(100) NOT NULL,
    Email NVARCHAR(150) NOT NULL UNIQUE,
    PasswordHash NVARCHAR(255) NOT NULL,
    UserRole NVARCHAR(20) NOT NULL,
    AccountStatus NVARCHAR(20) NOT NULL DEFAULT 'Active',
    CreatedAt DATETIME2 NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT CK_Users_UserRole
        CHECK (UserRole IN ('Freelancer', 'Client', 'Admin', 'Manager')),

    CONSTRAINT CK_Users_AccountStatus
        CHECK (AccountStatus IN ('Active', 'Inactive', 'Suspended'))
);


CREATE TABLE Freelancers (
    FreelancerID INT IDENTITY(1,1) PRIMARY KEY,
    UserID INT NOT NULL UNIQUE,
    ProfessionalTitle NVARCHAR(100) NOT NULL,
    Bio NVARCHAR(MAX),
    HourlyRate DECIMAL(10,2),
    ExperienceYears INT,
    PortfolioURL NVARCHAR(500),

    CONSTRAINT FK_Freelancers_Users
        FOREIGN KEY (UserID)
        REFERENCES Users(UserID),

    CONSTRAINT CK_Freelancers_HourlyRate
        CHECK (HourlyRate IS NULL OR HourlyRate >= 0),

    CONSTRAINT CK_Freelancers_ExperienceYears
        CHECK (ExperienceYears IS NULL OR ExperienceYears >= 0)
);


CREATE TABLE Clients (
    ClientID INT IDENTITY(1,1) PRIMARY KEY,
    UserID INT NOT NULL UNIQUE,
    OrganizationName NVARCHAR(150),
    ContactPerson NVARCHAR(100),
    Phone NVARCHAR(20),
    Address NVARCHAR(255),

    CONSTRAINT FK_Clients_Users
        FOREIGN KEY (UserID)
        REFERENCES Users(UserID)
);


CREATE TABLE AISkills (
    SkillID INT IDENTITY(1,1) PRIMARY KEY,
    SkillName NVARCHAR(100) NOT NULL UNIQUE,
    SkillCategory NVARCHAR(100),
    SkillDescription NVARCHAR(500)
);


CREATE TABLE FreelancerSkills (
    FreelancerSkillID INT IDENTITY(1,1) PRIMARY KEY,
    FreelancerID INT NOT NULL,
    SkillID INT NOT NULL,
    ProficiencyLevel NVARCHAR(30),
    YearsOfExperience INT,

    CONSTRAINT FK_FreelancerSkills_Freelancers
        FOREIGN KEY (FreelancerID)
        REFERENCES Freelancers(FreelancerID),

    CONSTRAINT FK_FreelancerSkills_AISkills
        FOREIGN KEY (SkillID)
        REFERENCES AISkills(SkillID),

    CONSTRAINT UQ_FreelancerSkills
        UNIQUE (FreelancerID, SkillID),

    CONSTRAINT CK_FreelancerSkills_Experience
        CHECK (YearsOfExperience IS NULL OR YearsOfExperience >= 0)
);


CREATE TABLE AIServices (
    ServiceID INT IDENTITY(1,1) PRIMARY KEY,
    ServiceName NVARCHAR(150) NOT NULL UNIQUE,
    ServiceCategory NVARCHAR(100),
    ServiceDescription NVARCHAR(500)
);


CREATE TABLE FreelancerServices (
    FreelancerServiceID INT IDENTITY(1,1) PRIMARY KEY,
    FreelancerID INT NOT NULL,
    ServiceID INT NOT NULL,
    ServicePrice DECIMAL(10,2),
    ServiceDetails NVARCHAR(500),

    CONSTRAINT FK_FreelancerServices_Freelancers
        FOREIGN KEY (FreelancerID)
        REFERENCES Freelancers(FreelancerID),

    CONSTRAINT FK_FreelancerServices_AIServices
        FOREIGN KEY (ServiceID)
        REFERENCES AIServices(ServiceID),

    CONSTRAINT UQ_FreelancerServices
        UNIQUE (FreelancerID, ServiceID),

    CONSTRAINT CK_FreelancerServices_Price
        CHECK (ServicePrice IS NULL OR ServicePrice >= 0)
);

CREATE TABLE Projects (
    ProjectID INT IDENTITY(1,1) PRIMARY KEY,
    ClientID INT NOT NULL,
    ProjectTitle NVARCHAR(200) NOT NULL,
    ProjectDescription NVARCHAR(MAX),
    Budget DECIMAL(12,2),
    StartDate DATE,
    Deadline DATE,
    ProjectStatus NVARCHAR(30) NOT NULL DEFAULT 'Open',
    CreatedAt DATETIME2 NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT FK_Projects_Clients
        FOREIGN KEY (ClientID)
        REFERENCES Clients(ClientID),

    CONSTRAINT CK_Projects_Budget
        CHECK (Budget IS NULL OR Budget >= 0),

    CONSTRAINT CK_Projects_Status
        CHECK (ProjectStatus IN
        ('Open', 'In Progress', 'Completed', 'Cancelled')),

    CONSTRAINT CK_Projects_Dates
        CHECK (Deadline IS NULL OR StartDate IS NULL
               OR Deadline >= StartDate)
);


CREATE TABLE ProjectRequirements (
    RequirementID INT IDENTITY(1,1) PRIMARY KEY,
    ProjectID INT NOT NULL,
    SkillID INT NOT NULL,
    RequirementDetails NVARCHAR(500),
    IsMandatory BIT NOT NULL DEFAULT 1,

    CONSTRAINT FK_ProjectRequirements_Projects
        FOREIGN KEY (ProjectID)
        REFERENCES Projects(ProjectID),

    CONSTRAINT FK_ProjectRequirements_AISkills
        FOREIGN KEY (SkillID)
        REFERENCES AISkills(SkillID),

    CONSTRAINT UQ_ProjectRequirements
        UNIQUE (ProjectID, SkillID)
);


CREATE TABLE Proposals (
    ProposalID INT IDENTITY(1,1) PRIMARY KEY,
    ProjectID INT NOT NULL,
    FreelancerID INT NOT NULL,
    ProposedAmount DECIMAL(12,2) NOT NULL,
    ProposalDescription NVARCHAR(MAX),
    EstimatedDuration INT,
    ProposalStatus NVARCHAR(20) NOT NULL DEFAULT 'Pending',
    SubmittedAt DATETIME2 NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT FK_Proposals_Projects
        FOREIGN KEY (ProjectID)
        REFERENCES Projects(ProjectID),

    CONSTRAINT FK_Proposals_Freelancers
        FOREIGN KEY (FreelancerID)
        REFERENCES Freelancers(FreelancerID),

    CONSTRAINT CK_Proposals_Amount
        CHECK (ProposedAmount >= 0),

    CONSTRAINT CK_Proposals_Duration
        CHECK (EstimatedDuration IS NULL OR EstimatedDuration > 0),

    CONSTRAINT CK_Proposals_Status
        CHECK (ProposalStatus IN
        ('Pending', 'Accepted', 'Rejected'))
);


CREATE TABLE Assignments (
    AssignmentID INT IDENTITY(1,1) PRIMARY KEY,
    ProjectID INT NOT NULL,
    FreelancerID INT NOT NULL,
    ProposalID INT NOT NULL UNIQUE,
    AssignedDate DATETIME2 NOT NULL DEFAULT SYSDATETIME(),
    AssignmentStatus NVARCHAR(20) NOT NULL DEFAULT 'Active',

    CONSTRAINT FK_Assignments_Projects
        FOREIGN KEY (ProjectID)
        REFERENCES Projects(ProjectID),

    CONSTRAINT FK_Assignments_Freelancers
        FOREIGN KEY (FreelancerID)
        REFERENCES Freelancers(FreelancerID),

    CONSTRAINT FK_Assignments_Proposals
        FOREIGN KEY (ProposalID)
        REFERENCES Proposals(ProposalID),

    CONSTRAINT CK_Assignments_Status
        CHECK (AssignmentStatus IN
        ('Active', 'Completed', 'Cancelled'))
);


CREATE TABLE Payments (
    PaymentID INT IDENTITY(1,1) PRIMARY KEY,
    AssignmentID INT NOT NULL,
    Amount DECIMAL(12,2) NOT NULL,
    PaymentDate DATETIME2 NOT NULL DEFAULT SYSDATETIME(),
    PaymentMethod NVARCHAR(50),
    PaymentStatus NVARCHAR(20) NOT NULL DEFAULT 'Pending',
    TransactionReference NVARCHAR(100),

    CONSTRAINT FK_Payments_Assignments
        FOREIGN KEY (AssignmentID)
        REFERENCES Assignments(AssignmentID),

    CONSTRAINT CK_Payments_Amount
        CHECK (Amount >= 0),

    CONSTRAINT CK_Payments_Status
        CHECK (PaymentStatus IN
        ('Pending', 'Completed', 'Failed'))
);


CREATE TABLE Reviews (
    ReviewID INT IDENTITY(1,1) PRIMARY KEY,
    AssignmentID INT NOT NULL,
    ReviewerUserID INT NOT NULL,
    RevieweeUserID INT NOT NULL,
    Rating INT NOT NULL,
    ReviewComment NVARCHAR(1000),
    ReviewDate DATETIME2 NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT FK_Reviews_Assignments
        FOREIGN KEY (AssignmentID)
        REFERENCES Assignments(AssignmentID),

    CONSTRAINT FK_Reviews_Reviewer
        FOREIGN KEY (ReviewerUserID)
        REFERENCES Users(UserID),

    CONSTRAINT FK_Reviews_Reviewee
        FOREIGN KEY (RevieweeUserID)
        REFERENCES Users(UserID),

    CONSTRAINT CK_Reviews_Rating
        CHECK (Rating BETWEEN 1 AND 5),

    CONSTRAINT CK_Reviews_DifferentUsers
        CHECK (ReviewerUserID <> RevieweeUserID),

    CONSTRAINT UQ_Reviews_Assignment_Reviewer
        UNIQUE (AssignmentID, ReviewerUserID)
);
