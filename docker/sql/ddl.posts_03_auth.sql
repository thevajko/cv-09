ALTER TABLE `posts`
    ADD COLUMN `author` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL;

ALTER TABLE `likes`
    MODIFY COLUMN `liker` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL;

-- Existing likes were anonymous; retain their counts without assigning them to a user.
UPDATE `likes` SET `liker` = NULL WHERE `liker` = 'Anonym';

-- Orphan likes cannot belong to a post. Keep only the oldest duplicate attributed like.
DELETE FROM `likes` WHERE `post_id` IS NULL;
DELETE duplicate FROM `likes` AS duplicate
    INNER JOIN `likes` AS original
        ON duplicate.`post_id` = original.`post_id`
        AND duplicate.`liker` = original.`liker`
        AND duplicate.`id` > original.`id`;

ALTER TABLE `likes`
    MODIFY COLUMN `post_id` int(11) NOT NULL,
    ADD UNIQUE KEY `likes_post_liker_unique` (`post_id`, `liker`);
