<?php
/*
Slide 87: Practical Lab 1 — Create and Read a Text File
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
87
Create a data directory.
Create notes.txt using PHP.
Write at least three lines.
Read the file using file_get_contents().
Display content safely in HTML.
Check file existence before reading.

Slide 88: Practical Lab 2 — Student Log
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
88
Create a form with student name and activity.
Append each submission to activity.log.
Add current date/time to every line.
Read the log line by line.
Display each entry in an HTML list.

Slide 89: Practical Lab 3 — File CRUD
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
89
Create a text file.
Read its content.
Update its content.
Rename the file.
Copy it to a backup directory.
Delete the original after confirmation.
Check each operation's return value.

Slide 90: Practical Lab 4 — Directory Browser
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
90
Create an uploads directory.
Use scandir() to list files.
Ignore . and .. entries.
Display filename, size and modification time.
Encode filenames before HTML output.

Slide 91: Practical Lab 5 — Basic File Upload
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
91
Create a multipart POST form.
Allow one file input.
Inspect $_FILES.
Check UPLOAD_ERR_OK.
Move the file to an uploads directory.
Display success/failure message.

Slide 92: Practical Lab 6 — Validated Image Upload
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
92
Accept JPG and PNG only.
Set a 2 MB application limit.
Validate extension.
Validate MIME type with finfo.
Generate a random filename.
Move the upload.
Display the generated storage name.

Slide 93: Practical Lab 7 — PDF Assignment Upload
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
93
Create fields for student ID and assignment PDF.
Allow PDF only.
Limit size.
Generate a safe unique filename.
Store upload metadata in a text log for now.
Do not use the original filename as the storage path.

Slide 94: Practical Lab 8 — File Manager
CS.SE.0524 • Web Development II • Lecture 4 • File Handling & Uploads
94
List files from a controlled directory.
Show file size and modification time.
Provide a delete action for selected files.
Use a POST form for deletion.
Never accept arbitrary filesystem paths from the user.
Restrict deletion to the controlled directory.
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

$title="Lecture 04 \u2014 Practical Labs";
$labs=["Practical Lab 1 — Create and Read a Text File","Practical Lab 2 — Student Log","Practical Lab 3 — File CRUD","Practical Lab 4 — Directory Browser","Practical Lab 5 — Basic File Upload","Practical Lab 6 — Validated Image Upload","Practical Lab 7 — PDF Assignment Upload","Practical Lab 8 — File Manager"];

$dir=sys_get_temp_dir().'/webdev2_'.hash('sha256',__DIR__.session_id());$uploads=$dir.'/uploads';foreach([$dir,$uploads,$dir.'/backup'] as $d)if(!is_dir($d))mkdir($d,0700,true);$messages=[];
function listFiles($dir){$r=[];foreach(scandir($dir) as $f)if($f!=='.'&&$f!=='..'&&is_file($dir.'/'.$f))$r[]=['name'=>$f,'bytes'=>filesize($dir.'/'.$f),'modified'=>date('c',filemtime($dir.'/'.$f))];return $r;}
if($post){if($action==='log'&&val($_POST,'name')!==''&&val($_POST,'activity')!=='')file_put_contents($dir.'/activity.log',date('c').' '.str_replace(["\r","\n"],' ',val($_POST,'name').' '.val($_POST,'activity'))."\n",FILE_APPEND|LOCK_EX);
if($action==='crud'){$f=$dir.'/original.txt';$g=$dir.'/renamed.txt';$messages[]=['create'=>file_put_contents($f,'old')!==false,'read'=>file_get_contents($f),'update'=>file_put_contents($f,'new')!==false,'rename'=>rename($f,$g),'copy'=>copy($g,$dir.'/backup/copy.txt')];if(val($_POST,'confirm')==='yes')$messages[]=['delete'=>unlink($g)];}
if(in_array($action,['basic','image','pdf'],true)){$u=$_FILES['upload']??[];if(($u['error']??-1)!==UPLOAD_ERR_OK||($u['size']??0)>2097152)$messages[]='Upload failed or exceeds 2 MB';else{$ext=strtolower(pathinfo($u['name'],PATHINFO_EXTENSION));$mime=(new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name']);$allowed=$action==='image'?['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png']:($action==='pdf'?['pdf'=>'application/pdf']:['txt'=>'text/plain','pdf'=>'application/pdf','jpg'=>'image/jpeg','png'=>'image/png']);if(($allowed[$ext]??null)!==$mime||($action==='pdf'&&val($_POST,'student_id')===''))$messages[]='Invalid type or student ID';else{$name=bin2hex(random_bytes(16)).'.'.$ext;if(move_uploaded_file($u['tmp_name'],$uploads.'/'.$name)){$messages[]='Stored: '.$name;if($action==='pdf')file_put_contents($dir.'/assignments.log',json_encode(['student'=>val($_POST,'student_id'),'file'=>$name])."\n",FILE_APPEND|LOCK_EX);}else $messages[]='Move failed';}}}
if($action==='delete'){$f=val($_POST,'file');if(preg_match('/^[a-f0-9]{32}\.(txt|pdf|jpg|jpeg|png)$/D',$f)&&is_file($uploads.'/'.$f))$messages[]=['deleted'=>unlink($uploads.'/'.$f)];}}

echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP Labs</title><style>body{font:16px system-ui;max-width:1000px;margin:30px auto;padding:0 16px;color:#183047}h2{border-top:1px solid #ccc;padding-top:16px}input,select,button,textarea{padding:8px;margin:5px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:8px}pre{white-space:pre-wrap;background:#eef3f6;padding:12px}form{margin:12px 0}a{margin:5px}</style><h1>'.h($title).'</h1>';

lab(1);$note=$dir.'/notes.txt';file_put_contents($note,"First line\nSecond line\nThird line\n",LOCK_EX);if(is_file($note))show(file_get_contents($note));
lab(2);form('log');field('name');field('activity');endform();if(is_file($dir.'/activity.log')){$f=fopen($dir.'/activity.log','r');echo '<ul>';while(($line=fgets($f))!==false)echo '<li>'.h($line).'</li>';echo '</ul>';fclose($f);}
lab(3);form('crud');echo '<label><input type="checkbox" name="confirm" value="yes">Confirm deletion after backup</label>';endform();show($messages);
lab(4);table(listFiles($uploads));
foreach([5=>'basic',6=>'image',7=>'pdf'] as $n=>$kind){lab($n);echo '<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'"><input type="hidden" name="action" value="'.$kind.'">';if($n===7)field('student_id');echo '<input type="file" name="upload" required>';endform('Upload');}
lab(8);foreach(listFiles($uploads) as $r){form('delete');echo h($r['name']).' ('.$r['bytes'].' bytes) <input type="hidden" name="file" value="'.h($r['name']).'">';endform('Delete');}

echo "</html>";
