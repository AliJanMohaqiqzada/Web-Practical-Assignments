<?php
/*
Slide 74: Practical Lab 1 — Basic Search Form
CS.SE.0524 • Web Development II • Week 12 • Search Engine
74
Create a GET search form.
Read q using PHP.
Trim the query.
Preserve it in the search field.
Display a safe search summary.

Slide 75: Practical Lab 2 — LIKE Search
CS.SE.0524 • Web Development II • Week 12 • Search Engine
75
Search students by name.
Use % wildcards.
Use PDO prepared statements.
Display matching rows.
Handle zero results.

Slide 76: Practical Lab 3 — Multi-Column Search
CS.SE.0524 • Web Development II • Week 12 • Search Engine
76
Search name, email and department.
Use OR conditions.
Escape all displayed values.
Test full and partial terms.
Test special characters.

Slide 77: Practical Lab 4 — Search Filters
CS.SE.0524 • Web Development II • Week 12 • Search Engine
77
Add a department dropdown.
Search text + department together.
Validate allowed department values.
Add a Clear Search link.
Preserve selected filter values.

Slide 78: Practical Lab 5 — Search + Pagination
CS.SE.0524 • Web Development II • Week 12 • Search Engine
78
Use the Week 11 pagination system.
Count matching records only.
Paginate matching rows.
Preserve q and department in page links.
Test first/last/empty result pages.

Slide 79: Practical Lab 6 — Full-Text Search
CS.SE.0524 • Web Development II • Week 12 • Search Engine
79
Create an articles table with title and body.
Insert sample articles.
Create a FULLTEXT index.
Search using MATCH() AGAINST().
Order results by relevance.

Slide 80: Practical Lab 7 — Boolean Full-Text
CS.SE.0524 • Web Development II • Week 12 • Search Engine
80
Test a required term with +.
Test an excluded term with -.
Test prefix matching with *.
Compare Boolean mode with Natural Language mode.
Record differences in results.

Slide 81: Practical Lab 8 — Secure Search Module
CS.SE.0524 • Web Development II • Week 12 • Search Engine
81
Use prepared statements.
Escape reflected search terms.
Whitelist sorting.
Validate filters.
Preserve pagination parameters.
Test SQL injection strings as harmless input.
Verify the query remains safe.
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

$title="Lecture 12 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Basic Search Form","Practical Lab 2 — LIKE Search","Practical Lab 3 — Multi-Column Search","Practical Lab 4 — Search Filters","Practical Lab 5 — Search + Pagination","Practical Lab 6 — Full-Text Search","Practical Lab 7 — Boolean Full-Text","Practical Lab 8 — Secure Search Module"];
$q=substr(val($_GET,'q'),0,100);$department=val($_GET,'department');if(!in_array($department,['','SE','IT'],true))$department='';$sort=val($_GET,'sort','id');if(!in_array($sort,['id','name','created_at'],true))$sort='id';$direction=val($_GET,'direction','DESC');if(!in_array($direction,['ASC','DESC'],true))$direction='DESC';$per=(int)val($_GET,'per','10');if(!in_array($per,[5,10,20],true))$per=10;$page=max(1,(int)val($_GET,'page','1'));$total=0;$pages=1;$rows=[];$msg='';try{$pdo=setup(30);$term="%$q%";$where='(name LIKE ? OR email LIKE ? OR department LIKE ?)';$args=[$term,$term,$term];if($department!==''){$where.=' AND department=?';$args[]=$department;}$s=$pdo->prepare('SELECT COUNT(*) FROM lab_students WHERE '.$where);$s->execute($args);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/$per));$page=min($page,$pages);$offset=($page-1)*$per;$s=$pdo->prepare("SELECT * FROM lab_students WHERE $where ORDER BY $sort $direction,id $direction LIMIT ? OFFSET ?");foreach($args as $i=>$v)$s->bindValue($i+1,$v);$s->bindValue(count($args)+1,$per,PDO::PARAM_INT);$s->bindValue(count($args)+2,$offset,PDO::PARAM_INT);$s->execute();$rows=$s->fetchAll();}catch(Throwable $e){$msg=safeError($e);}function nav($p,$label){global $q,$department,$sort,$direction,$per;echo '<a href="?'.h(http_build_query(compact('q','department','sort','direction','per')+['page'=>$p])).'">'.h($label).'</a>';}function navigation(){global $page,$pages;nav(1,'First');if($page>1)nav($page-1,'Previous');for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++){if($i===$page)echo '<strong>'.$i.'</strong>';else nav($i,$i);}if($page<$pages)nav($page+1,'Next');nav($pages,'Last');}function searchForm(){global $q,$department,$sort,$direction,$per;form('search','get');field('q',$q);foreach(['department'=>['','SE','IT'],'sort'=>['id','name','created_at'],'direction'=>['ASC','DESC'],'per'=>['5','10','20']] as $k=>$opts){$v=(string)$$k;echo '<select name="'.$k.'">';foreach($opts as $o)echo '<option value="'.h($o).'" '.($v===$o?'selected':'').'>'.h($o===''?'All':$o).'</option>';echo '</select>';}endform('Search');echo '<a href="?">Clear Search</a>';}
echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';
lab(1);searchForm();echo 'You searched for '.h($q);lab(2);if(isset($pdo)){$s=$pdo->prepare('SELECT * FROM lab_students WHERE name LIKE ?');$s->execute(["%$q%"]);table($s->fetchAll());}lab(3);table($rows);lab(4);echo 'Department filter and Clear Search are above.';lab(5);echo "$total matching records";navigation();lab(6);form('articles','get');field('article',val($_GET,'article','php mysql'));endform();if(isset($pdo))try{$pdo->exec('CREATE TABLE IF NOT EXISTS lab_articles(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200),body TEXT,FULLTEXT INDEX ft_title_body(title,body))');if(!$pdo->query('SELECT COUNT(*) FROM lab_articles')->fetchColumn())$pdo->exec("INSERT INTO lab_articles(title,body) VALUES ('PHP MySQL','PHP database development with MySQL'),('JavaScript','JavaScript web development'),('PHP guide','PHP programming basics')");$a=val($_GET,'article','php mysql');foreach(['NATURAL LANGUAGE','BOOLEAN'] as $mode){if($mode==='BOOLEAN')lab(7);foreach($mode==='BOOLEAN'?['+php +mysql -javascript','php*',$a]:[$a] as $term){echo h($mode.': '.$term);$s=$pdo->prepare("SELECT title,MATCH(title,body) AGAINST(? IN $mode MODE) AS score FROM lab_articles WHERE MATCH(title,body) AGAINST(? IN $mode MODE) ORDER BY score DESC");$s->execute([$term,$term]);table($s->fetchAll());}}}catch(Throwable $e){echo h(safeError($e));}else lab(7);lab(8);echo h($msg);echo 'Prepared values, escaped output, whitelisted sort and filter, preserved parameters. Try a literal quote or special characters in the search box.';
echo "</html>";
