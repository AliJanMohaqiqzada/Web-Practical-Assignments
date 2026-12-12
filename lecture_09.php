<?php
/*
Slide 72: Practical Lab 1 — PHP Error Types
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
72
Create a syntax error and observe PHP output.
Create a warning/runtime problem.
Create a logical error.
Classify each problem.
Correct all three.

Slide 73: Practical Lab 2 — Error Reporting
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
73
Enable E_ALL.
Enable display_errors for development.
Trigger a controlled warning.
Disable display_errors.
Enable logging.
Compare developer and user experiences.

Slide 74: Practical Lab 3 — Exceptions
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
74
Write a function that rejects negative values.
Throw InvalidArgumentException.
Call the function inside try.
Catch the exception.
Display a safe message.

Slide 75: Practical Lab 4 — Custom Exception
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
75
Create DuplicateEmailException.
Simulate duplicate email registration.
Throw the custom exception.
Catch it separately.
Compare it with a general Exception catch.

Slide 76: Practical Lab 5 — PDO Exception Handling
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
76
Use the Week 8 CRUD application.
Intentionally use an invalid database/table name.
Catch PDOException.
Log the technical message.
Display a safe user message.
Restore the correct configuration.

Slide 77: Practical Lab 6 — Global Error Handling
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
77
Register set_exception_handler().
Log uncaught exceptions.
Return HTTP 500.
Display a generic error message.
Test with a deliberately thrown exception.

Slide 78: Practical Lab 7 — Contact Form
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
78
Create name, email, subject and message fields.
Validate all fields.
Apply length limits.
Display field-specific errors.
Prepare a safe email message.
Test without exposing technical mail errors.

Slide 79: Practical Lab 8 — CRUD Hardening
CS.SE.0524 • Web Development II • Week 9 • Error, Exception & Email Handling
79
Add try/catch to CRUD database operations.
Add 404 handling for missing records.
Add safe 500 responses.
Log unexpected exceptions.
Handle duplicate email gracefully.
Remove all var_dump() debugging output.
*/

class Database { public function connect(): PDO { $host=getenv('WEB2_DB_HOST')?:'127.0.0.1';$user=getenv('WEB2_DB_USER')?:'root';$pass=getenv('WEB2_DB_PASS')?:'';$opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];$p=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,$opts);$p->exec('CREATE DATABASE IF NOT EXISTS webdev2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');$p->exec('USE webdev2');return $p;}}
class StudentRepository {public function __construct(private PDO $pdo){}public function create($name,$email,$phone,$department){$s=$this->pdo->prepare('INSERT INTO lab_students(name,email,phone,department) VALUES(:name,:email,:phone,:department)');$s->execute(compact('name','email','phone','department'));return $this->pdo->lastInsertId();}public function find($id){$s=$this->pdo->prepare('SELECT * FROM lab_students WHERE id=?');$s->execute([$id]);return $s->fetch();}public function update($id,$name,$email,$phone,$department){$s=$this->pdo->prepare('UPDATE lab_students SET name=?,email=?,phone=?,department=? WHERE id=?');$s->execute([$name,$email,$phone,$department,$id]);}public function delete($id){$s=$this->pdo->prepare('DELETE FROM lab_students WHERE id=?');$s->execute([$id]);}public function search($q){$s=$this->pdo->prepare('SELECT * FROM lab_students WHERE name LIKE ? OR email LIKE ? ORDER BY id');$s->execute(["%$q%","%$q%"]);return $s->fetchAll();}}
function setup($n=5){$p=(new Database())->connect();$p->exec('CREATE TABLE IF NOT EXISTS lab_students(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,phone VARCHAR(30),department VARCHAR(50) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');$s=$p->prepare('INSERT IGNORE INTO lab_students(name,email,department) VALUES(?,?,?)');for($i=1;$i<=$n;$i++)$s->execute(['Student '.$i,"student$i@example.test",$i%2?'SE':'IT']);return $p;}
function studentData(){ $name=val($_POST,'name');$email=val($_POST,'email');$phone=val($_POST,'phone');$department=val($_POST,'department','SE');if(!$name||strlen($name)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150||strlen($phone)>30||!in_array($department,['SE','IT'],true))throw new InvalidArgumentException('Invalid name, email, phone or department');return [$name,$email,$phone,$department];}
function studentForm($action,$r=[]){form($action);foreach(['name','email','phone','department'] as $k)field($k,$r[$k]??($k==='department'?'SE':''));if(isset($r['id']))echo '<input type="hidden" name="id" value="'.h($r['id']).'">';endform();}
function safeError($e){error_log($e->getMessage());return $e instanceof InvalidArgumentException?$e->getMessage():($e instanceof PDOException&&($e->errorInfo[1]??0)==1062?'Email already exists':'Database operation failed. Check local MySQL configuration.');}
class DuplicateEmailException extends Exception{}function positive($n){if($n<0)throw new InvalidArgumentException('Negative value rejected');return $n;}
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

$title="Lecture 09 \u2014 Practical Labs";
$labs=["Practical Lab 1 — PHP Error Types","Practical Lab 2 — Error Reporting","Practical Lab 3 — Exceptions","Practical Lab 4 — Custom Exception","Practical Lab 5 — PDO Exception Handling","Practical Lab 6 — Global Error Handling","Practical Lab 7 — Contact Form","Practical Lab 8 — CRUD Hardening"];
set_exception_handler(function(Throwable $e){error_log($e->getMessage());http_response_code(500);echo 'Unexpected error occurred';});if($action==='uncaught')throw new RuntimeException('Deliberate test');$contact=[];if($post&&$action==='contact'){foreach(['name'=>100,'email'=>150,'subject'=>150,'message'=>2000] as $k=>$max){$v=val($_POST,$k);if(!$v||strlen($v)>$max||($k==='email'&&!filter_var($v,FILTER_VALIDATE_EMAIL))||($k==='subject'&&preg_match('/[\r\n]/',$v)))$contact[]='Invalid '.$k;}if(!$contact)$contact=['Prepared email (not sent)',val($_POST,'subject'),val($_POST,'message'),'Reply-To: '.val($_POST,'email')];}$pdo=null;$msg='';$rows=[];try{$pdo=setup(5);$repo=new StudentRepository($pdo); if($post&&in_array($action,['create','update','delete'],true)){if($action==='create'){$id=$repo->create(...studentData());$msg='Inserted ID: '.$id;}else{$id=filter_var(val($_POST,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id||!$repo->find($id)){http_response_code(404);throw new InvalidArgumentException('Student not found');}if($action==='update')$repo->update($id,...studentData());else $repo->delete($id);}if(false)redirect('?saved=1');}$rows=$repo->search(val($_GET,'q')); }catch(Throwable $e){$msg=safeError($e);}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);try{eval('echo "missing semicolon" echo "x";');}catch(ParseError $e){show('Syntax error: '.$e->getMessage());}echo 'Corrected syntax; logical error: 2+3 instead of 2*3; corrected result: '.(2*3);lab(2);error_reporting(E_ALL);ini_set('display_errors','1');trigger_error('Controlled development warning',E_USER_WARNING);ini_set('display_errors','0');ini_set('log_errors','1');trigger_error('Controlled production warning',E_USER_WARNING);echo 'Production warning logged, not displayed.';lab(3);try{positive(-5);}catch(InvalidArgumentException $e){show($e->getMessage());}lab(4);try{throw new DuplicateEmailException('Email already registered');}catch(DuplicateEmailException $e){show($e->getMessage());}catch(Exception $e){show('General exception');}lab(5);if($pdo)try{$pdo->query('SELECT * FROM nonexistent_lab_table');}catch(PDOException $e){echo h(safeError($e));}lab(6);echo '<a href="?action=uncaught">Test global handler (HTTP 500)</a>';lab(7);form('contact');foreach(['name','email','subject','message'] as $k)field($k,val($_POST,$k));endform();if($action==='contact')show($contact);lab(8);echo h($msg);studentForm('create');table($rows);foreach($rows as $r){studentForm('update',$r);form('delete');field('id',$r['id'],'number');endform('Delete');}
echo "</html>";
