<?php
defined('ABSPATH') || exit;
// Each lesson has a title, explanation, prompt, code, accepted answer, hint, feedback and optional quiz choices.
$catalog=[
['Python Basics','python','Programming','Write your first program, store values and make decisions with Python.',[
['Hello, world!','Python uses print() to display a message. Put text inside quotes so Python knows where your message starts and ends.','Fill in the function name to display Hello, World!','___("Hello, World!")','print','Type the five-letter function name, without parentheses.','The console displays Hello, World! The quotes are part of the code, so they stay out of the output.'],
['Name a variable','A variable gives a value a name. Use = to store the value, then use that name without quotes to read it.','Display the value stored in acorns.',"acorns = 7\nprint(___)",'acorns','Copy the name from the left of the equals sign.','Python looks up acorns and prints 7.'],
['Add a reward','Use + to add numbers. Unlike text, numbers used for arithmetic do not need quotation marks.','Add 3 to your score using one operator.',"score = 12\nprint(score ___ 3)",'+','Use the addition sign.','You scored 15. Python calculates the sum before printing.'],
['Make a choice','An if statement runs the indented lines only when its condition is true. The >= operator means greater than or equal to.','Unlock the level at 10 points or more.',"score = 10\nif score ___ 10:\n    print(\"Unlocked\")",'>=','Include equality so a score of exactly 10 counts.','10 is equal to the minimum, so the program prints Unlocked.'],
['Pick from a list','Lists hold items in order, starting at position 0. Put the position inside square brackets.','Select the second item, pear.',"fruit = [\"apple\", \"pear\", \"plum\"]\nprint(fruit[___])",'1','The first item is at index 0.','Index 1 points to pear.'],
['Python checkpoint','Read the program from top to bottom. Each assignment replaces the previous value of the variable.','What does this program display?', "nuts = 2\nnuts = nuts + 3\nif nuts >= 5:\n    print(nuts)",'5','Work out the new value of nuts before the condition.','The addition sets nuts to 5. Five meets the threshold, so the print statement runs.',"2\n5\nNothing"]
]],
['JavaScript Essentials','javascript','Programming','Use variables, expressions and functions to bring a webpage to life.',[
['Your first log','The browser console shows messages from your program. The log method belongs to the console object, so you write console.log().','Complete the method name to display a greeting.','console.___("Hello!");','log','Use the method name after the dot in console.log().','The console displays Hello!'],
['Changing values','Use let for a variable you intend to change, and const for one you will never reassign.','Declare a variable that can change.',"___ lives = 3;\nlives = 2;",'let|var','Use the modern three-letter keyword for a changing value.','The variable starts at 3 and can be reassigned to 2.'],
['Join two strings','The + operator joins pieces of text, called strings. Spaces inside quotes count too.','Join the greeting and the name.',"const name = \"Sam\";\nconsole.log(\"Hi \" ___ name);",'+','Use the same sign used for addition.','The output is Hi Sam, with a space between the words.'],
['Return a value','A function groups instructions. The return keyword gives the result back to the code that called it.','Send the doubled number back to the caller.',"function double(n) {\n  ___ n * 2;\n}\nconsole.log(double(4));",'return','Use the keyword that sends a value out of a function.','The function receives 4, multiplies by 2 and returns 8.'],
['JavaScript checkpoint','When one side of + is text, JavaScript converts the other side to text and joins them.','Which value is printed?', "const score = \"4\";\nconsole.log(score + 2);",'42','Notice the quotes around 4.','The string 4 joins with 2 to form 42.',"6\n42\nAn error"]
]],
['HTML & CSS','html5','Web development','Build a small profile page with headings, links and custom colors.',[
['Add a heading','HTML uses matching tags to describe content. The main heading opens with <h1> and ends with </h1>.','Complete the closing tag of this main heading.','<h1>My profile</___>','h1','Match the opening tag, without the brackets.','Both tags now describe a level-one heading.'],
['Write a bio','A paragraph is a block of text. Place it between <p> and </p> tags.','Add the opening tag name for a paragraph.','<___>I build websites.</p>','p','Use the first letter of paragraph.','Your bio appears as a separate paragraph.'],
['Link to a project','An anchor element makes text clickable. Its href attribute gives the destination.','Add the attribute for the destination.','<a ___="/projects">My work</a>','href','Use the four-letter attribute that holds the URL.','Selecting My work now navigates to /projects.'],
['Pick a color','CSS changes how elements look. A selector names the element, and the color property sets its text color.','Set the heading text to blue using the named color.','h1 { color: ___; }','blue','Use the English name of the color.','Your h1 heading now has blue text.'],
['Web checkpoint','A selector applies styles to matching elements. The p selector targets paragraph tags.','Which text appears green?',"<style>p { color: green; }</style>\n<h1>Profile</h1>\n<p>Welcome</p>",'Welcome','Find the text between the p tags.','Only the paragraph matches p, so Welcome appears green.',"Profile\nWelcome\nBoth"]
]],
['SQL Fundamentals','sql','Data','Read tables and find the records you need with simple SQL queries.',[
['Select a column','A table contains rows and columns. SELECT names the columns you want, and FROM names the table.','Read the name column from the students table.','___ name FROM students;','SELECT|select','The query begins with the word for choosing columns.','The result contains one column with the name of each student.'],
['Read all columns','An asterisk is shorthand for every column in a table.','Return every column in books.','SELECT ___ FROM books;','*','Type the star symbol.','The result includes every column for every book.'],
['Filter rows','WHERE keeps rows that satisfy a condition. Use = to test equality in SQL.','Return only players at level 2.',"SELECT name FROM players\n___ level = 2;",'WHERE|where','Use the keyword that introduces a filter.','Only players whose level equals 2 appear.'],
['Order results','ORDER BY sorts rows. ASC lists low to high and DESC lists high to low.','Show the highest scores first.',"SELECT score FROM players\nORDER BY score ___;",'DESC|desc','Use the short form for descending order.','The highest score now appears at the top.'],
['SQL checkpoint','Imagine a table with three scores: 3, 5 and 8. A strict greater-than comparison excludes the boundary.','Which scores appear?', 'SELECT score FROM players WHERE score > 5;','8','Five is equal to the boundary.','Only 8 is greater than 5.',"3 and 5\n5 and 8\n8"]
]],
['Python Loops','python','Programming','Automate repeated tasks and count items in a list.',[
['Visit each item','A for loop visits each value in a collection. The variable after for holds the current value.','Complete the keyword that begins the loop.',"___ pet in [\"cat\", \"dog\"]:\n    print(pet)",'for','Use the three-letter loop keyword.','The loop prints cat first, then dog.'],
['Count repetitions','range(n) produces n integers from 0 up to n minus one.','Print exactly four stars.',"for i in range(___):\n    print(\"*\")",'4','Supply the number of repetitions.','The loop visits 0, 1, 2 and 3.'],
['Keep a total','An accumulator stores a running total. += adds a value and stores the new result.','Add each price to the total with one compound operator.',"total = 0\nfor price in [2, 3, 4]:\n    total ___ price",'+=','Combine plus and equals.','The running total changes from 0 to 2, then 5, then 9.'],
['Loops checkpoint','Trace each iteration of the loop and track the last value.','Which number appears last?', "for i in range(3):\n    print(i)",'2','Start at zero and count three values.','The loop prints 0, 1 and 2.',"1\n2\n3"]
]],
['CSS Layouts','css3','Web development','Arrange responsive rows and columns with Flexbox and Grid.',[
['Make a flex row','Flexbox arranges children along one axis. Set display to flex on their parent to start a row.','Turn the toolbar into a flex container.','.toolbar { display: ___; }','flex','Use the short name of Flexbox.','The toolbar children sit in a row by default.'],
['Add spacing','The gap property sets space between neighboring items in a flex or grid layout.','Add 12 pixels of space between items.',".toolbar {\n  display: flex;\n  ___: 12px;\n}",'gap','Use the three-letter spacing property.','Each pair of neighbors has 12 pixels of space.'],
['Split a grid','CSS Grid can control rows and columns. One fr unit takes one share of the available space.','Complete the rule for two equal columns.',".cards {\n  display: grid;\n  grid-template-columns: 1fr ___;\n}",'1fr','Match the size of the first column.','Each column gets half the available space.'],
['Layout checkpoint','A grid column list gives one size per column.','How many columns does this grid define?', '.box { grid-template-columns: 2fr 1fr 1fr; }','3','Count the entries rather than adding the numbers.','There are three entries. The first column is twice as wide as each of the others.',"2\n3\n4"]
]]
];
foreach($catalog as $i=>[$name,$art,$topic,$intro,$lessons]){
    $course=wp_insert_post(['post_title'=>$name,'post_type'=>'lm_course','post_status'=>'publish','menu_order'=>$i,
        'meta_input'=>['_lm_art'=>$art,'_lm_topic'=>$topic,'_lm_intro'=>$intro,'_lm_plus'=>$i>=4?'1':'']]);
    foreach($lessons as $n=>$lesson){
        $meta=['_lm_minutes'=>isset($lesson[7])?3:5];
        foreach(['intro','task','code','answer','hint','result','options'] as $j=>$key)$meta['_lm_'.$key]=$lesson[$j+1]??'';
        wp_insert_post(['post_type'=>'lm_lesson','post_title'=>$lesson[0],'post_status'=>'publish','menu_order'=>$n,'post_parent'=>$course,'meta_input'=>wp_slash($meta)]);
    }
}
