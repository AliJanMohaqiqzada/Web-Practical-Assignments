<?php
/*
Slide 84: Practical Lab 1 — Simple Registration Form
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
84
Create fields for full name, email, age and semester.
Submit using POST.
Read values with $_POST.
Display the submitted values safely.
Use required HTML attributes.
Test empty and valid submissions.

Slide 85: Practical Lab 2 — GET Search Form
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
85
Create a search field named q.
Submit using GET.
Observe the query string in the browser.
Read q using $_GET.
Display 'You searched for ...'.
Test spaces and special characters.

Slide 86: Practical Lab 3 — GET Filters
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
86
Create category and sort controls.
Submit with GET.
Generate a URL such as products.php?category=books&sort=price.
Display selected filters.
Preserve selected values after submission.

Slide 87: Practical Lab 4 — Server-Side Validation
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
87
Validate name as required.
Validate email using FILTER_VALIDATE_EMAIL.
Validate age as integer.
Collect errors in an array.
Display all errors above the form.
Process data only when no errors remain.

Slide 88: Practical Lab 5 — Sticky Form
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
88
Start from the registration form.
After an invalid submission, preserve name and email.
Preserve the selected semester.
Encode values before inserting them into HTML.
Do not preserve a password field.

Slide 89: Practical Lab 6 — Same-Page Processing
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
89
Create one PHP file containing both form and processing logic.
Use REQUEST_METHOD to distinguish GET from POST.
Show the form initially.
Validate after POST.
Show a success message when valid.

Slide 90: Practical Lab 7 — Redirect
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
90
Create register.php and success.php.
Validate the form in register.php.
If valid, redirect to success.php.
Call exit after header().
Confirm refresh does not directly repeat the previous POST.

Slide 91: Practical Lab 8 — Checkbox Processing
CS.SE.0524 • Web Development II • Lecture 3 • Form Handling: GET, POST & URL
91
Create checkboxes for programming skills.
Use name='skills[]'.
Read the resulting array.
Use foreach to display selected skills.
Handle the case where no checkbox is selected.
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

$title="Lecture 03 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Simple Registration Form","Practical Lab 2 — GET Search Form","Practical Lab 3 — GET Filters","Practical Lab 4 — Server-Side Validation","Practical Lab 5 — Sticky Form","Practical Lab 6 — Same-Page Processing","Practical Lab 7 — Redirect","Practical Lab 8 — Checkbox Processing"];
$errors=[];$data=[];if($post&&str_starts_with($action,'reg')){foreach(['name','email','age','semester'] as $k)$data[$k]=val($_POST,$k);if($data['name']==='')$errors[]='Name required';if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL))$errors[]='Invalid email';if(!filter_var($data['age'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]))$errors[]='Invalid age';if(!in_array($data['semester'],array_map('strval',range(1,8)),true))$errors[]='Invalid semester';if(!$errors&&$action==='reg7')redirect('?success=1');}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

foreach([1,4,5,6,7] as $n){lab($n);if($n===7 && isset($_GET['success']))echo '<p>Registration successful (GET after redirect).</p>';if($post&&$action==="reg$n")show($errors?:$data);form("reg$n");foreach(['name','email','age','semester'] as $k)field($k,$action==="reg$n"?val($_POST,$k):'', $k==='email'?'email':($k==='age'?'number':'text'));if($n===5)field('password','','password');endform();}
lab(2);form('search','get');field('q',val($_GET,'q'));endform();if(isset($_GET['q']))echo 'You searched for '.h(val($_GET,'q'));
lab(3);form('filters','get');foreach(['category'=>['books','laptops'],'sort'=>['price','name']] as $k=>$opts){echo '<select name="'.$k.'">';foreach($opts as $v)echo '<option '.(val($_GET,$k)===$v?'selected':'').'>'.$v.'</option>';echo '</select>';}endform();show([val($_GET,'category'),val($_GET,'sort')]);
lab(8);form('skills');foreach(['PHP','MySQL','Python'] as $s)echo '<label><input type="checkbox" name="skills[]" value="'.$s.'">'.$s.'</label>';endform();if($action==='skills'){ $skills=is_array($_POST['skills']??null)?array_intersect(['PHP','MySQL','Python'],$_POST['skills']):[];foreach($skills as $s)echo h($s).' ';if(!$skills)echo 'No skills selected';}

echo "</html>";
