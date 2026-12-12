<?php
/*
Slide 73: Practical Lab 1 — Environment Setup
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
73
Install or open XAMPP/WAMP.
Start Apache.
Open http://localhost.
Locate the document root.
Create web2/Lecture1.
Create index.php.
Print 'Web Development II — Lecture 1'.

Slide 74: Practical Lab 2 — Student Profile
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
74
Create variables for student name, age, semester and department.
Display them inside an HTML page.
Use string concatenation.
Add simple CSS.
Change values and observe dynamic output.

Slide 75: Practical Lab 3 — Arithmetic
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
75
Create two numeric variables.
Calculate sum, difference, multiplication and division.
Calculate remainder using %.
Display each result with a clear label.

Slide 76: Practical Lab 4 — Grade Checker
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
76
Create a $marks variable.
Use if/elseif/else.
Display Excellent, Good, Passed or Failed.
Test boundary values such as 49, 50, 59, 60, 79 and 80.

Slide 77: Practical Lab 5 — Role Checker
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
77
Create a $role variable.
Use switch.
Support admin, teacher, student and guest.
Display a different dashboard message for each role.
Test an unknown role.

Slide 78: Practical Lab 6 — Simple Salary Decision
CS.SE.0524 • Web Development II • Lecture 1 • Dynamic Web Development & PHP Basics
78
Create salary and bonus variables.
If salary meets a chosen threshold, apply a bonus.
Calculate final salary.
Display original salary, bonus and final salary.
Test at least three values.
*/

function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function val($a,$k,$d=''): string { return is_string($a[$k]??null)?trim($a[$k]):$d; }
function show($v): void { echo '<pre>'.h(print_r($v,true)).'</pre>'; }
function lab($n): void { global $labs; echo '<h2>'.h($labs[$n-1]).'</h2>'; }
function field($n,$v='',$type='text'): void { echo '<label>'.h($n).' <input name="'.h($n).'" type="'.h($type).'" value="'.h($v).'"></label> '; }
function form($action,$method='post'): void { echo '<form method="'.h($method).'"><input type="hidden" name="action" value="'.h($action).'">'; if($method==='post') echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function endform($label='Submit'): void { echo '<button>'.h($label).'</button></form>'; }
function table($rows): void { if(!$rows){echo '<p>No matching records found.</p>';return;} echo '<table><tr>'; foreach(array_keys(reset($rows)) as $k) echo '<th>'.h($k).'</th>'; echo '</tr>'; foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.h($v).'</td>';echo '</tr>';}echo '</table>'; }
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$action=val($_POST,'action',val($_GET,'action'));
$post=($_SERVER['REQUEST_METHOD']??'GET')==='POST';
if($post && !hash_equals($_SESSION['csrf'],val($_POST,'csrf'))){http_response_code(403);exit('Invalid CSRF token');}
function redirect($query=''): void { header('Location: '.basename(__FILE__).$query, true, 303); exit; }

$title="Lecture 01 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Environment Setup","Practical Lab 2 — Student Profile","Practical Lab 3 — Arithmetic","Practical Lab 4 — Grade Checker","Practical Lab 5 — Role Checker","Practical Lab 6 — Simple Salary Decision"];

echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

lab(1); echo 'Web Development II — Lecture 1'; echo '<p>Start Apache in XAMPP; put this file in htdocs/web2/Lecture1 and open localhost.</p>';
lab(2); $name='Ahmad';$age=21;$semester=5;$department='Software Engineering'; echo '<p>Name: '.$name.'; Age: '.$age.'; Semester: '.$semester.'; Department: '.$department.'</p>';
lab(3); $a=20;$b=6;show(['sum'=>$a+$b,'difference'=>$a-$b,'product'=>$a*$b,'division'=>$a/$b,'remainder'=>$a%$b]);
lab(4); foreach([49,50,59,60,79,80] as $marks){if($marks>=80)$grade='Excellent';elseif($marks>=60)$grade='Good';elseif($marks>=50)$grade='Passed';else $grade='Failed';echo "$marks: $grade<br>";}
lab(5);foreach(['admin','teacher','student','guest','other'] as $role){switch($role){case 'admin':$msg='Admin dashboard';break;case 'teacher':$msg='Teacher dashboard';break;case 'student':$msg='Student dashboard';break;case 'guest':$msg='Guest dashboard';break;default:$msg='Unknown role';}echo "$role: $msg<br>";}
lab(6);foreach([10000,20000,30000] as $salary){$bonus=$salary>=20000?2000:0;show(['salary'=>$salary,'bonus'=>$bonus,'final'=>$salary+$bonus]);}

echo "</html>";
