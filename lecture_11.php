<?php
/*
Slide 72: Practical Lab 1 — Pagination Mathematics
CS.SE.0524 • Web Development II • Week 11 • Pagination
72
Use 103 records and page size 10.
Calculate total pages.
Calculate offsets for pages 1, 2, 5 and 11.
Identify how many rows appear on the final page.

Slide 73: Practical Lab 2 — LIMIT/OFFSET
CS.SE.0524 • Web Development II • Week 11 • Pagination
73
Insert at least 30 sample students.
Run LIMIT 10.
Run LIMIT 10 OFFSET 10.
Run LIMIT 10 OFFSET 20.
Compare returned rows.

Slide 74: Practical Lab 3 — PHP Pagination
CS.SE.0524 • Web Development II • Week 11 • Pagination
74
Read page from $_GET.
Validate the page.
Count total students.
Calculate total pages and offset.
Retrieve the current page with PDO.
Display the results.

Slide 75: Practical Lab 4 — Previous/Next
CS.SE.0524 • Web Development II • Week 11 • Pagination
75
Add Previous button.
Add Next button.
Hide/disable Previous on page 1.
Hide/disable Next on last page.
Test boundary pages.

Slide 76: Practical Lab 5 — Numbered Pages
CS.SE.0524 • Web Development II • Week 11 • Pagination
76
Generate numbered links.
Highlight the current page.
Add First and Last links.
Replace all page numbers with a small page window when pages are numerous.

Slide 77: Practical Lab 6 — Search + Pagination
CS.SE.0524 • Web Development II • Week 11 • Pagination
77
Add a search field.
Count only matching records.
Paginate only matching records.
Preserve the search term in navigation links.
Test a search with zero results.

Slide 78: Practical Lab 7 — Sorting + Pagination
CS.SE.0524 • Web Development II • Week 11 • Pagination
78
Allow sorting by name and created date.
Whitelist sort fields.
Whitelist ASC/DESC.
Preserve sorting when changing pages.
Use a stable secondary order by id.

Slide 79: Practical Lab 8 — Secure CRUD Pagination
CS.SE.0524 • Web Development II • Week 11 • Pagination
79
Apply pagination to the Student CRUD system.
Keep authentication from Week 10.
Use prepared statements.
Validate all query parameters.
Preserve search/sort parameters.
Test invalid page and per-page values.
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

$title="Lecture 11 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Pagination Mathematics","Practical Lab 2 — LIMIT/OFFSET","Practical Lab 3 — PHP Pagination","Practical Lab 4 — Previous/Next","Practical Lab 5 — Numbered Pages","Practical Lab 6 — Search + Pagination","Practical Lab 7 — Sorting + Pagination","Practical Lab 8 — Secure CRUD Pagination"];
$q=substr(val($_GET,'q'),0,100);$department=val($_GET,'department');if(!in_array($department,['','SE','IT'],true))$department='';$sort=val($_GET,'sort','id');if(!in_array($sort,['id','name','created_at'],true))$sort='id';$direction=val($_GET,'direction','DESC');if(!in_array($direction,['ASC','DESC'],true))$direction='DESC';$per=(int)val($_GET,'per','10');if(!in_array($per,[5,10,20],true))$per=10;$page=max(1,(int)val($_GET,'page','1'));$total=0;$pages=1;$rows=[];$msg='';try{$pdo=setup(30);$term="%$q%";$where='(name LIKE ? OR email LIKE ? OR department LIKE ?)';$args=[$term,$term,$term];if($department!==''){$where.=' AND department=?';$args[]=$department;}$s=$pdo->prepare('SELECT COUNT(*) FROM lab_students WHERE '.$where);$s->execute($args);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/$per));$page=min($page,$pages);$offset=($page-1)*$per;$s=$pdo->prepare("SELECT * FROM lab_students WHERE $where ORDER BY $sort $direction,id $direction LIMIT ? OFFSET ?");foreach($args as $i=>$v)$s->bindValue($i+1,$v);$s->bindValue(count($args)+1,$per,PDO::PARAM_INT);$s->bindValue(count($args)+2,$offset,PDO::PARAM_INT);$s->execute();$rows=$s->fetchAll();}catch(Throwable $e){$msg=safeError($e);}function nav($p,$label){global $q,$department,$sort,$direction,$per;echo '<a href="?'.h(http_build_query(compact('q','department','sort','direction','per')+['page'=>$p])).'">'.h($label).'</a>';}function navigation(){global $page,$pages;nav(1,'First');if($page>1)nav($page-1,'Previous');for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++){if($i===$page)echo '<strong>'.$i.'</strong>';else nav($i,$i);}if($page<$pages)nav($page+1,'Next');nav($pages,'Last');}function searchForm(){global $q,$department,$sort,$direction,$per;form('search','get');field('q',$q);foreach(['department'=>['','SE','IT'],'sort'=>['id','name','created_at'],'direction'=>['ASC','DESC'],'per'=>['5','10','20']] as $k=>$opts){$v=(string)$$k;echo '<select name="'.$k.'">';foreach($opts as $o)echo '<option value="'.h($o).'" '.($v===$o?'selected':'').'>'.h($o===''?'All':$o).'</option>';echo '</select>';}endform('Search');echo '<a href="?">Clear Search</a>';}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);show(['pages'=>ceil(103/10),'offsets'=>array_map(fn($p)=>($p-1)*10,[1,2,5,11]),'last rows'=>3]);lab(2);if(isset($pdo))foreach([0,10,20] as $o){echo 'Offset '.$o;table($pdo->query('SELECT id,name FROM lab_students ORDER BY id LIMIT 10 OFFSET '.$o)->fetchAll());}lab(3);echo h($msg);searchForm();echo "$total records; page $page / $pages";table($rows);lab(4);if($page>1)nav($page-1,'Previous');if($page<$pages)nav($page+1,'Next');lab(5);navigation();lab(6);echo 'Search and count use identical WHERE conditions.';lab(7);echo 'Sort controls above use whitelisted fields and directions.';lab(8);if(!isset($_SESSION['user']))echo '<a href="lecture_10.php">Login to access CRUD</a>';else{echo '<a href="lecture_08.php">Student CRUD</a>';table($rows);}
echo "</html>";
