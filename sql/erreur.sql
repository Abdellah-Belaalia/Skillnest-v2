-- Jour 2 
USE skillnest_db;

-- 1. Double inscription (violation de UNIQUE uq_user_cours) -> ERROR 1062
INSERT INTO
    enrollments (user_id, cours_id)
VALUES
    (2, 1);
-- ERROR 1062 (23000) at line 5: Duplicate entry '2-1' for key 'enrollments.uq_user_cours'

-- 2. Progression > 100 (violation de CHECK) -> ERROR 3819
UPDATE enrollments
SET
    progression = 120
WHERE
    enroll_id = 1;
-- ERROR 3819 (HY000) at line 11: Check constraint 'enrollments_chk_1' is violated.

-- 3. Suppression d'un cours avec inscrits (violation de ON DELETE RESTRICT) -> ERROR 1451
DELETE FROM courses
WHERE
    cours_id = 1;
-- ERROR 1451 (23000) at line 18: Cannot delete or update a parent row: a foreign key constraint fails (`skillnest_db`.`enrollments`, CONSTRAINT `fk_enroll_cours` FOREIGN KEY (`cours_id`) REFERENCES `courses` (`cours_id`) ON DELETE RESTRICT)


