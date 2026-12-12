CREATE TABLE IF NOT EXISTS jobs (
    id              TEXT PRIMARY KEY,
    url             TEXT NOT NULL,
    status          TEXT NOT NULL DEFAULT 'pending',
    ip_address      TEXT NOT NULL DEFAULT '0.0.0.0',
    created_at      TEXT NOT NULL DEFAULT (datetime('now')),
    started_at      TEXT,
    completed_at    TEXT,
    error_message   TEXT,
    total_fails     INTEGER DEFAULT 0,
    total_warns     INTEGER DEFAULT 0,
    total_passes    INTEGER DEFAULT 0,
    total_skips     INTEGER DEFAULT 0,
    duration_sec    REAL DEFAULT 0,
    report_json     TEXT
);

CREATE INDEX IF NOT EXISTS idx_jobs_status ON jobs(status);
CREATE INDEX IF NOT EXISTS idx_jobs_created ON jobs(created_at);

CREATE TABLE IF NOT EXISTS rate_limits (
    ip_address      TEXT NOT NULL,
    action          TEXT NOT NULL DEFAULT 'scan',
    count           INTEGER NOT NULL DEFAULT 1,
    window_start    TEXT NOT NULL,
    PRIMARY KEY (ip_address, action)
);
