DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`(
  `user_id`           CHAR(36)                  NOT NULL UNIQUE PRIMARY KEY,
  `fullname`          VARCHAR(255)              NOT NULL,
  `username`          VARCHAR(255)              NOT NULL UNIQUE,
  `email`             VARCHAR(255)              NOT NULL UNIQUE,
  `password`          VARCHAR(255)              NOT NULL,
  `status`            ENUM("active", "pending") NOT NULL DEFAULT "pending",
  `created_at`        TIMESTAMP                 NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP                 NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS `verify`;
CREATE TABLE `verify`(
  `user_id`             CHAR(36)      NOT NULL,
  `token`               CHAR(36)      NOT NULL UNIQUE,
  `expired_at`          TIMESTAMP     NOT NULL,
  `verify_type`         ENUM('email', 'password') NOT NULL,

  PRIMARY KEY (`user_id`, `verify_type`),

  CONSTRAINT `fk_verify_user`
        FOREIGN KEY (`user_id`) 
        REFERENCES `users`(`user_id`)
        ON DELETE CASCADE
);

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings`(
  `user_id`             CHAR(36)      NOT NULL UNIQUE,
  `notification_email`  BOOLEAN       NOT NULL DEFAULT true,

  CONSTRAINT `fk_settings_user`
        FOREIGN KEY (`user_id`) 
        REFERENCES `users`(`user_id`)
        ON DELETE CASCADE
);

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts`(
  `post_id`       INT           NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id`       CHAR(36)      NOT NULL,
  `picture_path`  VARCHAR(255)  UNIQUE,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT `fk_posts_user`
        FOREIGN KEY (`user_id`)
        REFERENCES users(`user_id`)
        ON DELETE CASCADE
);

DROP TABLE IF EXISTS `likes`;
CREATE TABLE `likes`(
  `post_id`      INT           NOT NULL UNIQUE,
  `user_id`      CHAR(36)      NOT NULL UNIQUE,
  PRIMARY KEY (`post_id`, `user_id`),

  CONSTRAINT `fk_likes_user`
      FOREIGN KEY (`user_id`)
      REFERENCES users(`user_id`)
      ON DELETE CASCADE,

  CONSTRAINT fk_likes_post 
      FOREIGN KEY (`post_id`)
      REFERENCES posts(`post_id`)
      ON DELETE CASCADE
);

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments`(
  `comment_id`   INT           NOT NULL AUTO_INCREMENT UNIQUE,
  `post_id`      INT           NOT NULL,
  `user_id`      CHAR(36)      NOT NULL,
  `comment`      TEXT          NOT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`, `user_id`, `comment_id`),

  CONSTRAINT `fk_comments_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `users`(`user_id`)
        ON DELETE CASCADE,
        
  CONSTRAINT `fk_comments_post`
      FOREIGN KEY (`post_id`)
      REFERENCES `posts`(`post_id`)
      ON DELETE CASCADE
);
