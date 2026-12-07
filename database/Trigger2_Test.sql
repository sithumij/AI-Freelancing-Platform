INSERT INTO Projects
    (ClientID, ProjectTitle, ProjectDescription, Budget,
     ProjectStatus)
VALUES
(1, 'Trigger Test Project',
 'Testing automatic project status update.',
 1000.00, 'Open');

INSERT INTO Proposals
    (ProjectID, FreelancerID, ProposedAmount,
     ProposalDescription, EstimatedDuration, ProposalStatus)
VALUES
(
    SCOPE_IDENTITY(),
    1,
    950.00,
    'Testing proposal acceptance trigger.',
    10,
    'Pending'
);

UPDATE Proposals
SET ProposalStatus = 'Accepted'
WHERE ProposalDescription =
    'Testing proposal acceptance trigger.';

SELECT
    P.ProjectID,
    P.ProjectTitle,
    P.ProjectStatus,
    PR.ProposalStatus
FROM Projects P
INNER JOIN Proposals PR
    ON P.ProjectID = PR.ProjectID
WHERE PR.ProposalDescription =
    'Testing proposal acceptance trigger.';