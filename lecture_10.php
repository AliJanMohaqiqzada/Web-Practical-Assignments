<?php
/*
Slide 76: Practical Lab 1 — Basic Session
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
76
Start a session.
Store name and department.
Open another page.
Read the same session values.
Update one value.
Remove one value.

Slide 77: Practical Lab 2 — Cookies
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
77
Create a language cookie.
Read it on another request.
Change the value.
Set an expiration time.
Delete the cookie.
Discuss Secure, HttpOnly and SameSite.

Slide 78: Practical Lab 3 — Users Table
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
78
Create the users table.
Add unique email.
Use VARCHAR(255) for password hash.
Add a role column.
Insert one test user using a properly generated password hash.

Slide 79: Practical Lab 4 — Registration
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
79
Create registration form.
Validate name/email/password.
Confirm password.
Hash with password_hash().
Insert using PDO prepared statement.
Handle duplicate email.

Slide 80: Practical Lab 5 — Login
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
80
Create login form.
Find user by email.
Verify password.
Regenerate session ID.
Store user identity in session.
Redirect to dashboard.
Use generic invalid-credential message.

Slide 81: Practical Lab 6 — Protected Dashboard
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
81
Create dashboard.php.
Require authenticated session.
Display logged-in user's name.
Redirect guests to login.
Add a logout link/form.

Slide 82: Practical Lab 7 — Logout & Timeout
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
82
Clear session data.
Destroy the session.
Redirect to login.
Implement a short inactivity timeout for testing.
Verify that expired sessions cannot access the dashboard.

Slide 83: Practical Lab 8 — Authorization & CSRF
CS.SE.0524 • Web Development II • Week 10 • Sessions, Cookies & Authentication
83
Add admin and user roles.
Protect one admin-only page.
Return HTTP 403 for unauthorized users.
Generate a CSRF token.
Protect one state-changing form.
Verify valid and invalid tokens.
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

$title="Lecture 10 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Basic Session","Practical Lab 2 — Cookies","Practical Lab 3 — Users Table","Practical Lab 4 — Registration","Practical Lab 5 — Login","Practical Lab 6 — Protected Dashboard","Practical Lab 7 — Logout & Timeout","Practical Lab 8 — Authorization & CSRF"];
$pdo=null;$msg='';try{$pdo=setup(5);$pdo->exec("CREATE TABLE IF NOT EXISTS lab_users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(150) UNIQUE,password VARCHAR(255),role VARCHAR(20) NOT NULL DEFAULT 'user')");$s=$pdo->prepare('INSERT IGNORE INTO lab_users(name,email,password,role) VALUES(?,?,?,?)');$s->execute(['Demo Admin','admin@example.test',password_hash('DemoPass123!',PASSWORD_DEFAULT),'admin']);}catch(Throwable $e){$msg=safeError($e);}if(isset($_SESSION['user'])&&time()-($_SESSION['last']??0)>120)unset($_SESSION['user'],$_SESSION['last']);if(isset($_SESSION['user']))$_SESSION['last']=time();if($post){try{switch($action){case 'store':$_SESSION['demo']=['name'=>'Ali','department'=>'SE'];break;case 'change':$_SESSION['demo']['name']='Ahmad';break;case 'remove':unset($_SESSION['demo']['department']);break;case 'cookie':case 'cookie_delete':$v=val($_POST,'language');setcookie('lab_language',$v,['expires'=>$action==='cookie'?time()+3600:time()-3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);redirect();case 'register':$n=val($_POST,'name');$e=val($_POST,'email');$p=val($_POST,'password');if(!$n||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($p)<8||$p!==val($_POST,'confirm'))throw new InvalidArgumentException('Invalid registration');$s=$pdo->prepare('INSERT INTO lab_users(name,email,password) VALUES(?,?,?)');$s->execute([$n,$e,password_hash($p,PASSWORD_DEFAULT)]);$msg='Registered';break;case 'login':$s=$pdo->prepare('SELECT * FROM lab_users WHERE email=?');$s->execute([val($_POST,'email')]);$u=$s->fetch();if(!$u||!password_verify(val($_POST,'password'),$u['password']))throw new InvalidArgumentException('Invalid email or password');session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];$_SESSION['last']=time();redirect('?action=dashboard');case 'logout':$_SESSION=[];if(ini_get('session.use_cookies')){$c=session_get_cookie_params();setcookie(session_name(),'',time()-3600,$c['path'],$c['domain'],$c['secure'],$c['httponly']);}session_destroy();redirect();case 'protected':if(!isset($_SESSION['user'])){http_response_code(403);exit('Forbidden');}$msg='Valid CSRF token';break;}}catch(Throwable $e){$msg=safeError($e);}}if(in_array($action,['dashboard','admin'],true)&&!isset($_SESSION['user']))redirect();if($action==='admin'&&$_SESSION['user']['role']!=='admin'){http_response_code(403);exit('Forbidden');}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);foreach(['store','change','remove'] as $a){form($a);endform($a);}show($_SESSION['demo']??[]);echo '<a href="?action=session">Read on another request</a>';lab(2);form('cookie');field('language','en');endform('Set / change');form('cookie_delete');endform('Delete cookie');show($_COOKIE['lab_language']??'No cookie');echo 'Secure = HTTPS; HttpOnly blocks JavaScript access; SameSite limits cross-site sending.';lab(3);echo h($msg);echo '<p>Local demo: admin@example.test / DemoPass123!</p>';lab(4);form('register');field('name');field('email','','email');field('password','','password');field('confirm','','password');endform();lab(5);form('login');field('email','','email');field('password','','password');endform('Login');lab(6);echo '<a href="?action=dashboard">Protected dashboard</a>';if(isset($_SESSION['user']))show($_SESSION['user']['name']);lab(7);form('logout');endform('Logout');echo 'Inactivity timeout: 120 seconds.';lab(8);echo '<a href="?action=admin">Admin-only page</a>';if(isset($_SESSION['user'])){form('protected');endform('CSRF-protected action');}echo h($msg);
echo "</html>";
