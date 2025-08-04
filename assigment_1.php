<?php

/*Problem # 1: (50 marks)
Write a PHP function findLargestNumber that takes an array of integers and returns the maximum number in that array.*/

function findLargeNumber($arr)
{
    $max=$arr[0];

    for($i=0;$i<count($arr);$i++)
    {
        if($arr[$i]>$max)
        {
            $max=$arr[$i];
        }
    }
    return $max;
}
findLargeNumber([1,3,5,6,4,7]);
/* A word is defined as a sequence of characters (A–Z or a–z).
 Words are typically separated by spaces or punctuation. 

For example in this sentence “Hello, world! It is a beautiful day.”
 the words are:
Hello
world
it
a
beautiful
day
 You should remember for this when processing the text in the next two problems.

Problem # 2: (100 marks)
Write a function that reads book.txt and calculate the frequency of each word.
Write the results in a file named frequency.txt in following format:
hello: 100
You: 23
me: 88*/

function countFrequency()
{
   $filegetcontents = file_get_contents("book.txt");

   $filegetcontents=preg_replace("/[,_\/]/"," ",$filegetcontents);

   $word=preg_split("/\s+/",$filegetcontents );

   $word_counts=[];

   foreach($word as $words )
   {
    if(isset($wordCount[$word]))
        {
            $wordCount[$word]++;
        }
    else 
        {
            $wordCount[$word] = 1;
        }
    }
    foreach ($wordCount as $word => $count) 
    {
        echo "$word: $count\n";
    }
}

 countFrequency();

//3: Write a function that reads book.txt and find the longest word in that file.
//  Print that word using echo statement.


function countLargestWord()
{
    $filegetcontents = file_get_contents("text.txt");

    $words =preg_replace("/[,\s\/]/"," ",$filegetcontents);


    $longestWord=$word[0];
   


    for($i=0;$i<count($word);$i++)
    {
        if(strlen($word[$i])> strlen($longestWord))
        {
            $longestWord=$word[$i];
        }
    }
    
    echo $longestWord;

}
 countLargestWord();


/*
Problem # 4:
Download the attached grades.json. 
This file contains names and grades of each student.
Your task is to write a PHP script that:
Reads the contents of grades.json.
Counts how many students received each grade.
Writes these stats into a new file named stats.json.
A sample output is given below:
{
  "A+": 12,
  "A": 15,
  "B+": 18,
  "B": 10,
  "C": 14,
  "D": 12,
  "E": 11,
  "F": 8
}*/


?>
