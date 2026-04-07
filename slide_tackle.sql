-- ============================================================
-- SLIDE TACKLE — DATABASE SCHEMA
-- Compatible with MySQL 5.7+ / MariaDB 10.3+
-- Import via PHPMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS `slide_tackle` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `slide_tackle`;

-- ── ADMIN USERS ─────────────────────────────────────────────
CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin: admin@slidetackle.com / Admin@1234
INSERT INTO `admins` VALUES (1,'Admin','admin@slidetackle.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,NOW(),NOW());

-- ── SITE SETTINGS ───────────────────────────────────────────
CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL UNIQUE,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('site_name', 'Slide Tackle', NOW(), NOW()),
('tagline', 'Sports Marketing & Management Built for Sports Brands', NOW(), NOW()),
('hero_headline', 'Sports Marketing & Management Built for Sports Brands', NOW(), NOW()),
('hero_subtext', 'We help clubs, academies, leagues, and sports venues grow through content, strategy, partnerships, and execution.', NOW(), NOW()),
('whatsapp_number', '919999999999', NOW(), NOW()),
('email', 'hello@slidetackle.com', NOW(), NOW()),
('location', 'Bangalore, India', NOW(), NOW()),
('instagram_url', '#', NOW(), NOW()),
('facebook_url', '#', NOW(), NOW()),
('linkedin_url', '#', NOW(), NOW()),
('youtube_url', '#', NOW(), NOW()),
('stat_projects', '50+', NOW(), NOW()),
('stat_brands', '15+', NOW(), NOW()),
('stat_verticals', '7', NOW(), NOW()),
('stat_countries', '3+', NOW(), NOW()),
('about_headline', 'Built from Within the Game', NOW(), NOW()),
('about_intro', 'Slide Tackle was created to solve a clear gap in Indian sports ecosystem - the lack of structured marketing, branding, and operational support for clubs, academies, and sports businesses.', NOW(), NOW()),
('about_vision', 'A connected sports ecosystem where players, clubs, venues, and brands grow together through structured systems and professional execution.', NOW(), NOW()),
('footer_tagline', 'Helping sports clubs, academies, venues, and businesses grow through marketing, media, partnerships, and operational strategy.', NOW(), NOW()),
('meta_description', 'Slide Tackle - Sports Marketing & Management for clubs, academies, venues and leagues in India.', NOW(), NOW());

-- ── SERVICES ────────────────────────────────────────────────
CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `icon` varchar(10) DEFAULT '⚽',
  `short_desc` text DEFAULT NULL,
  `full_desc` text DEFAULT NULL,
  `for_whom` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_deliverables` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`title`,`slug`,`icon`,`short_desc`,`full_desc`,`for_whom`,`order`,`is_active`,`created_at`,`updated_at`) VALUES
('Sports Marketing & Campaigns','sports-marketing','📣','Strategy, content direction, and campaign execution for clubs, academies, and leagues.','We craft and execute campaigns that put your club, academy, or league in front of the right people — fans, sponsors, and partners. From concept to delivery, we own the whole journey.','Clubs, Academies, Leagues',1,1,NOW(),NOW()),
('Social Media Management','social-media','📱','End-to-end content & platform management across Instagram, YouTube, Facebook, and more.','We take over your social presence completely — monthly calendars, reels, match-day posts, captions, stories, and platform growth. Your audience stays engaged, and your numbers move.','Instagram, Facebook, X, LinkedIn, YouTube',2,1,NOW(),NOW()),
('Pitch Decks & Presentations','pitch-decks','📊','High-quality decks for sponsors, investors, and events that make an impression.','Your first impression with a sponsor or investor is your deck. We build high-quality, persuasive presentations that tell your story, show your value, and close the deal.','Clubs, Academies, Events',3,1,NOW(),NOW()),
('Sponsorship & Partnerships','sponsorship','🤝','Outreach strategy, proposal creation, and brand positioning for lasting partnerships.','We help you identify the right brands, build compelling outreach strategies, and position your sports property to attract sponsors who genuinely fit.','All Sports Entities',4,1,NOW(),NOW()),
('Venue Marketing & Operations','venue-marketing','🏟️','Booking growth, content, events & leagues for sports arenas and turfs.','We help sports venues and turfs grow their booking revenue, build loyal communities through events and leagues, and create content that keeps their audience coming back.','Sports Arenas, Turfs',5,1,NOW(),NOW()),
('Football Consulting & Events','football-consulting','⚽','League planning, tournament execution, and grassroots systems that actually work.','From planning a grassroots league to executing a national tournament, we provide end-to-end operational support that keeps things running smoothly on and off the pitch.','Clubs, Academies, Associations',6,1,NOW(),NOW()),
('International Tie-Ups','international','🌍','Exposure pathways and partnerships for clubs and academies going global.','We facilitate international partnerships, academy tie-ups, exchange programs, and exposure trips that help Indian sports entities build global connections.','Clubs, Academies',7,1,NOW(),NOW());

INSERT INTO `service_deliverables` (`service_id`,`title`,`description`,`order`) VALUES
(1,'Campaign Strategy','Goal-based campaign blueprint with clear KPIs and content direction.',1),
(1,'Content Direction','Visual and messaging framework to keep all content cohesive.',2),
(1,'Full Campaign Execution','End-to-end deployment across channels — from shoot day to analytics.',3),
(2,'Monthly Content Calendar','Pre-planned, structured calendar for consistent posting.',1),
(2,'Reels, Posts & Captions','Scroll-stopping visuals and copy crafted for each platform.',2),
(2,'Platform Growth Strategy','Community building, hashtag strategy, and engagement optimization.',3),
(3,'Sponsorship Decks','Professional decks that position your club or event for brand partnerships.',1),
(3,'Academy Presentations','Structured presentations for academies seeking investors or affiliations.',2),
(3,'Event Decks','Event-specific decks that showcase reach, audience, and sponsor benefits.',3),
(4,'Outreach Strategy','Research-backed outreach plan targeting the right brands and decision makers.',1),
(4,'Proposal Creation','Custom sponsorship proposals tailored to each brand you approach.',2),
(4,'Brand Positioning','Repositioning your sports property to attract higher-value partnerships.',3),
(5,'Booking Growth Strategy','Data-driven plan to increase court/turf bookings and reduce empty slots.',1),
(5,'Content & Community','Regular content and community events to build venue loyalty.',2),
(5,'Events & Leagues','In-house leagues and events that create recurring revenue streams.',3),
(6,'League Planning','End-to-end league structuring — format, fixtures, rules, and branding.',1),
(6,'Tournament Execution','On-ground operations for tournaments of all scales.',2),
(6,'Grassroots Systems','Playbooks and systems that make grassroots programs scalable.',3),
(7,'Academy Tie-Ups','Connections with international academies for affiliation and curriculum.',1),
(7,'Exchange Programs','Player exchange and coaching exchange programs.',2),
(7,'International Exposure Trips','Organized exposure trips for players and teams.',3);

-- ── PORTFOLIO / WORK ─────────────────────────────────────────
CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `badge` varchar(100) DEFAULT NULL,
  `badge_type` enum('primary','red') DEFAULT 'primary',
  `thumb_text` varchar(100) DEFAULT NULL,
  `thumb_image` varchar(255) DEFAULT NULL,
  `challenge` text DEFAULT NULL,
  `outcome` text DEFAULT NULL,
  `short_desc` text DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `project_tags` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `tag` varchar(100) NOT NULL,
  `order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`title`,`slug`,`badge`,`badge_type`,`thumb_text`,`challenge`,`outcome`,`short_desc`,`is_featured`,`order`,`is_active`,`created_at`,`updated_at`) VALUES
('William FC','william-fc','Club','primary','WILLIAM FC','The club needed a professional online presence, consistent content, and brand credibility to grow its fanbase and attract sponsors.','Professional brand presence, consistent content output, and improved social engagement that positioned the club as a credible football organization.','Full-scale club branding, social media management, and match-day content execution.',1,1,1,NOW(),NOW()),
('K3 Futsal Club','k3-futsal','National Club','primary','K3 FUTSAL','Need for visibility and structured branding during the National Futsal Club Championship 2024-25. The club was competing at national level but had minimal online presence.','Professional brand presence and tournament visibility that matched their national-level performance. Matchday content drove significant audience growth during the championship.','National Futsal Club Championship 2024-25 — visibility, branding, and matchday operations.',1,2,1,NOW(),NOW()),
('WSM Blue Cubs League','wsm-blue-cubs','League','red','WSM BLUE CUBS','Build a league from the ground up with proper structure, branding, and operations that could run consistently season after season.','A structured, well-branded league that attracted teams, sponsors, and consistent participation across multiple seasons.','End-to-end league management, content, and brand building for a growing grassroots league.',1,3,1,NOW(),NOW()),
('WSM Box Cricket League','wsm-box-cricket','League','red','WSM CRICKET','Create a structured, branded cricket league with strong operational backbone and social media presence.','Successfully ran multiple seasons with growing team participation and sponsor interest.','League structuring, social media, and event execution for a growing box cricket competition.',0,4,1,NOW(),NOW()),
('Unorthodox Sports Arena','unorthodox-arena','Venue','primary','UNORTHODOX','Build brand awareness and a loyal community around a new sports venue with limited initial visibility.','Consistent bookings growth, strong social following, and a loyal community of regular players.','Venue marketing, booking growth strategy, and content to build a loyal sports community.',0,5,1,NOW(),NOW()),
('K3 Orchids Sports Arena','k3-orchids','Venue','primary','K3 ORCHIDS','Multi-purpose sports facility needing structured marketing, events calendar, and operational support.','Established as a go-to venue with regular leagues, events, and strong local brand recognition.','End-to-end venue marketing, events strategy, and league operations for a multi-purpose sports facility.',0,6,1,NOW(),NOW()),
('RSL Champions League Goa','rsl-champions','Tournament','red','RSL GOA','Organize and market a multi-team football tournament with national-level visibility goals.','Successfully executed tournament with strong online coverage and participant engagement.','Tournament branding, social media, and on-ground operations for the RSL Champions League Goa.',0,7,1,NOW(),NOW()),
('William Sports Management','wsm','Management','primary','WSM','Establish William Sports Management as a credible sports management entity with professional branding and outreach.','Strong brand identity and multiple client acquisitions within the first year of operations.','Full branding, presentation design, and strategic positioning for a sports management firm.',0,8,1,NOW(),NOW());

INSERT INTO `project_tags` (`project_id`,`tag`,`order`) VALUES
(1,'Social Media',1),(1,'Content Strategy',2),(1,'Brand Identity',3),(1,'Campaign Execution',4),
(2,'Social Media',1),(2,'Content Strategy',2),(2,'Campaign Execution',3),(2,'Matchday Operations',4),(2,'Logistics',5),
(3,'League Planning',1),(3,'Brand Design',2),(3,'Social Media',3),(3,'Event Management',4),
(4,'League Structure',1),(4,'Social Media',2),(4,'Event Execution',3),
(5,'Venue Marketing',1),(5,'Content',2),(5,'Community Building',3),
(6,'Venue Marketing',1),(6,'Events',2),(6,'Leagues',3),
(7,'Tournament Branding',1),(7,'Social Media',2),(7,'Operations',3),
(8,'Branding',1),(8,'Pitch Decks',2),(8,'Strategy',3);

-- ── CLIENTS ──────────────────────────────────────────────────
CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `icon` varchar(10) DEFAULT '⚽',
  `category` enum('club','league','venue','international','academy') DEFAULT 'club',
  `logo_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` (`name`,`icon`,`category`,`order`,`is_active`,`created_at`,`updated_at`) VALUES
('William FC','⚽','club',1,1,NOW(),NOW()),
('K3 Futsal Club','🏃','club',2,1,NOW(),NOW()),
('William Sports Management','🏆','club',3,1,NOW(),NOW()),
('RSL Champions League','⚡','club',4,1,NOW(),NOW()),
('WSM Blue Cubs League','🥅','league',1,1,NOW(),NOW()),
('WSM Box Cricket League','🏏','league',2,1,NOW(),NOW()),
('RSL Champions League Goa','🌟','league',3,1,NOW(),NOW()),
('Unorthodox Sports Arena','🏟️','venue',1,1,NOW(),NOW()),
('K3 Orchids Sports Arena','🌸','venue',2,1,NOW(),NOW()),
('Uzbekistan Tie-Ups','🌍','international',1,1,NOW(),NOW());

-- ── TESTIMONIALS ─────────────────────────────────────────────
CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `content` text NOT NULL,
  `author` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`content`,`author`,`role`,`is_featured`,`is_active`,`order`,`created_at`,`updated_at`) VALUES
('Slide Tackle completely transformed how we show up online. Our match-day content started getting real traction and sponsors noticed us for the first time. The team understands football and it shows in every piece of content.','Club Director','William FC',1,1,1,NOW(),NOW()),
('The sponsorship deck they built us was leagues ahead of what we had before. We closed a partnership within two weeks of sending it out. Their understanding of how to position a sports brand is genuinely different.','Operations Head','K3 Futsal Club',1,1,2,NOW(),NOW()),
('Running a league is complex. Slide Tackle made it look easy — from fixtures to content to matchday ops. We finally have a league that looks as good as it plays.','League Coordinator','WSM Blue Cubs',0,1,3,NOW(),NOW()),
('Our venue bookings went up significantly after they took over our social media. The content brings in players who then become regulars. Very practical approach.','Arena Owner','Unorthodox Sports Arena',0,1,4,NOW(),NOW());

-- ── BLOG / INSIGHTS ──────────────────────────────────────────
CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL UNIQUE,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `category` varchar(100) DEFAULT 'General',
  `read_time` varchar(20) DEFAULT '5 min read',
  `icon` varchar(10) DEFAULT '📰',
  `featured_image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posts` (`title`,`slug`,`excerpt`,`content`,`category`,`read_time`,`icon`,`is_featured`,`is_active`,`order`,`created_at`,`updated_at`) VALUES
('How Football Clubs Can Attract Sponsors','how-football-clubs-can-attract-sponsors','Most clubs approach sponsorship with a generic proposal and a prayer. The clubs that consistently land sponsors do three things differently — they package their value clearly, target the right brands, and build relationships before they pitch.','<p>Most clubs approach sponsorship with a generic proposal and a prayer. The clubs that consistently land sponsors do three things differently — they package their value clearly, target the right brands, and build relationships before they pitch.</p><p>In this guide, we break down the exact framework we use with our clients to build sponsorship pipelines that actually convert.</p><h3>1. Define Your Value Clearly</h3><p>Before you approach any brand, you need to know exactly what you are offering. Audience reach, demographic data, match day footfall, social media metrics — these are the numbers that matter to sponsors.</p><h3>2. Target the Right Brands</h3><p>Not every brand is a fit for your club. Focus on brands that your audience already interacts with. Local businesses, sports equipment companies, and lifestyle brands are your starting points.</p><h3>3. Build Before You Pitch</h3><p>The best sponsorship conversations happen when there is already a relationship. Follow the brands you want to work with. Comment on their content. Introduce yourself before you send a proposal.</p>','Sports Business','8 min read','💰',1,1,1,NOW(),NOW()),
('Why Academies Need a Content Strategy','why-academies-need-content-strategy','An academy with no content presence is invisible to parents, players, and sponsors. Here is how to fix that without a big budget.','<p>An academy with no content presence is invisible to parents, players, and sponsors. Here is how to fix that without a big budget.</p><p>Content is not optional for sports academies anymore. It is how you build trust with parents, attract talented players, and position yourself as a serious football organization.</p><h3>What Content Works for Academies</h3><p>Training footage, player progress stories, coach introductions, and match highlights are the core content pillars for any academy. These are affordable to produce and highly effective.</p>','Social Media','5 min read','📱',0,1,2,NOW(),NOW()),
('How to Run a Profitable Sports Venue','how-to-run-a-profitable-sports-venue','Bookings alone will not sustain a sports venue. The venues that thrive build leagues, communities, and event revenue on top of their core operations.','<p>Bookings alone will not sustain a sports venue. The venues that thrive build leagues, communities, and event revenue on top of their core operations.</p><p>The most successful venues we have worked with have three revenue streams: bookings, leagues, and events. Each one feeds the other.</p><h3>Building Your League Infrastructure</h3><p>A weekly league at your venue creates predictable, recurring revenue and builds a loyal community of players who book your courts even outside league time.</p>','Venue Business','6 min read','🏟️',0,1,3,NOW(),NOW()),
('What Makes a Strong Sponsorship Deck','what-makes-a-strong-sponsorship-deck','We have reviewed hundreds of sponsorship decks. Here are the elements that separate the ones that get opened from the ones that get ignored.','<p>We have reviewed hundreds of sponsorship decks. Here are the elements that separate the ones that get opened from the ones that get ignored.</p><h3>The Cover Page</h3><p>Your cover page should communicate the opportunity in one sentence. Not your club history — the opportunity for the sponsor.</p><h3>The Numbers Page</h3><p>Reach, impressions, footfall, demographics. If you do not have hard numbers, use proxies. Something is always better than nothing.</p><h3>The Packages Page</h3><p>Offer three tiers. Always. It shifts the decision from yes or no to which one.</p>','Sponsorship','7 min read','📊',0,1,4,NOW(),NOW()),
('Grassroots Football Growth in India','grassroots-football-growth-india','The Indian grassroots football ecosystem is at an inflection point. Here is what clubs and academies need to do to be part of the growth story.','<p>The Indian grassroots football ecosystem is at an inflection point. ISL has created aspiration. The next wave of growth will come from organized grassroots infrastructure.</p><p>Clubs and academies that build proper systems now — branding, content, league infrastructure, and sponsorship pipelines — will be the ones that benefit most from the growth wave coming.</p>','Grassroots','9 min read','🌱',0,1,5,NOW(),NOW());

-- ── CONTACT ENQUIRIES ────────────────────────────────────────
CREATE TABLE `enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `service` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','in_progress','resolved','spam') DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── TEAM MEMBERS ─────────────────────────────────────────────
CREATE TABLE `team` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── WHY US POINTS ────────────────────────────────────────────
CREATE TABLE `why_us` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `why_us` (`title`,`description`,`order`,`is_active`,`created_at`,`updated_at`) VALUES
('Deep understanding of the football ecosystem','From grassroots to national-level clubs — we have worked across every level of the Indian football ecosystem.',1,1,NOW(),NOW()),
('End-to-end execution','Strategy, content creation, and delivery under one roof. No handoffs, no gaps.',2,1,NOW(),NOW()),
('Experience across grassroots, clubs, and venues','We know what works at every level because we have done it at every level.',3,1,NOW(),NOW()),
('Practical and researched approach','No fluff, just structured systems and real results backed by data and experience.',4,1,NOW(),NOW());

-- ── PROCESS STEPS ────────────────────────────────────────────
CREATE TABLE `process_steps` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `step_number` varchar(10) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `process_steps` (`step_number`,`title`,`description`,`order`,`is_active`,`created_at`,`updated_at`) VALUES
('01','Understand Your Objective','We start with a deep-dive into your goals, audience, and current position.',1,1,NOW(),NOW()),
('02','Build Strategy & Deliverables','We map out a clear plan with timelines, content direction, and KPIs.',2,1,NOW(),NOW()),
('03','Execute Across Platforms','From content creation to campaign deployment — we handle the heavy lifting.',3,1,NOW(),NOW()),
('04','Track & Optimize','We measure results, learn from data, and keep improving your growth trajectory.',4,1,NOW(),NOW());

-- ── PASSWORD RESETS ──────────────────────────────────────────
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  INDEX `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── SESSIONS ─────────────────────────────────────────────────
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `sessions_user_id_index` (`user_id`),
  INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DEFAULT ADMIN CREDENTIALS:
-- Email: admin@slidetackle.com
-- Password: Admin@1234
-- ============================================================
