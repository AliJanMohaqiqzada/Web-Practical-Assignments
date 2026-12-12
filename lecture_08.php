<?php
/*
Slide 67: Practical Lab 1 — Database Preparation
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
67
Create the students table.
Add primary key and AUTO_INCREMENT.
Add UNIQUE email constraint.
Insert three sample rows.
Verify the schema and records.

Slide 68: Practical Lab 2 — CREATE
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
68
Build create.php.
Create the registration form.
Process POST data.
Validate name, email and department.
Insert with a prepared statement.
Redirect to index.php.

Slide 69: Practical Lab 3 — READ
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
69
Build index.php.
Select all students.
Display an HTML table.
Escape output.
Add Edit and Delete actions.

Slide 70: Practical Lab 4 — Read One Record
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
70
Receive id from GET.
Validate the ID.
Prepare SELECT WHERE id = :id.
Handle 404 when no student exists.
Display the selected record.

Slide 71: Practical Lab 5 — UPDATE
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
71
Build edit.php and update.php.
Prefill the edit form.
Validate updated values.
Execute prepared UPDATE.
Redirect after success.

Slide 72: Practical Lab 6 — DELETE
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
72
Use a POST delete form.
Add browser confirmation.
Validate ID.
Execute prepared DELETE.
Redirect after deletion.
Discuss why CSRF tokens are needed.

Slide 73: Practical Lab 7 — Search
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
73
Create a GET search form.
Search by name or email.
Use LIKE with a prepared statement.
Display matching records.
Show a message when no records match.

Slide 74: Practical Lab 8 — Refactor with OOP
CS.SE.0524 • Web Development II • Week 8 • CRUD Application Development
74
Create Database class.
Create StudentRepository.
Move CRUD SQL into repository methods.
Keep request validation outside the repository.
Reuse the repository across pages.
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

$title="Lecture 08 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Database Preparation","Practical Lab 2 — CREATE","Practical Lab 3 — READ","Practical Lab 4 — Read One Record","Practical Lab 5 — UPDATE","Practical Lab 6 — DELETE","Practical Lab 7 — Search","Practical Lab 8 — Refactor with OOP"];
$pdo=null;$msg='';$rows=[];try{$pdo=setup(3);$repo=new StudentRepository($pdo); if($post&&in_array($action,['create','update','delete'],true)){if($action==='create'){$id=$repo->create(...studentData());$msg='Inserted ID: '.$id;}else{$id=filter_var(val($_POST,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id||!$repo->find($id)){http_response_code(404);throw new InvalidArgumentException('Student not found');}if($action==='update')$repo->update($id,...studentData());else $repo->delete($id);}if(true)redirect('?saved=1');}$rows=$repo->search(val($_GET,'q')); }catch(Throwable $e){$msg=safeError($e);}$selected=null;if($pdo&&isset($_GET['id'])){$id=filter_var(val($_GET,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);$selected=$id?$repo->find($id):null;if(!$selected)http_response_code(404);}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);echo h($msg);if($pdo)table($pdo->query('DESCRIBE lab_students')->fetchAll());lab(2);studentForm('create');if(isset($_GET['saved']))echo 'Saved successfully';lab(3);table($rows);foreach($rows as $r){echo '<a href="?id='.h($r['id']).'">View / Edit '.h($r['id']).'</a>';form('delete');echo '<input type="hidden" name="id" value="'.h($r['id']).'">';echo '<button onclick="return confirm(\'Delete this student?\')">Delete</button></form>';}lab(4);if($selected)show($selected);else if(isset($_GET['id']))echo 'Student not found';lab(5);if($selected)studentForm('update',$selected);lab(6);echo 'POST deletion above requires CSRF token and confirmation.';lab(7);form('search','get');field('q',val($_GET,'q'));endform();table($rows);lab(8);echo 'Repository handles SQL; studentData() validates outside the repository.';
echo "</html>";
