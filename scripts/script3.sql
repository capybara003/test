DECLARE @StartDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));
DECLARE @EndDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));

WHILE @StartDate <= @EndDate
BEGIN
    PRINT '? Processing ' + CONVERT(VARCHAR, @StartDate);

    -- Check if data for this day already exists
    IF NOT EXISTS (
        SELECT 1
        FROM dbo.Twitter_Interactions_Materialized
        WHERE StartDate = @StartDate
    )
    BEGIN
        PRINT '?? Inserting data for ' + CONVERT(VARCHAR, @StartDate);

        INSERT INTO dbo.Twitter_Interactions_Materialized (
            JobId,
            PostID,
            StartDate,
            MonitorId,
            Name,
            InteractionType,
            InteractionValue
        )

        -- Likes
        SELECT  
            j.JobId,  
            tp.PostID,  
            j.StartDate,  
            m.MonitorId,  
            m.Name,  
            'Likes' AS InteractionType,  
            tp.LikesCount AS InteractionValue  
        FROM dbo.Monitors m  
        INNER JOIN dbo.DataSources ds ON m.MonitorId = ds.MonitorId  
        INNER JOIN dbo.Pages p ON ds.DataSourceId = p.DataSourceId  
        INNER JOIN dbo.Jobs j ON p.PageId = j.PageId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_Today tpc ON j.JobId = tpc.JobId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_top_posts_Today tp ON tpc.Id = tp.ParentId  
        WHERE j.StartDate = @StartDate

        UNION ALL  

        -- Comments
        SELECT  
            j.JobId,  
            tp.PostID,  
            j.StartDate,  
            m.MonitorId,  
            m.Name,  
            'Comments' AS InteractionType,  
            tp.CommentsCount AS InteractionValue  
        FROM dbo.Monitors m  
        INNER JOIN dbo.DataSources ds ON m.MonitorId = ds.MonitorId  
        INNER JOIN dbo.Pages p ON ds.DataSourceId = p.DataSourceId  
        INNER JOIN dbo.Jobs j ON p.PageId = j.PageId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_Today tpc ON j.JobId = tpc.JobId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_top_posts_Today tp ON tpc.Id = tp.ParentId  
        WHERE j.StartDate = @StartDate

        UNION ALL  

        -- Reposts
        SELECT  
            j.JobId,  
            tp.PostID,  
            j.StartDate,  
            m.MonitorId,  
            m.Name,  
            'Reposts' AS InteractionType,  
            tp.RepostsCount AS InteractionValue  
        FROM dbo.Monitors m  
        INNER JOIN dbo.DataSources ds ON m.MonitorId = ds.MonitorId  
        INNER JOIN dbo.Pages p ON ds.DataSourceId = p.DataSourceId  
        INNER JOIN dbo.Jobs j ON p.PageId = j.PageId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_Today tpc ON j.JobId = tpc.JobId  
        INNER JOIN dbo.Twitter_Posts_top_posts_comments_top_posts_Today tp ON tpc.Id = tp.ParentId  
        WHERE j.StartDate = @StartDate;

        PRINT '? Data inserted for ' + CONVERT(VARCHAR, @StartDate);
    END
    ELSE
    BEGIN
        PRINT '? Skipped: data already exists for ' + CONVERT(VARCHAR, @StartDate);
    END

    SET @StartDate = DATEADD(DAY, 1, @StartDate);
END

