<?php


//Question 1: Display all columns and all rows from the posts table
//Ans:

SELECT * FROM posts;

// Question 2) show the post titles along with the corresponding author’s name
//Ans:

SELECT posts.title, users.name AS author
FROM posts
INNER JOIN users ON posts.author_id = users.id;

//Question 3) Inserts a new row into the posts table with the "My new value for user 2" values for author_id = 2
//Ans:

INSERT INTO posts ('title','slag','body', 'author_id')
VALUES ("Fourth Post", 'fourth post',"This is a post" 2);

//Question 4) change the title of the post with id = 1 to 'Updated First Post'
//Ans:

UPDATE posts
SET title = 'Updated First Post'
WHERE id = 1;

//Question 5: Find the number of posts written by each author
//Ans:
SELECT users.name, COUNT(posts.id) AS total_posts
FROM users
LEFT JOIN posts ON users.id = posts.authors_id
GROUP BY users.id;

//Question 6: Display the newest posts first
//Ans:

SELECT * FROM posts
ORDER BY created_at DESC;

// Question 7: Display the newest two (02) posts
//Ans:

SELECT * FROM posts
ORDER BY created_at DESC
LIMIT 2;

//Question 8: Show only those posts that have comments
//Ans:

SELECT posts.title, comments.body AS comments
FROM posts
INNER JOIN comments ON posts.id = comments.posts_id;

//Question 9: Display multiple tags of a single post as comma-separated values
//Ans:

SELECT posts.title,
GROUP_CONCAT(tags.name) AS tags
FROM posts
INNER JOIN post_tags ON posts.id = post_tags.post_id
INNER JOIN tags ON post_tags.tag_id = tags.id
GROUP BY posts.id;

