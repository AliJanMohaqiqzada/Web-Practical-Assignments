<?php
/*
Slide 76: Practical Lab 1 — Loop Practice
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
76
Print numbers 1–20 using while.
Print numbers 20–1 using for.
Print only even numbers.
Print only odd numbers.
Calculate the sum of numbers 1–100.

Slide 77: Practical Lab 2 — Multiplication Table
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
77
Create a variable for a number.
Generate its multiplication table from 1 to 10.
Use a for loop.
Render output in an HTML table.
Add headings and basic CSS.

Slide 78: Practical Lab 3 — foreach Student List
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
78
Create an array of at least five student names.
Use foreach to generate an unordered HTML list.
Add a sequence number.
Display the total number of students using count().

Slide 79: Practical Lab 4 — Functions
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
79
Create calculateTotal(price, quantity).
Create calculateDiscount(total, rate).
Create calculatePayable(total, discount).
Return values instead of printing inside calculation functions.
Display the final result in HTML.

Slide 80: Practical Lab 5 — Grade Function
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
80
Create getGrade(marks).
Return A/B/C/D/F or descriptive grades.
Create isPassed(marks).
Call both functions for multiple students using a loop.
Render a result table.

Slide 81: Practical Lab 6 — Scope Experiment
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
81
Create a global variable.
Attempt to access it directly inside a function.
Observe the problem.
Repeat using global.
Repeat by passing it as a parameter.
Explain which design is clearer and why.

Slide 82: Practical Lab 7 — Static Counter
CS.SE.0524 • Web Development II • Lecture 2 • Loops, Functions & Variable Scope
82
Create a function with a normal local counter.
Call it three times and observe behavior.
Change the counter to static.
Call it three times again.
Explain the difference.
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

$title="Lecture 02 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Loop Practice","Practical Lab 2 — Multiplication Table","Practical Lab 3 — foreach Student List","Practical Lab 4 — Functions","Practical Lab 5 — Grade Function","Practical Lab 6 — Scope Experiment","Practical Lab 7 — Static Counter"];

echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

lab(1);$i=1;while($i<=20)echo $i++.' ';echo '<br>';for($i=20;$i>=1;$i--)echo "$i ";echo '<br>';for($i=2;$i<=20;$i+=2)echo "$i ";echo '<br>';for($i=1;$i<=20;$i+=2)echo "$i ";$sum=0;for($i=1;$i<=100;$i++)$sum+=$i;show($sum);
lab(2);$number=5;$rows=[];for($i=1;$i<=10;$i++)$rows[]=['number'=>$number,'multiplier'=>$i,'result'=>$number*$i];table($rows);
lab(3);$names=['Ali','Ahmad','Sara','Maryam','Omar'];echo '<ul>';foreach($names as $i=>$name)echo '<li>'.($i+1).'. '.h($name).'</li>';echo '</ul>Total: '.count($names);
lab(4);function calculateTotal($price,$quantity){return $price*$quantity;}function calculateDiscount($total,$rate){return $total*$rate/100;}function calculatePayable($total,$discount){return $total-$discount;}$total=calculateTotal(100,3);$discount=calculateDiscount($total,10);show([$total,$discount,calculatePayable($total,$discount)]);
lab(5);function getGrade($m){return $m>=80?'A':($m>=70?'B':($m>=60?'C':($m>=50?'D':'F')));}function isPassed($m){return $m>=50;}$rows=[];foreach([95,75,65,55,45] as $i=>$m)$rows[]=['student'=>$names[$i],'marks'=>$m,'grade'=>getGrade($m),'passed'=>isPassed($m)?'Yes':'No'];table($rows);
lab(6);$globalValue=42;function direct(){return $globalValue??'Undefined in local scope';}function viaGlobal(){global $globalValue;return $globalValue;}function viaParameter($v){return $v;}show([direct(),viaGlobal(),viaParameter($globalValue)]);echo 'Parameters make dependencies explicit.';
lab(7);function localCounter(){$i=0;return ++$i;}function staticCounter(){static $i=0;return ++$i;}show([localCounter(),localCounter(),localCounter()]);show([staticCounter(),staticCounter(),staticCounter()]);echo 'Static retains its value between calls in the same request.';

echo "</html>";
