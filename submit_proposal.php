

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Proposal | SkillBridge AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="proposal-page">

        <div class="proposal-header">
            <h1>Submit Your Proposal</h1>
            <p>Show clients why you're the right freelancer for their project.</p>
        </div>

        <div class="proposal-form-card">

            <form method="POST">

                <div class="form-group">
                    <label for="project_id">Project ID</label>
                    <input type="number" id="project_id"
                           name="project_id"
                           placeholder="Enter project ID" required>
                </div>

                <div class="form-group">
                    <label for="amount">Proposed Amount ($)</label>
                    <input type="number" id="amount"
                           name="amount"
                           placeholder="Enter your price"
                           min="1" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="duration">Estimated Duration</label>
                    <input type="text" id="duration"
                           name="duration"
                           placeholder="Example: 2 weeks" required>
                </div>

                <div class="form-group">
                    <label for="description">Proposal Description</label>
                    <textarea id="description"
                              name="description"
                              placeholder="Explain your experience and how you will complete this project..."
                              required></textarea>
                </div>

                <button type="submit" name="submit">
                    Submit Proposal
                </button>

            </form>

        </div>
    </div>

</body>
</html>

