CREATE VIEW vw_FreelancerProfiles
AS
SELECT
    F.FreelancerID,
    U.FullName,
    U.Email,
    F.ProfessionalTitle,
    F.Bio,
    F.HourlyRate,
    F.ExperienceYears,
    F.PortfolioURL
FROM Freelancers F
INNER JOIN Users U
    ON F.UserID = U.UserID;

    
CREATE VIEW vw_ProjectDetails
AS
SELECT
    P.ProjectID,
    P.ProjectTitle,
    P.ProjectDescription,
    C.OrganizationName,
    P.Budget,
    P.StartDate,
    P.Deadline,
    P.ProjectStatus,
    P.CreatedAt
FROM Projects P
INNER JOIN Clients C
    ON P.ClientID = C.ClientID;
