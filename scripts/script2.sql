DECLARE @StartDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));
DECLARE @EndDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));

WHILE @StartDate <= @EndDate
BEGIN
    PRINT '? Inserting data for ' + CONVERT(VARCHAR, @StartDate);

    INSERT INTO dbo.Twitter_Posts_Details_Materialized (
        JobId,
        PostID,
        LikesCount,
        CommentsCount,
        RepostsCount,
        Country,
        City,
        UserName,
        UserScreenName,
        UserGender,
        UserProfileImage,
        StartDate,
        MonitorId,
        PostText,
        Rank_Interactions,
        LoadTimestamp
    )
    SELECT 
        j.JobId,
        tp.PostID,
        tp.LikesCount,
        tp.CommentsCount,
        tp.RepostsCount,
        tp.Country,
        tp.City,
        tp.UserName,
        tp.UserScreenName, 
        tp.UserGender,
        tp.UserProfileImage,
        j.StartDate,
        m.MonitorId,
        tp.PostText,
        NULL,  -- Rank_Interactions placeholder
        GETDATE()
    FROM dbo.Monitors m
    JOIN dbo.DataSources ds ON m.MonitorId = ds.MonitorId
    JOIN dbo.Pages p ON ds.DataSourceId = p.DataSourceId
    JOIN dbo.Jobs j ON p.PageId = j.PageId
    JOIN dbo.Twitter_Posts_top_posts_comments c ON j.JobId = c.JobId
    JOIN dbo.Twitter_Posts_top_posts_comments_top_posts tp ON c.Id = tp.ParentId
    WHERE j.StartDate = @StartDate
    AND NOT EXISTS (
        SELECT 1 FROM dbo.Twitter_Posts_Details_Materialized mat
        WHERE mat.PostID = tp.PostID
    );

    PRINT '? Inserted data for ' + CONVERT(VARCHAR, @StartDate);

    -- Update Rank_Interactions just for the day
    ;WITH Ranked AS (
        SELECT 
            PostID,
            RANK() OVER (
                PARTITION BY MonitorId
                ORDER BY LikesCount + CommentsCount + RepostsCount DESC
            ) AS Rank_Interactions
        FROM dbo.Twitter_Posts_Details_Materialized
        WHERE StartDate = @StartDate
    )
    UPDATE mat
    SET mat.Rank_Interactions = r.Rank_Interactions
    FROM dbo.Twitter_Posts_Details_Materialized mat
    JOIN Ranked r ON mat.PostID = r.PostID;

    PRINT '?? Finished with ' + CONVERT(VARCHAR, @StartDate);

    SET @StartDate = DATEADD(DAY, 1, @StartDate);
END

