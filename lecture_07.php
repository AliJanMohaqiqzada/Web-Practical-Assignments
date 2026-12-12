<?php
/*
Slide 71: Practical Lab 1 — Create Database
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
71
Start MySQL/MariaDB.
Open phpMyAdmin or MySQL client.
Create database webdev2.
Use utf8mb4.
Create students table.
Inspect the table structure.

Slide 72: Practical Lab 2 — SQL INSERT
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
72
Insert at least five students using SQL.
Use different names and emails.
Verify records through phpMyAdmin.
Attempt a duplicate email and observe the UNIQUE constraint.

Slide 73: Practical Lab 3 — PDO Connection
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
73
Create a database.php file.
Build a PDO DSN.
Enable exception mode.
Connect to MySQL.
Display a safe success/failure message.

Slide 74: Practical Lab 4 — Registration Form
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
74
Create name, email and phone fields.
Submit with POST.
Trim input.
Validate required fields.
Validate email.
Display validation errors.

Slide 75: Practical Lab 5 — Prepared INSERT
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
75
Prepare an INSERT statement.
Use named placeholders.
Execute using validated form data.
Display a success message.
Verify the inserted record in MySQL.

Slide 76: Practical Lab 6 — Last Insert ID
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
76
Insert a student.
Call lastInsertId().
Display the generated ID.
Explain why the application may need this ID.

Slide 77: Practical Lab 7 — OOP Database Class
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
77
Create a Database class.
Add connect(): PDO.
Move connection logic into the class.
Create a StudentRepository.
Inject PDO through the constructor.
Add create() to the repository.

Slide 78: Practical Lab 8 — Security Review
CS.SE.0524 • Web Development II • Lecture 7 • PHP + MySQL Database Connection
78
Find an unsafe SQL concatenation example.
Rewrite it using a prepared statement.
Remove raw error output.
Identify where credentials should be stored.
Explain least privilege.
Test invalid and duplicate form data.
*/

class Database { public function connect(): PDO { $host=getenv('WEB2_DB_HOST')?:'127.0.0.1';$user=getenv('WEB2_DB_USER')?:'root';$pass=getenv('WEB2_DB_PASS')?:'';$opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];$p=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,$opts);$p->exec('CREATE DATABASE IF NOT EXISTS webdev2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');$p->exec('USE webdev2');return $p;}}
class StudentRepository {public function __construct(private PDO $pdo){}public function create($name,$email,$phone,$department){$s=$this->pdo->prepare('INSERT INTO lab_students(name,email,phone,department) VALUES(:name,:email,:phone,:department)');$s->execute(compact('name','email','phone','department'));return $this->pdo->lastInsertId();}public function find($id){$s=$this->pdo->prepare('SELECT * FROM lab_students WHERE id=?');$s->execute([$id]);return $s->fetch();}public function update($id,$name,$email,$phone,$department){$s=$this->pdo->prepare('UPDATE lab_students SET name=?,email=?,phone=?,department=? WHERE id=?');$s->execute([$name,$email,$phone,$department,$id]);}public function delete($id){$s=$this->pdo->prepare('DELETE FROM lab_students WHERE id=?');$s->execute([$id]);}public function search($q){$s=$this->pdo->prepare('SELECT * FROM lab_students WHERE name LIKE ? OR email LIKE ? ORDER BY id');$s->execute(["%$q%","%$q%"]);return $s->fetchAll();}}
function setup($n=5){$p=(new Database())->connect();$p->exec('CREATE TABLE IF NOT EXISTS lab_students(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,phone VARCHAR(30),department VARCHAR(50) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');$s=$p->prepare('INSERT IGNORE INTO lab_students(name,email,department) VALUES(?,?,?)');for($i=1;$i<=$n;$i++)$s->execute(['Student '.$i,"student$i@example.test",$i%2?'SE':'IT']);return $p;}
function studentData(){ $name=val($_POST,'name');$email=val($_POST,'email');$phone=val($_POST,'phone');$department=val($_POST,'department','SE');if(!$name||strlen($name)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150||strlen($phone)>30||!in_array($department,['SE','IT'],true))throw new InvalidArgumentException('Invalid name, email, phone or department');return [$name,$email,$phone,$department];}
function studentForm($action,$r=[]){form($action);foreach(['name','email','phone','department'] as $k)field($k,$r[$k]??($k==='department'?'SE':''));if(isset($r['id']))echo '<input type="hidden" name="id" value="'.h($r['id']).'">';endform();}
function safeError($e){error_log($e->getMessage());return $e instanceof InvalidArgumentException?$e->getMessage():($e instanceof PDOException&&($e->errorInfo[1]??0)==1062?'Email already exists':'Database operation failed. Check local MySQL configuration.');}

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

$title="Lecture 07 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Create Database","Practical Lab 2 — SQL INSERT","Practical Lab 3 — PDO Connection","Practical Lab 4 — Registration Form","Practical Lab 5 — Prepared INSERT","Practical Lab 6 — Last Insert ID","Practical Lab 7 — OOP Database Class","Practical Lab 8 — Security Review"];
$pdo=null;$msg='';$rows=[];try{$pdo=setup(5);$repo=new StudentRepository($pdo); if($post&&in_array($action,['create','update','delete'],true)){if($action==='create'){$id=$repo->create(...studentData());$msg='Inserted ID: '.$id;}else{$id=filter_var(val($_POST,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id||!$repo->find($id)){http_response_code(404);throw new InvalidArgumentException('Student not found');}if($action==='update')$repo->update($id,...studentData());else $repo->delete($id);}if(false)redirect('?saved=1');}$rows=$repo->search(val($_GET,'q')); }catch(Throwable $e){$msg=safeError($e);}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);echo 'Start MySQL and inspect webdev2.lab_students in phpMyAdmin.';if($pdo)table($pdo->query('DESCRIBE lab_students')->fetchAll());lab(2);table($rows);if($pdo){try{$repo->create('Duplicate','student1@example.test','','SE');}catch(PDOException $e){echo 'UNIQUE constraint rejected duplicate email.';}}lab(3);echo $pdo?'PDO connected successfully':h($msg);lab(4);studentForm('create');lab(5);echo h($msg);lab(6);echo h($msg).' — generated ID identifies the new row.';lab(7);echo 'Database::connect() and StudentRepository::create() are implemented above.';lab(8);echo 'Prepared statements replace raw SQL concatenation; use environment credentials and a least-privilege database account after setup.';
echo "</html>";
