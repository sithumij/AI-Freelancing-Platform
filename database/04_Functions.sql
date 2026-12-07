CREATE FUNCTION dbo.fn_GetFreelancerAverageRating
(
    @FreelancerID INT
)
RETURNS DECIMAL(4,2)
AS
BEGIN
    DECLARE @AverageRating DECIMAL(4,2);

    SELECT @AverageRating =
        AVG(CAST(R.Rating AS DECIMAL(4,2)))
    FROM Reviews R
    INNER JOIN Assignments A
        ON R.AssignmentID = A.AssignmentID
    INNER JOIN Freelancers F
        ON A.FreelancerID = F.FreelancerID
    WHERE F.FreelancerID = @FreelancerID
      AND R.RevieweeUserID = F.UserID;

    RETURN @AverageRating;
END;

SELECT
    FreelancerID,
    dbo.fn_GetFreelancerAverageRating(FreelancerID)
        AS AverageRating
FROM Freelancers
ORDER BY FreelancerID;

CREATE FUNCTION dbo.fn_GetFreelancerCompletedPayments
(
    @FreelancerID INT
)
RETURNS DECIMAL(12,2)
AS
BEGIN
    DECLARE @TotalPayments DECIMAL(12,2);

    SELECT @TotalPayments = COALESCE(SUM(P.Amount), 0)
    FROM Payments P
    INNER JOIN Assignments A
        ON P.AssignmentID = A.AssignmentID
    WHERE A.FreelancerID = @FreelancerID
      AND P.PaymentStatus = 'Completed';

    RETURN @TotalPayments;
END;

