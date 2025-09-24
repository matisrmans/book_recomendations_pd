<?php
    class Review{
        private String $full_name;
        private String $book_title;
        private String $review_text;
        private String $rating;

        function __constructor($full_name,$book_title,$review_text,$rating){
            $this->full_name=$full_name;
            $this->book_title=$book_title;
            $this->review_text=$review_text;
            $this->rating=$rating;
        }



    }
?>