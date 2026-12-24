-- Run this ONCE in phpMyAdmin (SQL tab) on your own database.

-- 1. A column for the uploaded image file name
ALTER TABLE Courses ADD ImageFile VARCHAR(255) NULL;

-- 2. Remove the duplicate levels (3 = Beginner, 4 = Intermediate).
--    Only rows that no course uses are deleted, so this is safe.
DELETE FROM Levels
WHERE LevelID IN (3, 4)
  AND LevelID NOT IN (SELECT LevelID FROM Courses);
