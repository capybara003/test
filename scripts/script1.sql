DECLARE @StartDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));
DECLARE @EndDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));

WHILE @StartDate <= @EndDate
BEGIN
    PRINT '? Processing ' + CONVERT(VARCHAR, @StartDate);

    -- Check if this day is already loaded
    IF NOT EXISTS (
        SELECT 1
        FROM dbo.All_Sentiment_Analysis_Materialized
        WHERE StartDate = @StartDate
    )
    BEGIN
        PRINT '?? Inserting data for ' + CONVERT(VARCHAR, @StartDate);

        INSERT INTO dbo.All_Sentiment_Analysis_Materialized (
            JobId,
            StartDate,
            MonitorId,
            Name,
            Sentiment,
            Value,
            Source
        )

        -- Twitter Sentiment
        SELECT     
            j.JobId,    
            j.StartDate,    
            m.MonitorId,     
            m.Name,    
            tp.Sentiment,     
            COUNT(DISTINCT tp.PostID) AS [Value],    
            'Twitter' AS [Source]    
        FROM     
            dbo.Monitors m    
            INNER JOIN dbo.DataSources ds ON m.MonitorId = ds.MonitorId    
            INNER JOIN dbo.Pages p ON ds.DataSourceId = p.DataSourceId    
            INNER JOIN dbo.Jobs j ON p.PageId = j.PageId    
            INNER JOIN dbo.Twitter_Posts_top_posts_comments tpc ON j.JobId = tpc.JobId    
            INNER JOIN dbo.Twitter_Posts_top_posts_comments_top_posts tp ON tpc.Id = tp.ParentId    
        WHERE j.StartDate = @StartDate
        GROUP BY     
            j.JobId,    
            j.StartDate,    
            m.MonitorId,     
            m.Name,    
            tp.Sentiment    

        UNION ALL    

        -- News and Blogs Sentiment
        SELECT      
            jb.JobId,      
            jb.StartDate,      
            mons.MonitorId,      
            mons.Name,      
            pie.name AS Sentiment,      
            pie.valsum AS [Value],    
            'News and Blogs' AS [Source]    
        FROM      
            dbo.Monitors mons    
            JOIN dbo.DataSources ds ON mons.MonitorId = ds.MonitorId    
            JOIN dbo.Pages pg ON ds.DataSourceId = pg.DataSourceId    
            JOIN dbo.Jobs jb ON jb.PageId = pg.PageId    
            LEFT JOIN (      
                SELECT     
                    sa.JobId,     
                    pie.name,     
                    SUM(pie.value) AS valsum    
                FROM dbo.NB_Engagements_sentiment_analysis sa    
                JOIN dbo.NB_Engagements_sentiment_analysis_sentiment_piechart pie    
                    ON pie.ParentId = sa.Id    
                GROUP BY sa.JobId, pie.name    
            ) AS pie ON pie.JobId = jb.JobId
        WHERE jb.StartDate = @StartDate;

        PRINT '? Inserted data for ' + CONVERT(VARCHAR, @StartDate);
    END
    ELSE
    BEGIN
        PRINT '? Skipped: data already exists for ' + CONVERT(VARCHAR, @StartDate);
    END

    SET @StartDate = DATEADD(DAY, 1, @StartDate);
END

