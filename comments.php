<?php
    $args = [
        'post__in' => [$post->ID],
        'number' => 5,
        'status' => 'approve',
    ];

    $mft_comments_query = new WP_Comment_Query($args);
    $comments = $mft_comments_query->comments;
    if ($comments) {
        foreach ($comments as $comment) {
            echo $comment -> comment_author;
            echo ':';
            echo '<br>';
            echo $comment -> comment_content;
            echo '<hr>';           
        }
    }
    comment_form(  );
?>