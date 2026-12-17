USE portfolio_db;

IF OBJECT_ID(N'dbo.messages', N'U') IS NULL
    BEGIN
        CREATE TABLE dbo.messages (
            id         BIGINT        IDENTITY (1, 1) NOT NULL,
            name       VARCHAR (100) NOT NULL,
            email      VARCHAR (190) NOT NULL,
            subject    VARCHAR (150) NOT NULL,
            message    TEXT          NOT NULL,
            created_at DATETIME2     CONSTRAINT DF_messages_created_at DEFAULT SYSUTCDATETIME() NOT NULL,
            CONSTRAINT PK_messages PRIMARY KEY (id)
        );
        CREATE INDEX idx_messages_created_at
            ON dbo.messages(created_at);
    END