CREATE TRIGGER TR_UpdateProjectStatus
ON Assignments
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE Projects
    SET ProjectStatus = 'In Progress'
    WHERE ProjectID IN (
        SELECT ProjectID
        FROM inserted
    )
    AND ProjectStatus = 'Open';
END;


CREATE TRIGGER TR_UpdateProjectOnProposalAccepted
ON Proposals
AFTER UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE Projects
    SET ProjectStatus = 'In Progress'
    WHERE ProjectID IN (
        SELECT ProjectID
        FROM inserted
        WHERE ProposalStatus = 'Accepted'
    )
    AND ProjectStatus = 'Open';
END;

