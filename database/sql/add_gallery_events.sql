-- Adds the 5 new gallery events. Skips any that already exist. Changes nothing else.
SET @top = (SELECT GREATEST(NOW(), COALESCE(MAX(created_at), NOW())) + INTERVAL 1 MINUTE FROM galleries);
SET @old = (SELECT COALESCE(MIN(created_at), '2026-12-15 08:32:02') FROM galleries WHERE gallery_type = 'Sawan');

INSERT INTO galleries (gallery_type, alt_text, description, image_path, created_at, updated_at)
SELECT 'Sports Day', 'Sports Day', 'Sports Day at Sudarshan Central School',
'["gallery/sports-day/sports-day-01.jpg","gallery/sports-day/sports-day-02.jpg","gallery/sports-day/sports-day-03.jpg","gallery/sports-day/sports-day-04.jpg","gallery/sports-day/sports-day-05.jpg","gallery/sports-day/sports-day-06.jpg","gallery/sports-day/sports-day-07.jpg","gallery/sports-day/sports-day-08.jpg","gallery/sports-day/sports-day-09.jpg","gallery/sports-day/sports-day-10.jpg","gallery/sports-day/sports-day-11.jpg","gallery/sports-day/sports-day-12.jpg","gallery/sports-day/sports-day-13.jpg","gallery/sports-day/sports-day-14.jpg","gallery/sports-day/sports-day-15.jpg","gallery/sports-day/sports-day-16.jpg","gallery/sports-day/sports-day-17.jpg","gallery/sports-day/sports-day-18.jpg","gallery/sports-day/sports-day-19.jpg","gallery/sports-day/sports-day-20.jpg","gallery/sports-day/sports-day-21.jpg","gallery/sports-day/sports-day-22.jpg","gallery/sports-day/sports-day-23.jpg"]',
@top, @top FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galleries WHERE gallery_type = 'Sports Day');

INSERT INTO galleries (gallery_type, alt_text, description, image_path, created_at, updated_at)
SELECT 'Chhath Puja', 'Chhath Puja Celebration', 'Chhath Puja Celebration at Sudarshan Central School',
'["gallery/chhath-puja/chhath-puja-01.jpg","gallery/chhath-puja/chhath-puja-02.jpg","gallery/chhath-puja/chhath-puja-03.jpg","gallery/chhath-puja/chhath-puja-04.jpg","gallery/chhath-puja/chhath-puja-05.jpg","gallery/chhath-puja/chhath-puja-06.jpg","gallery/chhath-puja/chhath-puja-07.jpg","gallery/chhath-puja/chhath-puja-08.jpg","gallery/chhath-puja/chhath-puja-09.jpg","gallery/chhath-puja/chhath-puja-10.jpg","gallery/chhath-puja/chhath-puja-11.jpg","gallery/chhath-puja/chhath-puja-12.jpg","gallery/chhath-puja/chhath-puja-13.jpg","gallery/chhath-puja/chhath-puja-14.jpg","gallery/chhath-puja/chhath-puja-15.jpg","gallery/chhath-puja/chhath-puja-16.jpg","gallery/chhath-puja/chhath-puja-17.jpg","gallery/chhath-puja/chhath-puja-18.jpg","gallery/chhath-puja/chhath-puja-19.jpg"]',
@old - INTERVAL 1 MINUTE, @old - INTERVAL 1 MINUTE FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galleries WHERE gallery_type = 'Chhath Puja');

INSERT INTO galleries (gallery_type, alt_text, description, image_path, created_at, updated_at)
SELECT 'Diwali', 'Diwali Celebration', 'Diwali Celebration at Sudarshan Central School',
'["gallery/diwali/diwali-01.jpg","gallery/diwali/diwali-02.jpg","gallery/diwali/diwali-03.jpg","gallery/diwali/diwali-04.jpg","gallery/diwali/diwali-05.jpg","gallery/diwali/diwali-06.jpg","gallery/diwali/diwali-07.jpg","gallery/diwali/diwali-08.jpg","gallery/diwali/diwali-09.jpg","gallery/diwali/diwali-10.jpg","gallery/diwali/diwali-11.jpg","gallery/diwali/diwali-12.jpg","gallery/diwali/diwali-13.jpg","gallery/diwali/diwali-14.jpg"]',
@old - INTERVAL 2 MINUTE, @old - INTERVAL 2 MINUTE FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galleries WHERE gallery_type = 'Diwali');

INSERT INTO galleries (gallery_type, alt_text, description, image_path, created_at, updated_at)
SELECT 'Soop Celebration', 'Soop Celebration', 'Soop Celebration at Sudarshan Central School',
'["gallery/soop/soop-01.jpg","gallery/soop/soop-02.jpg","gallery/soop/soop-03.jpg","gallery/soop/soop-04.jpg","gallery/soop/soop-05.jpg","gallery/soop/soop-06.jpg","gallery/soop/soop-07.jpg","gallery/soop/soop-08.jpg","gallery/soop/soop-09.jpg","gallery/soop/soop-10.jpg","gallery/soop/soop-11.jpg","gallery/soop/soop-12.jpg","gallery/soop/soop-13.jpg","gallery/soop/soop-14.jpg","gallery/soop/soop-15.jpg","gallery/soop/soop-16.jpg"]',
@old - INTERVAL 3 MINUTE, @old - INTERVAL 3 MINUTE FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galleries WHERE gallery_type = 'Soop Celebration');

INSERT INTO galleries (gallery_type, alt_text, description, image_path, created_at, updated_at)
SELECT 'Diya Celebration', 'Diya Celebration', 'Diya Celebration at Sudarshan Central School',
'["gallery/diya/diya-01.jpg","gallery/diya/diya-02.jpg","gallery/diya/diya-03.jpg","gallery/diya/diya-04.jpg","gallery/diya/diya-05.jpg","gallery/diya/diya-06.jpg","gallery/diya/diya-07.jpg","gallery/diya/diya-08.jpg","gallery/diya/diya-09.jpg"]',
@old - INTERVAL 4 MINUTE, @old - INTERVAL 4 MINUTE FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galleries WHERE gallery_type = 'Diya Celebration');
