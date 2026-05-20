USE job_tracker;

-- 密碼是 demo1234 (已 hash)
INSERT INTO users (username, email, password_hash) VALUES
('demo', 'demo@example.com', '$2y$10$Ot1V6EnVCrbSo3TtbCpT2.N0Xon6RWs/mwoaXefWHGISTrXV5n8cC');

INSERT INTO applications (user_id, company, position, applied_date, status, notes) VALUES
(1, 'Google', 'Data Analyst', '2026-05-01', 'Interview', 'First round done'),
(1, 'Meta', 'PM', '2026-05-05', 'Applied', 'Referral'),
(1, 'Apple', 'iOS Engineer', '2026-04-20', 'Rejected', '');
