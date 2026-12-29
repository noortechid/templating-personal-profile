START TRANSACTION;

-- ==========================================
-- 1. RESET ALL DATA
-- ==========================================

DELETE FROM project_skills;
DELETE FROM achievements;
DELETE FROM experiences;
DELETE FROM social_links;
DELETE FROM projects;
DELETE FROM skills;
DELETE FROM profile;
DELETE FROM users;

-- ==========================================
-- 2. PROFILE
-- ==========================================

INSERT INTO profile (
    full_name,
    brand_name,
    headline,
    short_bio,
    about,
    photo_path,
    location,
    email,
    availability
) VALUES (
    'Muhammad Nur Alam',
    'NOOR',
    'Aspiring Software & AI Engineer',
    'Software Development & Digital Solutions.',
    'I am a software developer interested in building practical digital solutions through clean architecture, problem solving, and continuous learning.',
    'assets/img/profile.jpeg',
    'Yogyakarta, Indonesia',
    NULL,
    'Open to opportunities'
);

-- ==========================================
-- 3. SKILLS
-- ==========================================

INSERT INTO skills (name, category, icon, sort_order) VALUES
('PHP', 'Backend', 'php', 1),
('Laravel', 'Backend', 'laravel', 2),
('Native PHP MVC', 'Backend', 'code', 3),
('MariaDB', 'Backend', 'database', 4),
('SQL', 'Backend', 'database', 5),

('HTML', 'Frontend', 'html', 1),
('CSS', 'Frontend', 'css', 2),
('Tailwind CSS', 'Frontend', 'tailwindcss', 3),
('JavaScript', 'Frontend', 'javascript', 4),

('Linux', 'Tools', 'linux', 1),
('Git', 'Tools', 'git', 2),
('GitHub', 'Tools', 'github', 3),
('CLI', 'Tools', 'terminal', 4);

-- ==========================================
-- 4. PROJECTS
-- ==========================================

INSERT INTO projects (
    title,
    slug,
    description,
    thumbnail_path,
    demo_url,
    source_url,
    is_featured,
    status,
    sort_order
) VALUES
(
    'NOOR Market & Operations',
    'noor-market-operations',
    'A web-based management application built with native PHP MVC, PDO, MariaDB, and Tailwind CSS.',
    NULL,
    NULL,
    NULL,
    1,
    'published',
    1
),
(
    'ND Coffee',
    'nd-coffee',
    'A coffee shop point-of-sale and operations management application.',
    NULL,
    NULL,
    NULL,
    1,
    'published',
    2
);

-- ==========================================
-- 5. PROJECT SKILLS
-- ==========================================

INSERT INTO project_skills (project_id, skill_id)
SELECT p.id, s.id
FROM projects p
JOIN skills s
WHERE
    (
        p.slug = 'noor-market-operations'
        AND s.name IN (
            'PHP',
            'Native PHP MVC',
            'MariaDB',
            'SQL',
            'Tailwind CSS',
            'JavaScript'
        )
    )
    OR
    (
        p.slug = 'nd-coffee'
        AND s.name IN (
            'PHP',
            'Laravel',
            'MariaDB',
            'Tailwind CSS'
        )
    );

-- ==========================================
-- 6. EXPERIENCES
-- ==========================================

INSERT INTO experiences (
    position,
    organization,
    description,
    start_date,
    end_date,
    is_current,
    sort_order
) VALUES
(
    'Software Development Intern',
    'PT Lauwba Techno',
    'Working on web development projects and strengthening practical software engineering skills.',
    '2026-12-22',
    NULL,
    1,
    1
),
(
    'Software Engineering Student',
    'SMK Muhammadiyah Kretek',
    'Studying software engineering, web development, databases, and programming fundamentals.',
    '2024-01-01',
    NULL,
    0,
    2
);

-- ==========================================
-- 7. ACHIEVEMENTS
-- ==========================================

INSERT INTO achievements (
    title,
    issuer,
    description,
    certificate_path,
    achieved_at,
    sort_order
) VALUES
(
    '2nd Place — LKS Web Design',
    'LKS SMK DIY',
    'Ranked 2nd among private schools in DIY and 8th overall.',
    NULL,
    NULL,
    1
),
(
    '1st Place — Website UMKM',
    NULL,
    'First place in a website development competition for UMKM.',
    NULL,
    NULL,
    2
);

-- ==========================================
-- 8. SOCIAL LINKS
-- ==========================================

INSERT INTO social_links (
    platform,
    url,
    icon,
    is_visible,
    sort_order
) VALUES
(
    'GitHub',
    'https://github.com/noortechid',
    'github',
    1,
    1
),
(
    'LinkedIn',
    'https://linkedin.com/in/noortechid',
    'linkedin',
    1,
    2
);

COMMIT;
