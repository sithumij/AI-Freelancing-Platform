USE SkillBridgeAI_DB;
GO

CREATE OR ALTER PROCEDURE dbo.sp_AddNewProject
    @ClientID INT,
    @ProjectTitle NVARCHAR(200),
    @ProjectDescription NVARCHAR(MAX),
    @Budget DECIMAL(12,2),
    @StartDate DATE,
    @Deadline DATE
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.Projects
    (
        ClientID,
        ProjectTitle,
        ProjectDescription,
        Budget,
        StartDate,
        Deadline
    )
    VALUES
    (
        @ClientID,
        @ProjectTitle,
        @ProjectDescription,
        @Budget,
        @StartDate,
        @Deadline
    );

    SELECT CAST(SCOPE_IDENTITY() AS INT) AS NewProjectID;
END;
GO

SELECT name
FROM sys.procedures
WHERE name = 'sp_AddNewProject';


CREATE OR ALTER PROCEDURE dbo.sp_UpdateProjectStatus
    @ProjectID INT,
    @NewStatus NVARCHAR(30)
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE Projects
    SET ProjectStatus = @NewStatus
    WHERE ProjectID = @ProjectID;

    SELECT *
    FROM Projects
    WHERE ProjectID = @ProjectID;
END;
GO
