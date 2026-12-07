SELECT ProjectID, ProjectTitle, ProjectStatus
FROM Projects
WHERE ProjectID = 1;

INSERT INTO Proposals
    (ProjectID, FreelancerID, ProposedAmount,
     ProposalDescription, EstimatedDuration, ProposalStatus)
VALUES
    (1, 1, 1400.00, 'Test proposal for trigger verification.', 15, 'Accepted');

INSERT INTO Assignments
    (ProjectID, FreelancerID, ProposalID, AssignmentStatus)
VALUES
    (1, 1, SCOPE_IDENTITY(), 'Active');

SELECT ProjectID, ProjectTitle, ProjectStatus
FROM Projects
WHERE ProjectID = 1;
